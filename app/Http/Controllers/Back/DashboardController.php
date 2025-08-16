<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Models\Cms\Device;
use App\Models\Cms\pelanggan;
use App\Models\Cms\Brand;
use App\Models\Cms\ServiceNote;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistics
        $totalDevices = Device::count();
        $totalCustomers = pelanggan::count();
        $totalBrands = Brand::where('status', 1)->count();
        $completedServices = Device::where('status', 'selesai')->count();
        
        // Recent devices
        $recentDevices = Device::with(['customer', 'brand'])
                              ->latest()
                              ->limit(5)
                              ->get();
        
        // Status distribution
        $statusStats = [
            'baru_masuk' => Device::where('status', 'baru_masuk')->count(),
            'sedang_dikerjakan' => Device::where('status', 'sedang_dikerjakan')->count(),
            'selesai' => Device::where('status', 'selesai')->count(),
        ];
        
        // Brand distribution
        $brandStats = Brand::withCount('devices')
                          ->where('status', 1)
                          ->orderBy('devices_count', 'desc')
                          ->limit(5)
                          ->get();
        
        // Monthly revenue (this year)
        $monthlyRevenue = ServiceNote::selectRaw('MONTH(created_at) as month, SUM(final_cost) as total')
                                   ->whereYear('created_at', date('Y'))
                                   ->groupBy('month')
                                   ->get()
                                   ->pluck('total', 'month');
        
        return view('back.dashboard', compact(
            'totalDevices',
            'totalCustomers', 
            'totalBrands',
            'completedServices',
            'recentDevices',
            'statusStats',
            'brandStats',
            'monthlyRevenue'
        ));
    }

    public function reports(Request $request)
    {
        $period = $request->get('period', 'daily');
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        
        $query = Device::with(['customer', 'brand', 'serviceNote'])
                      ->whereBetween('date_received', [$startDate, $endDate]);
        
        $devices = $query->get();
        
        // Summary
        $totalDevices = $devices->count();
        $completedDevices = $devices->where('status', 'selesai')->count();
        $totalRevenue = $devices->sum('serviceNote.final_cost');
        
        // By brand
        $brandReports = $devices->groupBy('brand.name')
                               ->map(function($items, $brand) {
                                   return [
                                       'brand' => $brand,
                                       'count' => $items->count(),
                                       'completed' => $items->where('status', 'selesai')->count(),
                                       'revenue' => $items->sum('serviceNote.final_cost')
                                   ];
                               });
        
        return view('back.reports', compact(
            'devices',
            'totalDevices',
            'completedDevices', 
            'totalRevenue',
            'brandReports',
            'period',
            'startDate',
            'endDate'
        ));
    }
}
