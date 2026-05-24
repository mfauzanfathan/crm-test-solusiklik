<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Deal;
use App\Models\Lead;
use App\Models\User;

class DealController extends Controller
{
    // =========================
    // INDEX (SECURE + FILTER)
    // =========================
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = Deal::with(['lead', 'user']);

        if ($user->role !== 'superadmin') {
            $query->where('division_id', $user->division_id);
        }

        if ($request->month) {
            $query->whereMonth('transaction_date', $request->month);
        }

        if ($request->year) {
            $query->whereYear('transaction_date', $request->year);
        }

        if ($request->from_date && $request->to_date) {
            $query->whereBetween('transaction_date', [
                $request->from_date,
                $request->to_date
            ]);
        }

        if ($request->sort == 'omzet_asc') {
            $query->orderBy('omzet', 'asc');
        } elseif ($request->sort == 'omzet_desc') {
            $query->orderBy('omzet', 'desc');
        } else {
            $query->latest();
        }

        $deals = $query->get();

        return view('deals.index', compact('deals'));
    }

    public function create()
    {
        $user = auth()->user();
        if ($user->role === 'superadmin') {
            $leads = Lead::all();
            $users = User::all();
        } else {
            $leads = Lead::where('division_id', $user->division_id)->get();
            $users = User::where('division_id', $user->division_id)->get();
        }

        return view('deals.create', compact('leads', 'users'));
    }
}