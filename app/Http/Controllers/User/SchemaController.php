<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Schema;
use App\Models\Investment;
use App\Models\Transaction;

class SchemaController extends Controller
{
    /**
     * Display a listing of available investment schemas.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $user = Auth::user();
        
        // Get all active schemas
        $schemas = Schema::where('status', 'active')
            ->orderBy('featured', 'desc')
            ->orderBy('min_amount', 'asc')
            ->get();
            
        // Get user's current investments
        $userInvestments = Investment::where('user_id', $user->id)
            ->whereIn('status', ['active', 'pending'])
            ->pluck('schema_id')
            ->toArray();
            
        // Get user's wallet balance
        $userBalance = $user->main_wallet;
        
        return view('user.schemas.index', compact('schemas', 'userInvestments', 'userBalance'));
    }

    /**
     * Display the specified investment schema.
     *
     * @param  \App\Models\Schema  $schema
     * @return \Illuminate\View\View
     */
    public function show(Schema $schema)
    {
        $user = Auth::user();
        
        // Check if schema is active
        if ($schema->status !== 'active') {
            return redirect()->route('user.schemas.index')
                ->with('error', 'This investment plan is not available.');
        }
        
        // Get user's current investment in this schema
        $currentInvestment = Investment::where('user_id', $user->id)
            ->where('schema_id', $schema->id)
            ->whereIn('status', ['active', 'pending'])
            ->first();
            
        // Get user's wallet balance
        $userBalance = $user->main_wallet;
        
        // Get similar schemas
        $similarSchemas = Schema::where('status', 'active')
            ->where('id', '!=', $schema->id)
            ->where('category', $schema->category)
            ->limit(3)
            ->get();
            
        return view('user.schemas.show', compact('schema', 'currentInvestment', 'userBalance', 'similarSchemas'));
    }

    /**
     * Invest in a schema.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Schema  $schema
     * @return \Illuminate\Http\RedirectResponse
     */
    public function invest(Request $request, Schema $schema)
    {
        $user = Auth::user();
        
        // Validate request
        $request->validate([
            'amount' => ['required', 'numeric', 'min:' . $schema->min_amount, 'max:' . $schema->max_amount],
        ]);
        
        $amount = $request->amount;
        
        // Check if schema is active
        if ($schema->status !== 'active') {
            return back()->with('error', 'This investment plan is not available.');
        }
        
        // Check if user has sufficient balance
        if ($user->main_wallet < $amount) {
            return back()->with('error', 'Insufficient balance in your main wallet.');
        }
        
        // Check if user already has an active investment in this schema
        $existingInvestment = Investment::where('user_id', $user->id)
            ->where('schema_id', $schema->id)
            ->whereIn('status', ['active', 'pending'])
            ->first();
            
        if ($existingInvestment) {
            return back()->with('error', 'You already have an active investment in this plan.');
        }
        
        // Create investment
        $investment = Investment::create([
            'trx_id' => 'INV-' . time() . '-' . $user->id,
            'user_id' => $user->id,
            'schema_id' => $schema->id,
            'amount' => $amount,
            'status' => 'active',
            'started_at' => now(),
            'next_profit_at' => now()->addHours($schema->profit_interval),
            'capital_returned' => false,
        ]);
        
        // Deduct amount from user's main wallet
        $user->decrement('main_wallet', $amount);
        
        // Create transaction record
        Transaction::create([
            'user_id' => $user->id,
            'type' => 'investment',
            'amount' => $amount,
            'status' => 'completed',
            'reference' => 'INV-' . $investment->id,
            'description' => 'Investment in ' . $schema->name,
            'metadata' => [
                'investment_id' => $investment->id,
                'schema_id' => $schema->id,
                'schema_name' => $schema->name,
            ],
        ]);
        
        return redirect()->route('user.investments.index')
            ->with('success', 'Investment created successfully! You will start earning profits in ' . $schema->profit_interval . ' hours.');
    }

    /**
     * Get schema statistics for AJAX requests.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function statistics()
    {
        $schemas = Schema::where('status', 'active')
            ->select('id', 'name', 'min_amount', 'max_amount', 'profit_percentage', 'duration')
            ->get();
            
        return response()->json($schemas);
    }

    /**
     * Get featured schemas for the dashboard.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function featured()
    {
        $featuredSchemas = Schema::where('status', 'active')
            ->where('featured', true)
            ->limit(6)
            ->get();
            
        return response()->json($featuredSchemas);
    }

    /**
     * Search schemas by category or name.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function search(Request $request)
    {
        $query = $request->get('query');
        $category = $request->get('category');
        
        $schemas = Schema::where('status', 'active');
        
        if ($query) {
            $schemas->where('name', 'like', '%' . $query . '%')
                   ->orWhere('description', 'like', '%' . $query . '%');
        }
        
        if ($category) {
            $schemas->where('category', $category);
        }
        
        $results = $schemas->orderBy('featured', 'desc')
                          ->orderBy('min_amount', 'asc')
                          ->get();
                          
        return response()->json($results);
    }
}
