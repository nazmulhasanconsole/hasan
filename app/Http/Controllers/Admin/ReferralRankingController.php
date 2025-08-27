<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ReferralRanking;
use Illuminate\Http\Request;

class ReferralRankingController extends Controller
{
    public function index()
    {
        $rankings = ReferralRanking::orderBy('level')->paginate(20);
        return view('admin.referral_rankings.index', compact('rankings'));
    }

    public function create()
    {
        return view('admin.referral_rankings.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'level' => 'required|integer|min:1',
            'required_active_referrals' => 'nullable|integer|min:0',
            'required_volume' => 'nullable|numeric|min:0',
            'bonus_type' => 'required|in:fixed,percentage',
            'bonus_value' => 'required|numeric|min:0',
        ]);
        $data['status'] = 'active';
        ReferralRanking::create($data);
        return redirect()->route('admin.referral-rankings.index')->with('success', 'Ranking created');
    }

    public function edit(ReferralRanking $referralRanking)
    {
        return view('admin.referral_rankings.edit', ['ranking' => $referralRanking]);
    }

    public function update(Request $request, ReferralRanking $referralRanking)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'level' => 'required|integer|min:1',
            'required_active_referrals' => 'nullable|integer|min:0',
            'required_volume' => 'nullable|numeric|min:0',
            'bonus_type' => 'required|in:fixed,percentage',
            'bonus_value' => 'required|numeric|min:0',
            'status' => 'required|in:active,inactive',
        ]);
        $referralRanking->update($data);
        return redirect()->route('admin.referral-rankings.index')->with('success', 'Ranking updated');
    }

    public function destroy(ReferralRanking $referralRanking)
    {
        $referralRanking->delete();
        return redirect()->route('admin.referral-rankings.index')->with('success', 'Ranking deleted');
    }

    public function toggle(ReferralRanking $referralRanking)
    {
        $referralRanking->update([
            'status' => $referralRanking->status === 'active' ? 'inactive' : 'active'
        ]);
        return back()->with('success', 'Ranking status updated');
    }
}


