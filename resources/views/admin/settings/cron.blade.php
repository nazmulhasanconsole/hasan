@extends('layouts.admin')

@section('title', 'TDFX - Cron Jobs')
@section('page-title', 'Cron Jobs')

@section('content')
<div class="space-y-6">
  <div class="bg-white shadow rounded-lg">
    <div class="px-4 py-5 sm:p-6">
      @php($last = $settings['scheduler_last_heartbeat'] ?? null)
      @php($lastAt = $last ? \Carbon\Carbon::parse($last) : null)
      @php($isActive = $lastAt ? $lastAt->diffInMinutes(now()) < 3 : false)
      <div class="flex items-center justify-between">
        <div>
          <div class="text-sm text-gray-500">Scheduler status</div>
          <div class="text-lg font-semibold {{ $isActive ? 'text-green-600' : 'text-red-600' }}">{{ $isActive ? 'Active' : 'Inactive' }}</div>
          <div class="text-xs text-gray-500">Last heartbeat: {{ $lastAt ? $lastAt->diffForHumans() : 'never' }}</div>
        </div>
        <form method="POST" action="{{ route('admin.settings.save') }}">
          @csrf
          <input type="hidden" name="scheduler_last_heartbeat" value="{{ now()->toDateTimeString() }}" />
          <button class="btn-secondary" type="submit">Mark heartbeat (test)</button>
        </form>
      </div>
    </div>
  </div>

  <div class="bg-white shadow rounded-lg">
    <div class="px-4 py-5 sm:p-6">
      <h3 class="text-base font-semibold text-gray-900 mb-3">Available cron commands</h3>
      @php($commands = [
        ['cmd' => 'php artisan schedule:run', 'desc' => 'Run scheduler (add to system cron every minute)'],
        ['cmd' => 'php artisan rankings:apply', 'desc' => 'Apply user rankings'],
        ['cmd' => 'php artisan rankings:pay-salaries', 'desc' => 'Pay ranking salaries'],
        ['cmd' => 'php artisan profits:credit-daily', 'desc' => 'Credit daily profits to investments (respects closed weekdays)'],
        ['cmd' => 'php artisan scheduler:heartbeat', 'desc' => 'Update heartbeat status'],
      ])
      <div class="space-y-3">
        @foreach($commands as $c)
        <div class="p-3 border rounded flex items-center justify-between">
          <div>
            <div class="font-mono text-sm">{{ $c['cmd'] }}</div>
            <div class="text-xs text-gray-500">{{ $c['desc'] }}</div>
          </div>
          <div class="flex items-center gap-2">
            <button type="button" class="btn-secondary text-xs" onclick="navigator.clipboard.writeText('{{ $c['cmd'] }}')">Copy</button>
            <form method="POST" action="{{ route('admin.admin.cron.run') }}">
              @csrf
              <input type="hidden" name="command" value="{{ $c['cmd'] }}" />
              <button class="btn-primary text-xs" type="submit">Run now</button>
            </form>
          </div>
        </div>
        @endforeach
      </div>
      <div class="mt-4 text-xs text-gray-600">
        System cron entry suggestion (copy to server crontab):
        <pre class="mt-1 bg-gray-50 p-2 rounded font-mono text-xs">* * * * * cd {{ base_path() }} && php artisan schedule:run >> /dev/null 2>&1</pre>
      </div>
    </div>
  </div>
</div>
@endsection


