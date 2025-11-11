<?php

namespace App\Http\Controllers\View;

use App\Http\Controllers\Controller;
use App\Models\Meja;
use App\Models\Menu;
use App\Models\Pesanan;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ViewController extends Controller
{
    public function dashboard()
    {
        $today = now()->toDateString();
        
        $todayTransactions = Transaksi::whereDate('created_at', $today)->get();
        
        $todayRevenue = $todayTransactions->sum('total');
        $todayPaid = $todayTransactions->sum('bayar');
        $todayTransactionCount = $todayTransactions->count();
        
        $todayOrders = Pesanan::whereDate('created_at', $today)->count();
        
        $activeTables = Meja::where('status', 'tidak_tersedia')->count();
        $availableTables = Meja::where('status', 'tersedia')->count();
        
        $todayCustomers = Pesanan::whereDate('created_at', $today)
            ->distinct('id_pelanggan')
            ->count();
        
        $chartData = [];
        $chartTransactionCount = [];
        $chartLabels = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $dayName = now()->subDays($i)->format('l');
            
            $dayNames = [
                'Monday' => 'Senin',
                'Tuesday' => 'Selasa', 
                'Wednesday' => 'Rabu',
                'Thursday' => 'Kamis',
                'Friday' => 'Jumat',
                'Saturday' => 'Sabtu',
                'Sunday' => 'Minggu'
            ];
            
            $dailyRevenue = Transaksi::whereDate('created_at', $date)->sum('total');
            $dailyTransactionCount = Transaksi::whereDate('created_at', $date)->count();
            
            $chartData[] = $dailyRevenue;
            $chartTransactionCount[] = $dailyTransactionCount;
            $chartLabels[] = $dayNames[$dayName] ?? $dayName;
        }
        
        $user = Auth::user();
        
        if (!$user) {
            $user = (object) [
                'name_user' => 'Guest',
                'role' => 'guest'
            ];
        }
        
        return view('Dashboard.index', compact(
            'todayRevenue',
            'todayPaid', 
            'todayTransactionCount',
            'todayOrders',
            'activeTables',
            'availableTables',
            'todayCustomers',
            'chartData',
            'chartTransactionCount',
            'chartLabels',
            'user'
        ));
    }

    public function order(){
        $menus = Menu::all();
        $mejas = Meja::all();

        return view('Dashboard.Systems.Order.index', compact('menus', 'mejas'));
    }

    public function order_list(){
        $pesanans = Pesanan::with(['menu', 'pelanggan', 'meja', 'user'])
            ->whereDoesntHave('transaksi')
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('id_meja');
        
        return view('Dashboard.Systems.Order.list', compact('pesanans'));
    }

    public function transaction(){
        $pesanans = Pesanan::with(['menu', 'pelanggan', 'meja', 'user'])
            ->whereDoesntHave('transaksi')
            ->get()
            ->groupBy('id_meja');
        
        return view('Dashboard.Systems.Transaction.index', compact('pesanans'));
    }

    public function transaction_list(){
        $groupedTransaksis = Transaksi::with(['pesanan.menu', 'pesanan.pelanggan', 'pesanan.meja', 'pesanan.user'])
            ->orderBy('id', 'desc')
            ->get()
            ->groupBy('pesanan.id_pelanggan')
            ->map(function ($transactions) {
                $latestTransaction = $transactions->first();
                $allTransactions = $transactions;
                $totalAmount = $allTransactions->sum('total');
                $totalPaid = $allTransactions->sum('bayar');
                
                return (object) [
                    'customer' => $latestTransaction->pesanan->pelanggan,
                    'latest_transaction' => $latestTransaction,
                    'all_transactions' => $allTransactions,
                    'total_amount' => $totalAmount,
                    'total_paid' => $totalPaid,
                    'transaction_count' => $allTransactions->count(),
                    'meja' => $latestTransaction->pesanan->meja,
                    'date' => $latestTransaction->created_at
                ];
            });
        
        return view('Dashboard.Systems.Transaction.list', compact('groupedTransaksis'));
    }

    public function report(){
        $groupedTransaksis = Transaksi::with(['pesanan.menu', 'pesanan.pelanggan', 'pesanan.meja', 'pesanan.user'])
            ->orderBy('id', 'desc')
            ->get()
            ->groupBy('pesanan.id_pelanggan')
            ->map(function ($transactions) {
                $latestTransaction = $transactions->first();
                
                $allTransactions = $transactions;
                
                $totalAmount = $allTransactions->sum('total');
                $totalPaid = $allTransactions->sum('bayar');
                
                return (object) [
                    'customer' => $latestTransaction->pesanan->pelanggan,
                    'latest_transaction' => $latestTransaction,
                    'all_transactions' => $allTransactions,
                    'total_amount' => $totalAmount,
                    'total_paid' => $totalPaid,
                    'transaction_count' => $allTransactions->count(),
                    'meja' => $latestTransaction->pesanan->meja,
                    'date' => $latestTransaction->created_at
                ];
            });
        
        return view('Dashboard.Systems.Report.index', compact('groupedTransaksis'));
    }

    public function report_show($id){
        $transaksi = Transaksi::with(['pesanan.menu', 'pesanan.pelanggan', 'pesanan.meja', 'pesanan.user'])->find($id);
        
        if (!$transaksi) {
            return redirect()->back()->with('failed', 'Transaksi tidak ditemukan');
        }

        $allTransaksis = Transaksi::with(['pesanan.menu', 'pesanan.pelanggan', 'pesanan.meja', 'pesanan.user'])
            ->whereHas('pesanan', function($query) use ($transaksi) {
                $query->where('id_pelanggan', $transaksi->pesanan->id_pelanggan);
            })
            ->orderBy('created_at', 'asc')
            ->get();

        $totalAmount = $allTransaksis->sum('total');
        $totalPaid = $allTransaksis->sum('bayar');

        return view('Dashboard.Systems.Report.show', compact('transaksi', 'allTransaksis', 'totalAmount', 'totalPaid'));
    }

    
}
