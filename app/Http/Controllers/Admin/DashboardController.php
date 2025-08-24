<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Basic Counts
        $stats = [
            'totalBrands' => Brand::count(),
            'totalCategories' => Category::count(),
            'totalProducts' => Product::count(),
            'totalUsers' => User::count(),
            'totalSales' => Sale::count(),
            'totalRevenue' => Sale::sum('sub_total') + Sale::sum('taxes'),
        ];

        // Recent Sales (last 10)
        $recentSales = Sale::with('product')
            ->latest()
            ->take(10)
            ->get();

        // Sales Chart Data (last 30 days)
        $salesChart = $this->getSalesChartData();

        // Low Stock Products
        $lowStockProducts = Product::where('inventory', '<=', 10)
            ->orderBy('inventory')
            ->take(5)
            ->get();

        return view('admin.pages.dashboard', compact(
            'stats',
            'recentSales',
            'salesChart',
            'lowStockProducts'
        ));
    }

    protected function getSalesChartData()
    {
        $endDate = Carbon::today();
        $startDate = Carbon::today()->subDays(30);

        $salesData = Sale::selectRaw('DATE(created_at) as date, COUNT(*) as count, SUM(sub_total + taxes) as revenue')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Format for Chart.js
        $labels = [];
        $salesCount = [];
        $revenueData = [];

        $currentDate = $startDate->copy();
        while ($currentDate <= $endDate) {
            $dateString = $currentDate->format('Y-m-d');
            $labels[] = $currentDate->format('M d');
            
            $sale = $salesData->firstWhere('date', $dateString);
            $salesCount[] = $sale ? $sale->count : 0;
            $revenueData[] = $sale ? $sale->revenue : 0;
            
            $currentDate->addDay();
        }

        return [
            'labels' => $labels,
            'sales' => $salesCount,
            'revenue' => $revenueData
        ];
    }
}