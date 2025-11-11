@extends('layouts.dashboard.app')

@section('title', 'Riwayat Transaksi - Restaurant Nabz')
@section('breadcrumb', 'Transaksi / Riwayat')
@section('page-title', 'Riwayat Transaksi')

@section('styles')
<style>
  .text-slate-700 { color: #334155 !important; }
  .text-slate-500 { color: #64748b !important; }
  .text-slate-400 { color: #94a3b8 !important; }
  .dark .text-white { color: #ffffff !important; }
  .dark .text-slate-400 { color: #94a3b8 !important; }
  
  .btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: white;
    transition: all 0.3s ease;
  }
  
  .btn-primary:hover {
    background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
  }
  
  .btn-secondary {
    background: #f8fafc;
    border: 2px solid #e2e8f0;
    color: #475569;
    transition: all 0.3s ease;
  }
  
  .btn-secondary:hover {
    background: #e2e8f0;
    border-color: #cbd5e1;
    transform: translateY(-1px);
  }
  
  .card-hover {
    transition: all 0.3s ease;
  }
  
  .card-hover:hover {
    transform: translateY(-4px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
  }
  
  .status-paid {
    background: linear-gradient(135deg, #4ade80 0%, #22c55e 100%);
    color: white;
  }
  
  .transaction-card {
    border-left: 4px solid #4ade80;
  }
</style>
@endsection

@section('content')
<div class="w-full px-6 py-6 mx-auto">
  <!-- Header Section -->
  <div class="mb-8">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
      <div>
        <h1 class="text-3xl font-bold text-slate-800 dark:text-white mb-2">Riwayat Transaksi</h1>
        <p class="text-white dark:text-white text-lg">Lihat semua transaksi yang telah diproses</p>
      </div>
      <div class="flex flex-col sm:flex-row gap-3">
        <a href="{{ route('transaction.index') }}" class="btn-primary inline-flex items-center justify-center px-6 py-3 rounded-xl font-semibold text-sm shadow-lg">
          <i class="fas fa-arrow-left mr-2"></i>
          Kembali ke Transaksi
        </a>
      </div>
    </div>
  </div>

  <!-- Statistics Cards as Small Horizontal Cards -->
  <div class="flex flex-row justify-between gap-4 mb-8 overflow-x-auto w-full max-w-full">
    <div class="flex-1 max-w-xs bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700 flex items-center px-5 py-4 mr-2 ml-2">
      <div class="w-10 h-10 bg-gradient-to-br from-green-400 to-blue-500 rounded-lg flex items-center justify-center mr-3">
        <i class="fas fa-users text-white text-base"></i>
      </div>
      <div>
        <h3 class="text-lg font-bold text-slate-800 dark:text-white leading-tight">{{ $groupedTransaksis->count() }}</h3>
        <p class="text-xs text-slate-600 dark:text-slate-400">Total Pelanggan</p>
      </div>
    </div>
    <div class="flex-1 max-w-xs bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700 flex items-center px-5 py-4 mr-2">
      <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-purple-500 rounded-lg flex items-center justify-center mr-3">
        <i class="fas fa-money-bill-wave text-white text-base"></i>
      </div>
      <div>
        <h3 class="text-lg font-bold text-slate-800 dark:text-white leading-tight">
          Rp {{ number_format($groupedTransaksis->sum('total_amount'), 0, ',', '.') }}
        </h3>
        <p class="text-xs text-slate-600 dark:text-slate-400">Total Pendapatan</p>
      </div>
    </div>
    <div class="flex-1 max-w-xs bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700 flex items-center px-5 py-4 mr-2">
      <div class="w-10 h-10 bg-gradient-to-br from-orange-400 to-red-500 rounded-lg flex items-center justify-center mr-3">
        <i class="fas fa-coins text-white text-base"></i>
      </div>
      <div>
        <h3 class="text-lg font-bold text-slate-800 dark:text-white leading-tight">
          Rp {{ number_format($groupedTransaksis->sum('total_paid'), 0, ',', '.') }}
        </h3>
        <p class="text-xs text-slate-600 dark:text-slate-400">Total Dibayar</p>
      </div>
    </div>
  </div>

  <!-- Transactions Table -->
  <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-700 overflow-hidden card-hover">
    <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-700">
      <h3 class="text-lg font-semibold text-slate-800 dark:text-white flex items-center">
        <i class="fas fa-list mr-2 text-blue-500"></i>
        Daftar Transaksi
      </h3>
    </div>
    
    <div class="overflow-x-auto">
      <table class="w-full">
        <thead class="bg-slate-100 dark:bg-slate-700">
          <tr>
            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wider">No</th>
            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wider">Pelanggan</th>
            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wider">Meja</th>
            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wider">Jumlah Transaksi</th>
            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wider">Total</th>
            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wider">Dibayar</th>
            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wider">Tanggal</th>
            <th class="px-6 py-4 text-center text-xs font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wider">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-200 dark:divide-slate-600">
          @forelse($groupedTransaksis as $index => $group)
            <tr class="hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                  <span class="inline-flex items-center justify-center w-8 h-8 bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 text-sm font-semibold rounded-full">
                    {{ $index + 1 }}
                  </span>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                  <div class="flex-shrink-0 w-10 h-10">
                    <div class="w-10 h-10 bg-gradient-to-br from-purple-400 to-pink-500 rounded-lg flex items-center justify-center">
                      <i class="fas fa-user text-white text-sm"></i>
                    </div>
                  </div>
                  <div class="ml-4">
                    <div class="text-sm font-semibold text-slate-900 dark:text-white">{{ $group->customer->name_pelanggan }}</div>
                    <div class="text-sm text-slate-500 dark:text-slate-400">{{ $group->customer->phone_number }}</div>
                  </div>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                  <div class="w-8 h-8 bg-gradient-to-br from-purple-400 to-pink-500 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-table text-white text-xs"></i>
                  </div>
                  <div class="text-sm font-semibold text-slate-900 dark:text-white">Meja {{ $group->meja->nomer_meja }}</div>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                  <div class="w-8 h-8 bg-gradient-to-br from-green-400 to-blue-500 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-receipt text-white text-xs"></i>
                  </div>
                  <div class="text-sm font-semibold text-slate-900 dark:text-white">{{ $group->transaction_count }} transaksi</div>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm font-bold text-slate-900 dark:text-white">
                  Rp {{ number_format($group->total_amount, 0, ',', '.') }}
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm font-bold text-green-600 dark:text-green-400">
                  Rp {{ number_format($group->total_paid, 0, ',', '.') }}
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-slate-900 dark:text-white">{{ $group->date->format('d M Y') }}</div>
                <div class="text-sm text-slate-500 dark:text-slate-400">{{ $group->date->format('H:i') }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-center">
                <div class="flex items-center justify-center space-x-2">
                  <a href="{{ route('transaction.show', $group->latest_transaction->id) }}" class="btn-secondary inline-flex items-center px-3 py-2 rounded-lg text-xs font-medium">
                    <i class="fas fa-eye mr-1"></i>
                    Lihat
                  </a>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="px-6 py-12 text-center">
                <div class="flex flex-col items-center justify-center">
                  <div class="w-20 h-20 bg-slate-100 dark:bg-slate-700 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-receipt text-3xl text-slate-400 dark:text-slate-500"></i>
                  </div>
                  <h3 class="text-lg font-semibold text-slate-800 dark:text-white mb-2">Belum Ada Transaksi</h3>
                  <p class="text-slate-600 dark:text-slate-400 mb-6">Belum ada transaksi yang tercatat</p>
                  <a href="{{ route('transaction.index') }}" class="btn-primary inline-flex items-center px-6 py-3 rounded-xl font-semibold text-sm shadow-lg">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali ke Transaksi
                  </a>
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection

