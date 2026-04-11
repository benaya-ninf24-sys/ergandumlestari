<?php

namespace App\Filament\Admin\Pages;

use App\Models\Order;
use App\Models\Product;
use App\Models\Customer;
use App\Models\OrderItem;
use Filament\Pages\Page;
use Filament\Support\Enums\MaxWidth;
use Carbon\Carbon;

class Dashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static string $view = 'filament.admin.pages.dashboard';
    protected static ?int $navigationSort = -2;
    protected static ?string $title = 'Dashboard';
    
    protected ?array $cachedData = null;

    public function getMaxContentWidth(): MaxWidth
    {
        return MaxWidth::Full;
    }

    public function getViewData(): array
    {
        if ($this->cachedData) {
            return $this->cachedData;
        }

        $currentMonth = Carbon::now();
        $previousMonth = $currentMonth->copy()->subMonth();
        
        // ===== STAT CARDS DATA =====
        
        $currentOmzet = Order::whereYear('created_at', $currentMonth->year)
            ->whereMonth('created_at', $currentMonth->month)
            ->sum('grand_total');
        
        $previousOmzet = Order::whereYear('created_at', $previousMonth->year)
            ->whereMonth('created_at', $previousMonth->month)
            ->sum('grand_total');
        
        $omzetChange = $previousOmzet > 0 
            ? (($currentOmzet - $previousOmzet) / $previousOmzet * 100) 
            : 0;
        
        $currentNota = Order::whereYear('created_at', $currentMonth->year)
            ->whereMonth('created_at', $currentMonth->month)
            ->count();
        
        $previousNota = Order::whereYear('created_at', $previousMonth->year)
            ->whereMonth('created_at', $previousMonth->month)
            ->count();
        
        $notaChange = $previousNota > 0 
            ? (($currentNota - $previousNota) / $previousNota * 100) 
            : 0;
        
        $currentQty = OrderItem::whereYear('created_at', $currentMonth->year)
            ->whereMonth('created_at', $currentMonth->month)
            ->sum('qty');
        
        $previousQty = OrderItem::whereYear('created_at', $previousMonth->year)
            ->whereMonth('created_at', $previousMonth->month)
            ->sum('qty');
        
        $qtyChange = $previousQty > 0 
            ? (($currentQty - $previousQty) / $previousQty * 100) 
            : 0;
        
        $currentAvgTransaksi = $currentNota > 0 ? $currentOmzet / $currentNota : 0;
        $previousAvgTransaksi = $previousNota > 0 ? $previousOmzet / $previousNota : 0;
        $avgChange = $previousAvgTransaksi > 0 
            ? (($currentAvgTransaksi - $previousAvgTransaksi) / $previousAvgTransaksi * 100) 
            : 0;
        
        $totalPiutang = Order::where('remaining_balance', '>', 0)->sum('remaining_balance');
        $totalHutang = 0;
        
        $customerAktif = Order::whereYear('created_at', $currentMonth->year)
            ->whereMonth('created_at', $currentMonth->month)
            ->distinct('customer_id')
            ->count('customer_id');
        
        $totalCustomer = Customer::count();
        
        // ===== CHARTS DATA =====
        
        $dailySales = Order::whereYear('created_at', $currentMonth->year)
            ->whereMonth('created_at', $currentMonth->month)
            ->selectRaw("strftime('%d', created_at) as day, SUM(grand_total) as total")
            ->groupByRaw("strftime('%d', created_at)")
            ->orderByRaw("strftime('%d', created_at)")
            ->get()
            ->mapWithKeys(fn($item) => [(int)$item->day => $item->total]);
        
        $daysInMonth = $currentMonth->daysInMonth;
        $dailyChartData = [];
        for ($i = 1; $i <= $daysInMonth; $i++) {
            $dailyChartData[$i] = $dailySales->get($i, 0) / 1000000;
        }
        
        $monthlySales = Order::selectRaw("strftime('%m', created_at) as month, SUM(grand_total) as total")
            ->whereYear('created_at', Carbon::now()->year)
            ->groupByRaw("strftime('%m', created_at)")
            ->orderByRaw("strftime('%m', created_at)")
            ->get()
            ->mapWithKeys(fn($item) => [
                Carbon::create()->month((int)$item->month)->format('M') => $item->total / 1000000
            ]);
        
        $monthlyChartData = [];
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        foreach ($months as $month) {
            $monthlyChartData[$month] = $monthlySales->get($month, 0);
        }
        
        $currentDailyTrend = Order::whereYear('created_at', $currentMonth->year)
            ->whereMonth('created_at', $currentMonth->month)
            ->selectRaw("strftime('%d', created_at) as day, SUM(grand_total) as total")
            ->groupByRaw("strftime('%d', created_at)")
            ->pluck('total', 'day')
            ->mapWithKeys(fn($v, $k) => [(int)$k => $v]);
        
        $previousDailyTrend = Order::whereYear('created_at', $previousMonth->year)
            ->whereMonth('created_at', $previousMonth->month)
            ->selectRaw("strftime('%d', created_at) as day, SUM(grand_total) as total")
            ->groupByRaw("strftime('%d', created_at)")
            ->pluck('total', 'day')
            ->mapWithKeys(fn($v, $k) => [(int)$k => $v]);
        
        $dailyTrendData = [];
        $maxDays = max($daysInMonth, $previousMonth->daysInMonth);
        for ($i = 1; $i <= $maxDays; $i++) {
            $dailyTrendData['current'][$i] = $currentDailyTrend->get($i, 0) / 1000000;
            $dailyTrendData['previous'][$i] = $previousDailyTrend->get($i, 0) / 1000000;
        }
        
        $newCustomerOrders = Order::whereYear('created_at', $currentMonth->year)
            ->whereMonth('created_at', $currentMonth->month)
            ->distinct('customer_id')
            ->count('customer_id');
        
        $allTimeOrders = Order::distinct('customer_id')->count('customer_id');
        $repeatCustomers = $allTimeOrders - $newCustomerOrders;
        
        $newOmzet = Order::whereYear('created_at', $currentMonth->year)
            ->whereMonth('created_at', $currentMonth->month)
            ->groupBy('customer_id')
            ->orderByRaw('MAX(created_at) DESC')
            ->limit($newCustomerOrders)
            ->sum('grand_total');
        
        $repeatOmzet = $currentOmzet - $newOmzet;
        
        $salesmanOmzet = Order::whereYear('created_at', $currentMonth->year)
            ->whereMonth('created_at', $currentMonth->month)
            ->with('sales')
            ->selectRaw('sales_id, SUM(grand_total) as total, COUNT(*) as orderCount')
            ->groupBy('sales_id')
            ->orderByRaw('SUM(grand_total) DESC')
            ->get()
            ->map(fn($item) => [
                'name' => $item->sales->name ?? 'Tidak Ada Sales',
                'total' => $item->total / 1000000,
                'count' => $item->orderCount,
            ]);
        
        $topProducts = OrderItem::selectRaw('
            product_id,
            SUM(qty) as total_qty,
            SUM(qty * price) as total_omzet
        ')
            ->whereYear('created_at', $currentMonth->year)
            ->whereMonth('created_at', $currentMonth->month)
            ->with('product')
            ->groupBy('product_id')
            ->orderByRaw('SUM(qty * price) DESC')
            ->limit(10)
            ->get();
        
        $this->cachedData = [
            'stats' => [
                'omzet' => [
                    'value' => $currentOmzet,
                    'change' => $omzetChange,
                    'label' => 'Bulan lalu Rp ' . number_format($previousOmzet, 0),
                ],
                'nota' => [
                    'value' => $currentNota,
                    'change' => $notaChange,
                    'label' => 'Bulan lalu ' . $previousNota,
                ],
                'qty' => [
                    'value' => $currentQty,
                    'change' => $qtyChange,
                    'label' => 'Bulan lalu ' . number_format($previousQty, 0, ',', '.') . ' Rb',
                ],
                'avgTransaksi' => [
                    'value' => $currentAvgTransaksi,
                    'change' => $avgChange,
                    'label' => 'Bulan lalu Rp ' . number_format($previousAvgTransaksi, 0),
                ],
                'piutang' => [
                    'value' => $totalPiutang,
                    'label' => 'Total piutang keseluruhan',
                ],
                'hutang' => [
                    'value' => $totalHutang,
                    'label' => 'Total hutang keseluruhan',
                ],
                'customerAktif' => [
                    'value' => $customerAktif,
                    'change' => $totalCustomer > 0 ? ($customerAktif / $totalCustomer * 100) : 0,
                    'label' => 'Bulan lalu ' . $totalCustomer . ' (-0%)',
                ],
            ],
            'charts' => [
                'daily' => $dailyChartData,
                'monthly' => $monthlyChartData,
                'dailyTrend' => $dailyTrendData,
                'customerRatio' => [
                    'new' => $newOmzet / 1000000,
                    'repeat' => $repeatOmzet / 1000000,
                ],
                'salesman' => $salesmanOmzet->toArray(),
            ],
            'topProducts' => $topProducts,
            'currentMonth' => $currentMonth->format('F Y'),
        ];
        
        return $this->cachedData;
    }
}
