<?php

namespace App\Http\Controllers;

use App\Models\UserNetwork;
use App\Models\User;
use Illuminate\Http\Request;

class MemberViewController extends Controller
{
    public function treeView()
    {
        return view('Basic.Dashboard.MemberView');
    }

    /**
     * Loads ONLY the Root user and their immediate Level 1 children.
     */
    public function getTree()
    {
        $rootUser = auth()->user();

        // 1. Get the root user's formatted data
        $tree = $this->formatNodeData($rootUser, 0);

        // 2. Fetch only DIRECT children (Level 1 in the network)
        $directChildIds = UserNetwork::where('ancestor_id', $rootUser->id)
            ->where('level', 1)
            ->pluck('descendant_id');

        // 3. Get the children data using the optimized bulk fetcher
        $tree['children'] = $this->fetchUsersWithStats($directChildIds, 1);

        return response()->json($tree);
    }

    /**
     * Lazy Load API: Fetches children dynamically when the user clicks the '+' button.
     */
    public function getChildren($userId)
    {
        // SECURITY: Ensure the requested user is actually in the logged-in user's downline!
        $isDownline = UserNetwork::where('ancestor_id', auth()->id())
            ->where('descendant_id', $userId)
            ->exists();

        if (!$isDownline) {
            return response()->json(['error' => 'Unauthorized access to network branch.'], 403);
        }

        // Find the level of the requested user relative to the root
        $networkLink = UserNetwork::where('ancestor_id', auth()->id())
            ->where('descendant_id', $userId)
            ->first();
            
        $childLevel = $networkLink ? $networkLink->level + 1 : 1;

        // Fetch their direct children
        $childIds = UserNetwork::where('ancestor_id', $userId)
            ->where('level', 1)
            ->pluck('descendant_id');

        $children = $this->fetchUsersWithStats($childIds, $childLevel);

        return response()->json($children);
    }

    /**
     * Optimized bulk query to get users and their financial stats instantly.
     */
    private function fetchUsersWithStats($userIds, $level)
    {
        if ($userIds->isEmpty()) {
            return [];
        }

        $users = User::whereIn('id', $userIds)
            // Get total active investments
            ->withSum(['investments as invest_amount' => function ($query) {
                $query->where('status', 'active');
            }], 'amount')
            // Get total commission income
            ->withSum('commissionEarnings as income', 'amount') 
            ->get();

        return $users->map(function ($user) use ($level) {
            return $this->formatNodeData($user, $level);
        })->toArray();
    }

    /**
     * Formats the user data to match exactly what the Volt Javascript expects.
     */
    private function formatNodeData($user, $level)
    {
        // Check if this user has any children of their own (for the '+' button)
        $hasChildren = UserNetwork::where('ancestor_id', $user->id)
            ->where('level', 1)
            ->exists();

        return [
            'id' => $user->id,
            'name' => $user->name,
            'level' => $level,
            // Fallback to 0 if the withSum query returned null
            'invest_amount' => $user->investments()->sum('amount') ?? 0, 
            'income' => $user->income ?? 0,
            // Assuming you have a status column. Adjust if needed.
            'status' => $user->status ?? 'active', 
            'has_children' => $hasChildren,
            // We do NOT load children here. The JS handles it via lazy loading!
        ];
    }
}
