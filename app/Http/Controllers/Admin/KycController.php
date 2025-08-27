<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KycRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KycController extends Controller
{
    public function index()
    {
        $query = KycRequest::with(['user']);

        if (request('status')) {
            $query->where('status', request('status'));
        }

        if (request('user_id')) {
            $query->where('user_id', request('user_id'));
        }

        if (request('date_from')) {
            $query->whereDate('created_at', '>=', request('date_from'));
        }

        if (request('date_to')) {
            $query->whereDate('created_at', '<=', request('date_to'));
        }

        $kycRequests = $query->orderBy('created_at', 'desc')->paginate(20);
        $filters = request()->only(['status', 'user_id', 'date_from', 'date_to']);

        $users = User::where('is_admin', false)->get();
        $statuses = ['pending', 'approved', 'rejected'];

        return view('admin.kyc.index', compact('kycRequests', 'users', 'statuses', 'filters'));
    }

    public function create()
    {
        $users = User::where('is_admin', false)->get();
        $documentTypes = ['passport', 'national_id', 'drivers_license', 'utility_bill', 'bank_statement'];

        return view('admin.kyc.create', compact('users', 'documentTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'document_type' => 'required|string',
            'document_number' => 'required|string|max:255',
            'full_name' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'nationality' => 'required|string|max:100',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'country' => 'required|string|max:100',
            'postal_code' => 'required|string|max:20',
            'phone' => 'required|string|max:20',
            'status' => 'required|in:pending,approved,rejected',
            'admin_notes' => 'nullable|string|max:1000',
            'rejection_reason' => 'nullable|string|max:1000',
        ]);

        $kycRequest = KycRequest::create([
            'user_id' => $validated['user_id'],
            'id_type' => $validated['document_type'],
            'id_number' => $validated['document_number'],
            'full_name' => $validated['full_name'],
            'date_of_birth' => $validated['date_of_birth'],
            'nationality' => $validated['nationality'],
            'proof_of_address' => $validated['address'],
            'status' => $validated['status'],
            'admin_notes' => $validated['admin_notes'],
            'rejection_reason' => $validated['rejection_reason'],
            'submitted_at' => now(),
        ]);

        return redirect()->route('admin.kyc.index')
            ->with('success', 'KYC request created successfully.');
    }

    public function show(KycRequest $kyc)
    {
        $kyc->load(['user']);

        return view('admin.kyc.show', compact('kyc'));
    }

    public function edit(KycRequest $kyc)
    {
        $users = User::where('is_admin', false)->get();
        $documentTypes = ['passport', 'national_id', 'drivers_license', 'utility_bill', 'bank_statement'];
        $statuses = ['pending', 'approved', 'rejected'];

        return view('admin.kyc.edit', compact('kyc', 'users', 'documentTypes', 'statuses'));
    }

    public function update(Request $request, KycRequest $kyc)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,approved,rejected',
            'admin_notes' => 'nullable|string|max:1000',
            'rejection_reason' => 'nullable|string|max:1000',
        ]);

        $oldStatus = $kyc->status;

        $kyc->update($validated);

        // Handle status changes
        if ($oldStatus !== $validated['status']) {
            if ($validated['status'] === 'approved') {
                $kyc->update([
                    'approved_at' => now(),
                    'admin_notes' => ($kyc->admin_notes ? $kyc->admin_notes . "\n" : '') . 'Approved by admin on ' . now()->format('Y-m-d H:i:s')
                ]);
            } elseif ($validated['status'] === 'rejected') {
                $kyc->update([
                    'rejected_at' => now(),
                    'admin_notes' => ($kyc->admin_notes ? $kyc->admin_notes . "\n" : '') . 'Rejected by admin on ' . now()->format('Y-m-d H:i:s') . '. Reason: ' . ($validated['rejection_reason'] ?? 'No reason provided')
                ]);
            }
        }

        return redirect()->route('admin.kyc.show', $kyc)
            ->with('success', 'KYC request updated successfully.');
    }

    public function destroy(KycRequest $kyc)
    {
        // Delete associated documents
        if ($kyc->id_front_image) {
            Storage::disk('public')->delete($kyc->id_front_image);
        }
        if ($kyc->id_back_image) {
            Storage::disk('public')->delete($kyc->id_back_image);
        }
        if ($kyc->selfie_image) {
            Storage::disk('public')->delete($kyc->selfie_image);
        }

        $kyc->delete();

        return redirect()->route('admin.kyc.index')
            ->with('success', 'KYC request deleted successfully.');
    }

    public function approve(KycRequest $kyc)
    {
        if ($kyc->status !== 'pending') {
            return redirect()->back()
                ->with('error', 'Only pending KYC requests can be approved.');
        }

        $kyc->update([
            'status' => 'approved',
            'approved_at' => now(),
            'admin_notes' => 'Approved by admin on ' . now()->format('Y-m-d H:i:s')
        ]);

        return redirect()->back()
            ->with('success', 'KYC request approved successfully.');
    }

    public function reject(Request $request, KycRequest $kyc)
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        if ($kyc->status === 'approved') {
            return redirect()->back()
                ->with('error', 'Cannot reject approved KYC requests.');
        }

        $kyc->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
            'rejected_at' => now(),
            'admin_notes' => 'Rejected by admin on ' . now()->format('Y-m-d H:i:s') . '. Reason: ' . $validated['rejection_reason']
        ]);

        return redirect()->back()
            ->with('success', 'KYC request rejected successfully.');
    }

    public function downloadDocument(KycRequest $kyc, $documentType)
    {
        $documentPath = null;
        $filename = '';

        switch ($documentType) {
            case 'front':
                $documentPath = $kyc->id_front_image;
                $filename = 'document_front_' . ($kyc->user->username ?? $kyc->user->id) . '.' . pathinfo($documentPath, PATHINFO_EXTENSION);
                break;
            case 'back':
                $documentPath = $kyc->id_back_image;
                $filename = 'document_back_' . ($kyc->user->username ?? $kyc->user->id) . '.' . pathinfo($documentPath, PATHINFO_EXTENSION);
                break;
            case 'selfie':
                $documentPath = $kyc->selfie_image;
                $filename = 'selfie_' . ($kyc->user->username ?? $kyc->user->id) . '.' . pathinfo($documentPath, PATHINFO_EXTENSION);
                break;
            default:
                return redirect()->back()->with('error', 'Invalid document type.');
        }

        if (!$documentPath || !Storage::disk('public')->exists($documentPath)) {
            return redirect()->back()->with('error', 'Document not found.');
        }

        return Storage::disk('public')->download($documentPath, $filename);
    }

    public function export(Request $request)
    {
        $kycRequests = KycRequest::with(['user'])
            ->when($request->status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->when($request->user_id, function ($query, $userId) {
                return $query->where('user_id', $userId);
            })
            ->when($request->date_from, function ($query, $date) {
                return $query->whereDate('created_at', '>=', $date);
            })
            ->when($request->date_to, function ($query, $date) {
                return $query->whereDate('created_at', '<=', $date);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $filename = 'kyc_requests_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($kycRequests) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'User',
                'ID Type',
                'ID Number',
                'Full Name',
                'Date of Birth',
                'Nationality',
                'Country',
                'Status',
                'Submitted Date',
                'Processed Date'
            ]);

            foreach ($kycRequests as $kyc) {
                fputcsv($file, [
                    $kyc->user->name,
                    $kyc->id_type,
                    $kyc->id_number,
                    $kyc->full_name,
                    $kyc->date_of_birth,
                    $kyc->nationality,
                    $kyc->country,
                    $kyc->status,
                    $kyc->submitted_at->format('Y-m-d H:i:s'),
                    $kyc->approved_at ? $kyc->approved_at->format('Y-m-d H:i:s') : 
                        ($kyc->rejected_at ? $kyc->rejected_at->format('Y-m-d H:i:s') : '')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
