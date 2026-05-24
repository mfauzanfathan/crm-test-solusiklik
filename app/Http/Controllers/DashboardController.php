<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use App\Models\Lead;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalDeal = Deal::count();

        $totalOmzet = Deal::sum('omzet');

        $totalLead = Lead::count();

        // Grafik penjualan per bulan
        $salesChart = Deal::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(omzet) as total')
            )
            ->whereYear('created_at', date('Y'))
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->orderBy('month')
            ->get();

        return view('dashboard.index', compact(
            'totalDeal',
            'totalOmzet',
            'totalLead',
            'salesChart'
        ));
    }
}