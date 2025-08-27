<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CommissionScheme;
use Illuminate\Http\Request;

class CommissionSchemeController extends Controller
{
    public function index()
    {
        $schemes = CommissionScheme::orderBy('type')->orderBy('level')->paginate(20);
        return view('admin.commissions.index', compact('schemes'));
    }

    public function create()
    {
        return view('admin.commissions.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => 'required|in:deposit,investment',
            'name' => 'required|string|max:100',
            'level' => 'required|integer|min:1',
            'mode' => 'required|in:fixed,percentage',
            'value' => 'required|numeric|min:0',
        ]);
        $data['status'] = 'active';
        CommissionScheme::create($data);
        return redirect()->route('admin.commissions.index')->with('success', 'Commission scheme created');
    }

    public function edit(CommissionScheme $commission)
    {
        return view('admin.commissions.edit', ['commission' => $commission]);
    }

    public function update(Request $request, CommissionScheme $commission)
    {
        $data = $request->validate([
            'type' => 'required|in:deposit,investment',
            'name' => 'required|string|max:100',
            'level' => 'required|integer|min:1',
            'mode' => 'required|in:fixed,percentage',
            'value' => 'required|numeric|min:0',
            'status' => 'required|in:active,inactive',
        ]);
        $commission->update($data);
        return redirect()->route('admin.commissions.index')->with('success', 'Commission scheme updated');
    }

    public function destroy(CommissionScheme $commission)
    {
        $commission->delete();
        return redirect()->route('admin.commissions.index')->with('success', 'Commission scheme deleted');
    }

    public function toggle(CommissionScheme $commission)
    {
        $commission->update([
            'status' => $commission->status === 'active' ? 'inactive' : 'active'
        ]);
        return back()->with('success', 'Commission scheme status updated');
    }
}


