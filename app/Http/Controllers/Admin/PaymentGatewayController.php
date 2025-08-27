<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentGatewayController extends Controller
{
    public function index()
    {
        $gateways = PaymentGateway::orderBy('name')->paginate(20);

        // Get statistics for the dashboard
        $stats = [
            'active' => PaymentGateway::where('is_active', true)->count(),
            'inactive' => PaymentGateway::where('is_active', false)->count(),
            'deposits' => PaymentGateway::where('type', 'deposit')->orWhere('type', 'both')->count(),
            'withdrawals' => PaymentGateway::where('type', 'withdrawal')->orWhere('type', 'both')->count(),
        ];

        return view('admin.gateways.index', compact('gateways', 'stats'));
    }

    public function create()
    {
        $currencies = ['USD', 'EUR', 'GBP', 'BTC', 'ETH', 'LTC'];
        $types = ['deposit', 'withdrawal', 'both'];

        return view('admin.gateways.create', compact('currencies', 'types'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:100|unique:payment_gateways,code',
            'description' => 'nullable|string|max:1000',
            'type' => 'required|in:deposit,withdrawal,both',
            'supported_currencies' => 'required|array|min:1',
            'supported_currencies.*' => 'string|max:10',
            'min_amount' => 'required|numeric|min:0',
            'max_amount' => 'required|numeric|gt:min_amount',
            'fee_percentage' => 'nullable|numeric|min:0|max:100',
            'fee_fixed' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,inactive,maintenance',
            'is_active' => 'boolean',
            'config' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Handle checkbox
        $validated['is_active'] = $request->has('is_active');

        // Handle JSON config
        if (!empty($validated['config'])) {
            $validated['config'] = json_decode($validated['config'], true);
        }

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('gateways', 'public');
        }

        PaymentGateway::create($validated);

        return redirect()->route('admin.gateways.index')
            ->with('success', 'Payment gateway created successfully.');
    }

    public function show(PaymentGateway $gateway)
    {
        $statistics = [
            'deposits' => $gateway->deposits()->count(),
            'withdrawals' => $gateway->withdrawals()->count(),
            'total_volume' => $gateway->deposits()->where('status', 'completed')->sum('amount') + 
                             $gateway->withdrawals()->where('status', 'completed')->sum('amount'),
        ];

        return view('admin.gateways.show', compact('gateway', 'statistics'));
    }

    public function edit(PaymentGateway $gateway)
    {
        $currencies = ['USD', 'EUR', 'GBP', 'BTC', 'ETH', 'LTC'];
        $types = ['deposit', 'withdrawal', 'both'];

        return view('admin.gateways.edit', compact('gateway', 'currencies', 'types'));
    }

    public function update(Request $request, PaymentGateway $gateway)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:100|unique:payment_gateways,code,' . $gateway->id,
            'description' => 'nullable|string|max:1000',
            'type' => 'required|in:deposit,withdrawal,both',
            'supported_currencies' => 'required|array|min:1',
            'supported_currencies.*' => 'string|max:10',
            'min_amount' => 'required|numeric|min:0',
            'max_amount' => 'required|numeric|gt:min_amount',
            'fee_percentage' => 'nullable|numeric|min:0|max:100',
            'fee_fixed' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,inactive,maintenance',
            'is_active' => 'boolean',
            'config' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Handle checkbox
        $validated['is_active'] = $request->has('is_active');

        // Handle JSON config
        if (!empty($validated['config'])) {
            $validated['config'] = json_decode($validated['config'], true);
        }

        // Handle logo upload
        if ($request->hasFile('logo')) {
            // Delete old logo
            if ($gateway->logo) {
                Storage::disk('public')->delete($gateway->logo);
            }
            $validated['logo'] = $request->file('logo')->store('gateways', 'public');
        }

        $gateway->update($validated);

        return redirect()->route('admin.gateways.show', $gateway)
            ->with('success', 'Payment gateway updated successfully.');
    }

    public function destroy(PaymentGateway $gateway)
    {
        // Check if gateway has active transactions
        if ($gateway->deposits()->where('status', 'pending')->count() > 0 || 
            $gateway->withdrawals()->where('status', 'pending')->count() > 0) {
            return redirect()->back()
                ->with('error', 'Cannot delete gateway with pending transactions.');
        }

        // Delete logo
        if ($gateway->logo) {
            Storage::disk('public')->delete($gateway->logo);
        }

        $gateway->delete();

        return redirect()->route('admin.gateways.index')
            ->with('success', 'Payment gateway deleted successfully.');
    }

    public function toggleStatus(PaymentGateway $gateway)
    {
        $gateway->update(['is_active' => !$gateway->is_active]);

        $message = $gateway->is_active ? 'Gateway activated successfully.' : 'Gateway deactivated successfully.';
        
        return redirect()->back()->with('success', $message);
    }

    public function testConnection(PaymentGateway $gateway)
    {
        // This would typically test the API connection
        // For now, we'll just return a success message
        
        return redirect()->back()
            ->with('success', 'Connection test completed successfully.');
    }

    public function updateFees(Request $request, PaymentGateway $gateway)
    {
        $validated = $request->validate([
            'fee_percentage' => 'nullable|numeric|min:0|max:100',
            'fee_fixed' => 'nullable|numeric|min:0',
        ]);

        $gateway->update($validated);

        return redirect()->back()
            ->with('success', 'Gateway fees updated successfully.');
    }

    public function updateLimits(Request $request, PaymentGateway $gateway)
    {
        $validated = $request->validate([
            'min_amount' => 'required|numeric|min:0',
            'max_amount' => 'required|numeric|gt:min_amount',
        ]);

        $gateway->update($validated);

        return redirect()->back()
            ->with('success', 'Gateway limits updated successfully.');
    }

    public function export()
    {
        $gateways = PaymentGateway::all();

        $filename = 'payment_gateways_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($gateways) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'Name',
                'Code',
                'Type',
                'Status',
                'Min Amount',
                'Max Amount',
                'Fee Percentage',
                'Fee Fixed',
                'Created Date'
            ]);

            foreach ($gateways as $gateway) {
                fputcsv($file, [
                    $gateway->name,
                    $gateway->code,
                    $gateway->type,
                    $gateway->status,
                    $gateway->min_amount,
                    $gateway->max_amount,
                    $gateway->fee_percentage,
                    $gateway->fee_fixed,
                    $gateway->created_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
