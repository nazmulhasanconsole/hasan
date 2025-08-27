<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\KycRequest;

class KycController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $kycRequest = $user->kycRequest;
        $kycStatus = optional($kycRequest)->status ?? ($user->kyc_status ?? 'pending');
        
        return view('user.kyc.index', compact('kycRequest', 'kycStatus'));
    }

    public function create()
    {
        $user = Auth::user();
        
        // Check if user already has a KYC request
        if ($user->kycRequest) {
            return redirect()->route('user.kyc.index')
                ->with('info', 'You already have a KYC request. Please wait for admin review.');
        }

        return view('user.kyc.create');
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        
        // Check if user already has a KYC request
        if ($user->kycRequest) {
            return redirect()->route('user.kyc.index')
                ->with('info', 'You already have a KYC request. Please wait for admin review.');
        }

        $request->validate([
            'document_type' => ['required', 'string', 'in:passport,national_id,drivers_license'],
            'document_number' => ['required', 'string', 'max:100'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'country' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:500'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'phone' => ['required', 'string', 'max:20'],
            'document_front' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'document_back' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'selfie' => ['required', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
            // optional extra docs ignored in current schema
        ]);

        // Handle document uploads
        $documentFront = $request->file('document_front');
        $documentBack = $request->file('document_back');
        $selfie = $request->file('selfie');

        $documentFrontPath = $documentFront->storeAs('kyc_documents', 'front_' . $user->id . '_' . time() . '.' . $documentFront->getClientOriginalExtension(), 'public');
        $documentBackPath = $documentBack->storeAs('kyc_documents', 'back_' . $user->id . '_' . time() . '.' . $documentBack->getClientOriginalExtension(), 'public');
        $selfiePath = $selfie->storeAs('kyc_documents', 'selfie_' . $user->id . '_' . time() . '.' . $selfie->getClientOriginalExtension(), 'public');

        // Handle additional documents
        // Map to existing DB columns
        $fullName = $user->name;
        $nationality = $request->country;
        $idType = $request->document_type;
        $idNumber = $request->document_number;
        $proofOfAddress = $request->address;

        // Create KYC request
        $kycRequest = KycRequest::create([
            'user_id' => $user->id,
            'status' => 'pending',
            'full_name' => $fullName,
            'date_of_birth' => $request->date_of_birth,
            'nationality' => $nationality,
            'id_type' => $idType,
            'id_number' => $idNumber,
            'id_front_image' => $documentFrontPath,
            'id_back_image' => $documentBackPath,
            'selfie_image' => $selfiePath,
            'proof_of_address' => $proofOfAddress,
            'submitted_at' => now(),
        ]);

        return redirect()->route('user.kyc.index')
            ->with('success', 'KYC documents submitted successfully! Your request is now under review. This process usually takes 24-48 hours.');
    }

    public function show(KycRequest $kycRequest)
    {
        $user = Auth::user();
        
        if ($kycRequest->user_id !== $user->id) {
            abort(403);
        }

        return view('user.kyc.show', compact('kycRequest'));
    }

    public function edit(KycRequest $kycRequest)
    {
        $user = Auth::user();
        
        if ($kycRequest->user_id !== $user->id) {
            abort(403);
        }

        if ($kycRequest->status !== 'rejected') {
            return redirect()->route('user.kyc.index')
                ->with('info', 'Only rejected KYC requests can be edited.');
        }

        return view('user.kyc.edit', compact('kycRequest'));
    }

    public function update(Request $request, KycRequest $kycRequest)
    {
        $user = Auth::user();
        
        if ($kycRequest->user_id !== $user->id) {
            abort(403);
        }

        if ($kycRequest->status !== 'rejected') {
            return redirect()->route('user.kyc.index')
                ->with('info', 'Only rejected KYC requests can be updated.');
        }

        $request->validate([
            'document_type' => ['required', 'string', 'in:passport,national_id,drivers_license'],
            'document_number' => ['required', 'string', 'max:100'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'country' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:500'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'phone' => ['required', 'string', 'max:20'],
            'document_front' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'document_back' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'selfie' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
            'additional_documents' => ['nullable', 'array'],
            'additional_documents.*' => ['file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        // Update basic information
        $kycRequest->update([
            'document_type' => $request->document_type,
            'document_number' => $request->document_number,
            'date_of_birth' => $request->date_of_birth,
            'country' => $request->country,
            'city' => $request->city,
            'address' => $request->address,
            'postal_code' => $request->postal_code,
            'phone' => $request->phone,
            'status' => 'pending',
            'submitted_at' => now(),
            'admin_notes' => null,
        ]);

        // Handle document updates if new files are uploaded
        if ($request->hasFile('document_front')) {
            $file = $request->file('document_front');
            $filename = 'front_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('kyc_documents', $filename, 'public');
            $kycRequest->update(['document_front' => $path]);
        }

        if ($request->hasFile('document_back')) {
            $file = $request->file('document_back');
            $filename = 'back_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('kyc_documents', $filename, 'public');
            $kycRequest->update(['document_back' => $path]);
        }

        if ($request->hasFile('selfie')) {
            $file = $request->file('selfie');
            $filename = 'selfie_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('kyc_documents', $filename, 'public');
            $kycRequest->update(['selfie' => $path]);
        }

        // Handle additional documents
        if ($request->hasFile('additional_documents')) {
            $additionalDocuments = [];
            foreach ($request->file('additional_documents') as $index => $file) {
                $filename = 'additional_' . $user->id . '_' . $index . '_' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('kyc_documents', $filename, 'public');
                $additionalDocuments[] = $path;
            }
            $kycRequest->update(['additional_documents' => $additionalDocuments]);
        }

        return redirect()->route('user.kyc.index')
            ->with('success', 'KYC documents updated successfully! Your request is now under review again.');
    }

    public function uploadDocuments(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'document_type' => ['required', 'string', 'in:passport,national_id,drivers_license'],
            'document_front' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'document_back' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'selfie' => ['required', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        // This method can be used for quick document uploads
        return $this->store($request);
    }
}
