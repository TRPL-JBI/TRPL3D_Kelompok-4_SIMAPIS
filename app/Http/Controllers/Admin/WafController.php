<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WafLog;
use Illuminate\Http\Request;

class WafController extends Controller
{
    public function index(Request $request)
    {
        $query = WafLog::query();

        // Filter
        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('ip_address', 'like', "%{$search}%")
                  ->orWhere('attack_type', 'like', "%{$search}%")
                  ->orWhere('uri', 'like', "%{$search}%")
                  ->orWhere('payload', 'like', "%{$search}%");
            });
        }
        if ($attackType = $request->get('attack_type')) {
            $query->where('attack_type', $attackType);
        }
        if ($severity = $request->get('severity')) {
            $query->where('severity', $severity);
        }

        $logs = $query->orderBy('created_at', 'desc')->paginate(50);

        // Statistik
        $totalBlocked = WafLog::count();
        $totalToday = WafLog::whereDate('created_at', today())->count();
        $attackTypes = WafLog::selectRaw('attack_type, COUNT(*) as total')
            ->groupBy('attack_type')
            ->orderByDesc('total')
            ->get();
        $severityCounts = WafLog::selectRaw('severity, COUNT(*) as total')
            ->groupBy('severity')
            ->orderByDesc('total')
            ->get();
        $topIps = WafLog::selectRaw('ip_address, COUNT(*) as total')
            ->groupBy('ip_address')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        // Data untuk chart (7 hari terakhir)
        $chartLabels = [];
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $chartLabels[] = $date->format('d M');
            $chartData[] = WafLog::whereDate('created_at', $date)->count();
        }

        return view('admin.waf.index', compact(
            'logs', 'totalBlocked', 'totalToday',
            'attackTypes', 'severityCounts', 'topIps',
            'chartLabels', 'chartData'
        ));
    }

    public function show($id)
    {
        $log = WafLog::findOrFail($id);
        return view('admin.waf.show', compact('log'));
    }

    public function destroy($id)
    {
        WafLog::findOrFail($id)->delete();
        return redirect()->route('waf.index')->with('status', 'Log berhasil dihapus.');
    }

    public function clear()
    {
        WafLog::truncate();
        return redirect()->route('waf.index')->with('status', 'Semua log berhasil dibersihkan.');
    }
}
