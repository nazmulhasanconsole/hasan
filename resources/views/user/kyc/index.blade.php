@extends('layouts.user')

@section('title', 'TDFX - KYC Verification')
@section('page-title', 'KYC Verification')

@section('content')
<div class="space-y-6">
    <!-- Hero / Status Banner -->
    <div class="rounded-xl overflow-hidden shadow">
        <div class="bg-gradient-to-r from-tdfx-green-600 to-emerald-500 px-4 py-6 sm:px-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="text-white">
                    <h3 class="text-xl font-bold">KYC Verification</h3>
                    <p class="text-sm opacity-90">Secure your account by completing identity verification.</p>
                </div>
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white/20 text-white">
                        Status: {{ ucfirst($kycStatus) }}
                    </span>
                    @if(!$kycRequest)
                    <a href="{{ route('user.kyc.create') }}" class="inline-flex items-center px-3 sm:px-4 py-2 text-xs sm:text-sm font-medium rounded-md bg-white text-tdfx-green-700 hover:bg-gray-50">
                        <i class="fas fa-upload mr-2"></i> Submit KYC
                    </a>
                    @endif
                </div>
            </div>
        </div>
        <!-- Stepper -->
        <div class="bg-white px-4 py-4 sm:px-6 overflow-x-auto">
            @php
                $steps = [
                    ['label' => 'Started', 'done' => true],
                    ['label' => 'Submitted', 'done' => (bool)$kycRequest],
                    ['label' => 'Under Review', 'done' => $kycStatus === 'pending' || $kycStatus === 'approved' || $kycStatus === 'rejected'],
                    ['label' => $kycStatus === 'rejected' ? 'Rejected' : 'Approved', 'done' => $kycStatus === 'approved' || $kycStatus === 'rejected'],
                ];
            @endphp
            <div class="min-w-max flex items-center justify-between">
                    @foreach($steps as $i => $step)
                        <div class="flex items-center flex-1 min-w-0">
                            <div class="flex items-center min-w-0">
                                <div class="h-8 w-8 rounded-full flex items-center justify-center text-xs font-semibold {{ $step['done'] ? 'bg-tdfx-green-600 text-white' : 'bg-gray-200 text-gray-600' }}">{{ $i+1 }}</div>
                                <div class="ml-2 text-[10px] sm:text-sm truncate {{ $step['done'] ? 'text-gray-900' : 'text-gray-500' }}">{{ $step['label'] }}</div>
                            </div>
                            @if($i < count($steps) - 1)
                            <div class="hidden sm:block flex-1 h-px mx-2 sm:mx-4 {{ $steps[$i+1]['done'] ? 'bg-tdfx-green-300' : 'bg-gray-200' }}"></div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        @if($kycStatus === 'approved')
                            <i class="fas fa-check-circle text-green-500 text-2xl"></i>
                        @elseif($kycStatus === 'pending')
                            <i class="fas fa-clock text-yellow-500 text-2xl"></i>
                        @elseif($kycStatus === 'rejected')
                            <i class="fas fa-times-circle text-red-500 text-2xl"></i>
                        @else
                            <i class="fas fa-id-card text-gray-500 text-2xl"></i>
                        @endif
                    </div>
                    <div class="ml-3 min-w-0">
                        <p class="text-sm font-medium text-gray-900">Status: 
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                @if($kycStatus === 'approved') bg-green-100 text-green-800
                                @elseif($kycStatus === 'pending') bg-yellow-100 text-yellow-800
                                @elseif($kycStatus === 'rejected') bg-red-100 text-red-800
                                @else bg-gray-100 text-gray-800
                                @endif">{{ ucfirst($kycStatus) }}</span>
                        </p>
                        <p class="text-xs sm:text-sm text-gray-500 mt-1 break-words">
                            @if($kycStatus === 'approved')
                                Your account is fully verified.
                            @elseif($kycStatus === 'pending')
                                Your documents are under review.
                            @elseif($kycStatus === 'rejected')
                                Your submission was rejected. Please review and resubmit.
                            @else
                                You have not submitted KYC yet.
                            @endif
                        </p>
                    </div>
                </div>

                <div>
                    @if($kycRequest && $kycStatus === 'rejected')
                        <a href="{{ route('user.kyc.edit', $kycRequest) }}" class="inline-flex items-center px-3 sm:px-4 py-2 text-xs sm:text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                            <i class="fas fa-edit mr-2"></i> Edit & Resubmit
                        </a>
                    @elseif(!$kycRequest)
                        <a href="{{ route('user.kyc.create') }}" class="inline-flex items-center px-3 sm:px-4 py-2 text-xs sm:text-sm font-medium rounded-md text-white bg-tdfx-green-600 hover:bg-tdfx-green-700">
                            <i class="fas fa-upload mr-2"></i> Submit KYC
                        </a>
                    @endif
                </div>
            </div>

            @if($kycRequest)
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">
                    <!-- Submitted Info Card -->
                    <div class="lg:col-span-2">
                        <h4 class="text-sm font-medium text-gray-700 mb-3">Submitted Information</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="p-3 rounded border bg-gray-50">
                                <div class="text-xs text-gray-500">Document Type</div>
                                <div class="text-sm font-medium">{{ ucwords(str_replace('_',' ', $kycRequest->id_type)) }}</div>
                            </div>
                            <div class="p-3 rounded border bg-gray-50">
                                <div class="text-xs text-gray-500">Document Number</div>
                                <div class="text-sm font-medium break-all">{{ $kycRequest->id_number ?? '-' }}</div>
                            </div>
                            <div class="p-3 rounded border bg-gray-50">
                                <div class="text-xs text-gray-500">Full Name</div>
                                <div class="text-sm font-medium">{{ $kycRequest->full_name ?? '-' }}</div>
                            </div>
                            <div class="p-3 rounded border bg-gray-50">
                                <div class="text-xs text-gray-500">Date of Birth</div>
                                <div class="text-sm font-medium">{{ optional($kycRequest->date_of_birth)->format('M d, Y') ?? '-' }}</div>
                            </div>
                            <div class="p-3 rounded border bg-gray-50">
                                <div class="text-xs text-gray-500">Nationality</div>
                                <div class="text-sm font-medium">{{ $kycRequest->nationality ?? '-' }}</div>
                            </div>
                            <div class="p-3 rounded border bg-gray-50">
                                <div class="text-xs text-gray-500">Submitted At</div>
                                <div class="text-sm font-medium">{{ optional($kycRequest->submitted_at)->format('M d, Y H:i') }}</div>
                            </div>
                        </div>
                        @if(!empty($kycRequest->admin_notes))
                        <div class="mt-4 p-3 rounded border bg-red-50">
                            <div class="text-xs text-red-700 font-medium">Admin Notes</div>
                            <div class="text-sm text-red-800">{{ $kycRequest->admin_notes }}</div>
                        </div>
                        @endif
                    </div>
                    <!-- Documents Card -->
                    <div>
                        <h4 class="text-sm font-medium text-gray-700 mb-3">Documents</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <a href="{{ $kycRequest->id_front_image ? Storage::url($kycRequest->id_front_image) : '#' }}" target="_blank" class="p-4 rounded border bg-white hover:shadow transition">
                                <div class="flex items-center gap-2 text-gray-900 font-medium"><i class="fas fa-file-image text-tdfx-green-600"></i> Front</div>
                                <div class="text-xs text-gray-500 mt-1">ID front image</div>
                            </a>
                            <a href="{{ $kycRequest->id_back_image ? Storage::url($kycRequest->id_back_image) : '#' }}" target="_blank" class="p-4 rounded border bg-white hover:shadow transition">
                                <div class="flex items-center gap-2 text-gray-900 font-medium"><i class="fas fa-file-image text-tdfx-green-600"></i> Back</div>
                                <div class="text-xs text-gray-500 mt-1">ID back image</div>
                            </a>
                            <a href="{{ $kycRequest->selfie_image ? Storage::url($kycRequest->selfie_image) : '#' }}" target="_blank" class="p-4 rounded border bg-white hover:shadow transition">
                                <div class="flex items-center gap-2 text-gray-900 font-medium"><i class="fas fa-user-circle text-tdfx-green-600"></i> Selfie</div>
                                <div class="text-xs text-gray-500 mt-1">Liveness selfie</div>
                            </a>
                            @if($kycRequest->proof_of_address)
                            <a href="{{ Storage::url($kycRequest->proof_of_address) }}" target="_blank" class="p-4 rounded border bg-white hover:shadow transition">
                                <div class="flex items-center gap-2 text-gray-900 font-medium"><i class="fas fa-map-marker-alt text-tdfx-green-600"></i> Proof of Address</div>
                                <div class="text-xs text-gray-500 mt-1">Utility bill or bank statement</div>
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-8">
                    <div class="w-16 h-16 rounded-full bg-gray-100 mx-auto flex items-center justify-center mb-3"><i class="fas fa-id-card text-gray-400 text-xl"></i></div>
                    <p class="text-sm text-gray-600 mb-3">You haven’t submitted your KYC yet.</p>
                    <a href="{{ route('user.kyc.create') }}" class="inline-flex items-center px-4 py-2 rounded-md text-white bg-tdfx-green-600 hover:bg-tdfx-green-700"><i class="fas fa-upload mr-2"></i> Submit KYC</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection


