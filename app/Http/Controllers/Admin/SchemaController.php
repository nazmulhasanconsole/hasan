<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Schema;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SchemaController extends Controller
{
    public function index()
    {
        $schemas = Schema::withCount(['investments', 'activeInvestments'])
            ->withSum('investments', 'amount')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.schemas.index', compact('schemas'));
    }

    public function create()
    {
        return view('admin.schemas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'min_amount' => 'required|numeric|min:1',
            'max_amount' => 'required|numeric|gt:min_amount',
            'daily_profit_rate' => 'required|numeric|min:0.01|max:100',
            'duration_days' => 'required|integer|min:1',
            'capital_return' => 'nullable|boolean',
            'profit_withdrawal' => 'nullable|boolean',
            'status' => 'required|in:active,inactive,maintenance',
            'featured' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'terms_conditions' => 'nullable|string',
            'risk_level' => 'required|in:low,medium,high',
            'category' => 'required|string|max:100',
            'closed_weekdays' => 'nullable|array',
            'closed_weekdays.*' => 'in:sun,mon,tue,wed,thu,fri,sat',
        ]);

        $validated['capital_return'] = $request->boolean('capital_return');
        $validated['profit_withdrawal'] = $request->boolean('profit_withdrawal');
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('schemas', 'public');
        }

        if (isset($validated['closed_weekdays'])) {
            $validated['closed_weekdays'] = json_encode(array_values($validated['closed_weekdays']));
        }
        Schema::create($validated);

        return redirect()->route('admin.schemas.index')
            ->with('success', 'Investment schema created successfully.');
    }

    public function show(Schema $schema)
    {
        $schema->load([
            'investments.user',
            'investments' => function ($query) {
                $query->orderBy('created_at', 'desc');
            }
        ]);

        $statistics = [
            'total_investments' => $schema->investments->count(),
            'active_investments' => $schema->investments->where('status', 'active')->count(),
            'total_amount' => $schema->investments->sum('amount'),
            'total_profit_generated' => $schema->investments->sum('total_profit'),
            'completion_rate' => $schema->investments->where('status', 'completed')->count() / max(1, $schema->investments->count()) * 100
        ];

        return view('admin.schemas.show', compact('schema', 'statistics'));
    }

    public function edit(Schema $schema)
    {
        return view('admin.schemas.edit', compact('schema'));
    }

    public function update(Request $request, Schema $schema)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'min_amount' => 'required|numeric|min:1',
            'max_amount' => 'required|numeric|gt:min_amount',
            'daily_profit_rate' => 'required|numeric|min:0.01|max:100',
            'duration_days' => 'required|integer|min:1',
            'capital_return' => 'nullable|boolean',
            'profit_withdrawal' => 'nullable|boolean',
            'status' => 'required|in:active,inactive,maintenance',
            'featured' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'terms_conditions' => 'nullable|string',
            'risk_level' => 'required|in:low,medium,high',
            'category' => 'required|string|max:100',
            'closed_weekdays' => 'nullable|array',
            'closed_weekdays.*' => 'in:sun,mon,tue,wed,thu,fri,sat',
        ]);

        $validated['capital_return'] = $request->boolean('capital_return');
        $validated['profit_withdrawal'] = $request->boolean('profit_withdrawal');
        if ($request->hasFile('image')) {
            // Delete old image
            if ($schema->image) {
                Storage::disk('public')->delete($schema->image);
            }
            $validated['image'] = $request->file('image')->store('schemas', 'public');
        }

        if (isset($validated['closed_weekdays'])) {
            $validated['closed_weekdays'] = json_encode(array_values($validated['closed_weekdays']));
        }
        $schema->update($validated);

        return redirect()->route('admin.schemas.show', $schema)
            ->with('success', 'Investment schema updated successfully.');
    }

    public function destroy(Schema $schema)
    {
        // Check if schema has active investments
        if ($schema->activeInvestments()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Cannot delete schema with active investments.');
        }

        // Delete image
        if ($schema->image) {
            Storage::disk('public')->delete($schema->image);
        }

        $schema->delete();

        return redirect()->route('admin.schemas.index')
            ->with('success', 'Investment schema deleted successfully.');
    }

    public function toggleStatus(Schema $schema)
    {
        $newStatus = $schema->status === 'active' ? 'inactive' : 'active';
        $schema->update(['status' => $newStatus]);

        $message = $newStatus === 'active' ? 'Schema activated successfully.' : 'Schema deactivated successfully.';
        
        return redirect()->back()->with('success', $message);
    }

    public function toggleFeatured(Schema $schema)
    {
        $schema->update(['featured' => !$schema->featured]);
        
        $message = $schema->featured ? 'Schema marked as featured.' : 'Schema unmarked as featured.';
        
        return redirect()->back()->with('success', $message);
    }
}
