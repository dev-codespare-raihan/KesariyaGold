<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DownlineMemberController extends Controller
{
    public function DownlineMember(Request $request)
    {
        // 1. Build the ultra-efficient query
        $query = User::query()
            ->select('users.*', 'user_networks.level')
            ->join('user_networks', 'users.id', '=', 'user_networks.descendant_id')
            ->where('user_networks.ancestor_id', auth()->id())
            ->where('user_networks.level', '>', 0)

            // 2. PERSONAL BUSINESS: Sum of the user's own active investments
            ->withSum([
                'investments as personal_business' => function ($query) {
                    $query->where('status', 'active');
                }
            ], 'amount')

            // 3. TEAM BUSINESS: Sum of all active investments made by this user's downline
            ->addSelect([
                'team_business' => function ($query) {
                    $query->selectRaw('COALESCE(SUM(amount), 0)')
                        ->from('investments')
                        ->where('status', 'active')
                        ->whereIn('user_id', function ($sub) {
                            $sub->select('descendant_id')
                                ->from('user_networks')
                                ->whereColumn('ancestor_id', 'users.id')
                                ->where('level', '>', 0); // Look at their descendants
                        });
                }
            ])

            // 4. Status Flags: Check both tables independently
            ->withExists([
                'investments as has_genuine_investment' => function ($query) {
                    $query->where('status', 'active');
                }
            ])
            ->withExists('bookings as has_booking');

        // 5. Apply Search Filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('users.name', 'like', "%{$search}%")
                    ->orWhere('users.email', 'like', "%{$search}%")
                    ->orWhere('users.referral_code', $search);
            });
        }

        // 6. Apply Level Filter
        if ($request->filled('level')) {
            $query->where('user_networks.level', $request->level);
        }

        // 7. Apply Advanced Status Filter
        if ($request->filled('status')) {
            $status = $request->status;
            if ($status === 'blocked') {
                $query->where('users.is_blocked', 1);
            } elseif ($status === 'active') {
                $query->where('users.is_blocked', 0)->has('investments');
            } elseif ($status === 'booking') {
                $query->where('users.is_blocked', 0)->has('bookings')->doesntHave('investments');
            } elseif ($status === 'inactive') {
                $query->where('users.is_blocked', 0)->doesntHave('investments')->doesntHave('bookings');
            }
        }

        // 8. Sort and Paginate (Now ordered by who has the biggest Team Business!)
        $downlines = $query->orderBy('team_business', 'desc')
            ->orderBy('user_networks.level', 'asc')
            ->paginate(50)
            ->withQueryString();

        return view('Basic.Dashboard.DownlineMember', compact('downlines'));
    }
}