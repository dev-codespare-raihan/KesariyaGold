<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class DownlineMemberController extends Controller
{
    public function DownlineMember(Request $request){
        // 1. Build the ultra-efficient query
        $query = User::query()
            // Select the user data AND the level they are at from the pivot table
            ->select('users.*', 'user_networks.level')
            ->join('user_networks', 'users.id', '=', 'user_networks.descendant_id')
            ->where('user_networks.ancestor_id', auth()->id())
            ->where('user_networks.level', '>', 0) // Ignore the logged-in user themselves
            
            // 2. The Magic: Calculate total business volume instantly in SQL
            ->withSum(['investments as total_business' => function ($query) {
                $query->where('status', 'active');
                    //   ->where('is_booking', false); // Only count REAL money
            }], 'amount');

        // 3. Apply Search Filter (Name, Email, or User ID)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('users.name', 'like', "%{$search}%")
                  ->orWhere('users.email', 'like', "%{$search}%")
                  ->orWhere('users.id', $search);
            });
        }

        // 4. Apply Level Filter (e.g., "Show me only my Level 1 Directs")
        if ($request->filled('level')) {
            $query->where('user_networks.level', $request->level);
        }

        // 5. Apply Status Filter (Active vs Blocked)
        if ($request->filled('status')) {
            $isBlocked = $request->status === 'blocked' ? 1 : 0;
            $query->where('users.is_blocked', $isBlocked);
        }

        // 6. Sort and Paginate (Keep the query string so pagination links remember the filters!)
        $downlines = $query->orderBy('user_networks.level', 'asc')
                           ->orderBy('total_business', 'desc') // Show top performers first
                           ->paginate(20)
                           ->withQueryString();

        return view('Basic.Dashboard.DownlineMember', compact('downlines'));
    }
}
