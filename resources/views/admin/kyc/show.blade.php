@extends('layouts.admin')

@section('title', 'TDFX - KYC Request Details')
@section('page-title', 'KYC Request Details')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900">KYC Request Details</h3>
                    <p class="mt-1 text-sm text-gray-500">View and manage KYC verification request</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('admin.kyc.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Back to List
                    </a>
                    @if($kyc->status === 'pending')
                        <a href="{{ Route::has('admin.kyc.edit') ? route('admin.kyc.edit', $kyc) : '#' }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                            <i class="fas fa-edit mr-2"></i>
                            Review & Update
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- KYC Information -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Basic Information -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Basic Information</h3>
                <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Status</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                {{ $kyc->status === 'approved' ? 'bg-green-100 text-green-800' : 
                                   ($kyc->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                {{ ucfirst($kyc->status) }}
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Document Type</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ ucfirst(str_replace('_', ' ', $kyc->id_type)) }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Document Number</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $kyc->id_number }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Full Name</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $kyc->full_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Date of Birth</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $kyc->date_of_birth ? (method_exists($kyc->date_of_birth,'format') ? $kyc->date_of_birth->format('M d, Y') : \Carbon\Carbon::parse($kyc->date_of_birth)->format('M d, Y')) : 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Nationality</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $kyc->nationality }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        <!-- Contact & Address Information -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Contact & Address</h3>
                <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Phone</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $kyc->user->phone ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Proof of Address</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $kyc->proof_of_address ?? ($kyc->user->address ?? '-') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">City</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $kyc->user->city ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Country</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $kyc->user->country ?? ($kyc->nationality ?? '-') }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>

    <!-- User Information -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">User Information</h3>
            <div class="flex items-center space-x-6">
                <div class="flex-shrink-0">
                    <img class="h-16 w-16 rounded-full" src="https://ui-avatars.com/api/?name={{ urlencode($kyc->user->name) }}&color=22c55e&background=f0fdf4" alt="">
                </div>
                <div class="flex-1">
                    <h4 class="text-lg font-medium text-gray-900">{{ $kyc->user->name }}</h4>
                    <p class="text-gray-600">{{ $kyc->user->email }}</p>
                    <p class="text-sm text-gray-500">Member since {{ $kyc->user->created_at->format('M d, Y') }}</p>
                </div>
                <div class="flex-shrink-0">
                    <a href="{{ Route::has('admin.customers.show') ? route('admin.customers.show', $kyc->user) : '#' }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-tdfx-green-600 bg-tdfx-green-100 hover:bg-tdfx-green-200">
                        <i class="fas fa-user mr-2"></i>
                        View User Profile
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Timestamps and Notes -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Documents Preview / Download -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Documents</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    @php
                        $docs = [
                            ['label' => 'Front', 'path' => $kyc->id_front_image, 'type' => 'front'],
                            ['label' => 'Back', 'path' => $kyc->id_back_image, 'type' => 'back'],
                            ['label' => 'Selfie', 'path' => $kyc->selfie_image, 'type' => 'selfie'],
                        ];
                    @endphp
                    @foreach($docs as $doc)
                        <div class="text-center">
                            <div class="mb-2">
                                @if($doc['path'] && Storage::disk('public')->exists($doc['path']))
                                    <img src="{{ Storage::url($doc['path']) }}" alt="{{ $doc['label'] }}" class="w-full h-32 object-cover rounded border" />
                                @else
                                    <div class="w-full h-32 bg-gray-50 border rounded flex items-center justify-center text-gray-400">N/A</div>
                                @endif
                            </div>
                            <div class="flex items-center justify-center space-x-3">
                                @if($doc['path'] && Storage::disk('public')->exists($doc['path']))
                                    <button type="button" class="text-sm text-blue-600 hover:text-blue-700 underline" data-preview-url="{{ Storage::url($doc['path']) }}">
                                        Preview {{ $doc['label'] }}
                                    </button>
                                @endif
                                <a href="{{ route('admin.kyc.download', ['kyc' => $kyc->id, 'documentType' => $doc['type']]) }}" class="text-sm text-tdfx-green-600 hover:text-tdfx-green-700">
                                    Download {{ $doc['label'] }}
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <!-- Timestamps -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Timestamps</h3>
                <dl class="space-y-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Submitted At</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $kyc->submitted_at ? $kyc->submitted_at->format('M d, Y H:i') : 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Created At</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $kyc->created_at->format('M d, Y H:i') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Updated At</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $kyc->updated_at->format('M d, Y H:i') }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        <!-- Admin Notes -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Admin Notes</h3>
                @if($kyc->admin_notes)
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-900">{{ $kyc->admin_notes }}</p>
                    </div>
                @else
                    <p class="text-sm text-gray-500">No admin notes available.</p>
                @endif

                @if($kyc->status === 'rejected' && $kyc->rejection_reason)
                    <div class="mt-4">
                        <h4 class="text-sm font-medium text-gray-700 mb-2">Rejection Reason</h4>
                        <div class="bg-red-50 p-4 rounded-lg">
                            <p class="text-sm text-red-900">{{ $kyc->rejection_reason }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.createElement('div');
    modal.id = 'doc-preview-modal';
    modal.className = 'fixed inset-0 z-50 hidden';
    modal.innerHTML = `
        <div class="absolute inset-0 bg-black/60" data-close></div>
        <div class="absolute inset-0 flex items-center justify-center p-4">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl overflow-hidden">
                <div class="flex items-center justify-between px-4 py-2 border-b">
                    <h4 class="text-sm font-medium text-gray-900">Document Preview</h4>
                    <button class="text-gray-500 hover:text-gray-700" data-close>&times;</button>
                </div>
                <div class="p-4">
                    <img id="doc-image" src="" alt="Preview" class="max-h-[70vh] w-full object-contain hidden"/>
                    <iframe id="doc-pdf" src="" class="w-full h-[70vh] hidden" frameborder="0"></iframe>
                </div>
            </div>
        </div>`;
    document.body.appendChild(modal);

    function openPreview(url){
        const img = document.getElementById('doc-image');
        const pdf = document.getElementById('doc-pdf');
        const ext = (url.split('?')[0].split('.').pop() || '').toLowerCase();
        if (ext === 'pdf') {
            img.classList.add('hidden');
            pdf.src = url;
            pdf.classList.remove('hidden');
        } else {
            pdf.classList.add('hidden');
            img.src = url;
            img.classList.remove('hidden');
        }
        modal.classList.remove('hidden');
    }

    document.querySelectorAll('[data-preview-url]').forEach(btn => {
        btn.addEventListener('click', () => openPreview(btn.getAttribute('data-preview-url')));
    });

    modal.querySelectorAll('[data-close]').forEach(el => {
        el.addEventListener('click', () => {
            modal.classList.add('hidden');
            document.getElementById('doc-pdf').src = '';
            document.getElementById('doc-image').src = '';
        });
    });
});
</script>
@endpush
