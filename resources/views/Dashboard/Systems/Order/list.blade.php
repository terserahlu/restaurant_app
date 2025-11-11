@extends('layouts.dashboard.app')

@section('title', 'Order List - Restaurant Nabz')
@section('breadcrumb', 'Order List')
@section('page-title', 'Order List')

@section('content')
<div class="w-full px-6 py-6 mx-auto">
  <!-- Header Section -->
  <div class="mb-8">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
      <div>
        <h1 class="text-3xl font-bold text-slate-800 dark:text-white mb-2">Daftar Pesanan</h1>
        <p class="text-white dark:text-white text-lg">Pesanan yang belum dibayar</p>
      </div>
      <div class="flex flex-col sm:flex-row gap-3">
        <a href="{{ route('order.index') }}" class="bg-white border-2 border-slate-200 text-slate-700 hover:bg-slate-100 hover:border-slate-300 inline-flex items-center justify-center px-6 py-3 rounded-xl font-semibold text-sm shadow-lg transition-all">
          Buat Pesanan Baru
        </a>
      </div>
    </div>
  </div>

  <!-- Success/Error Messages -->
  @if(session('success'))
    <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
      {{ session('success') }}
    </div>
  @endif

  @if(session('failed'))
    <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
      {{ session('failed') }}
    </div>
  @endif

  <!-- Orders List -->
  <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-700 overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-700">
      <h3 class="text-lg font-semibold text-slate-800 dark:text-white flex items-center">
        <i class="fas fa-list mr-2 text-blue-500"></i>
        Pesanan Belum Dibayar
      </h3>
      <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">Daftar pesanan yang menunggu pembayaran</p>
    </div>
    
    <div class="p-6">
      @if($pesanans->count() > 0)
        <div class="space-y-6">
          @foreach($pesanans as $mejaId => $mejaPesanans)
            @php
              $meja = $mejaPesanans->first()->meja;
              $totalAmount = $mejaPesanans->sum(function($pesanan) {
                return $pesanan->menu->harga * $pesanan->jumlah;
              });
            @endphp
            
            <!-- Table Card -->
            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-slate-700 dark:to-slate-600 rounded-xl p-6 border border-blue-200 dark:border-slate-600">
              <div class="flex items-center justify-between mb-4">
                <div class="flex items-center">
                  <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold text-lg mr-4">
                    {{ $meja->number }}
                  </div>
                  <div>
                    <h4 class="text-xl font-semibold text-slate-800 dark:text-white">Meja {{ $meja->number }}</h4>
                    <p class="text-sm text-slate-600 dark:text-slate-400">{{ $meja->seats }} kursi • {{ $mejaPesanans->count() }} pesanan</p>
                  </div>
                </div>
                <div class="text-right">
                  <div class="text-2xl font-bold text-blue-600 dark:text-blue-400">
                    Rp {{ number_format($totalAmount, 0, ',', '.') }}
                  </div>
                  <div class="text-sm text-slate-600 dark:text-slate-400">Total</div>
                </div>
              </div>

              <!-- Orders List -->
              <div class="space-y-3">
                @foreach($mejaPesanans as $pesanan)
                  <div class="bg-white dark:bg-slate-800 rounded-lg p-4 border border-slate-200 dark:border-slate-600 mt-2">
                    <div class="flex items-center justify-between">
                      <div class="flex items-center">
                        <div class="w-10 h-10 bg-slate-100 dark:bg-slate-700 rounded-lg flex items-center justify-center mr-3">
                          <i class="fas fa-utensils text-slate-600 dark:text-slate-400"></i>
                        </div>
                        <div>
                          <h5 class="font-semibold text-slate-800 dark:text-white">{{ $pesanan->menu->name_menu }}</h5>
                          <p class="text-sm text-slate-600 dark:text-slate-400">
                            {{ $pesanan->jumlah }}x • Rp {{ number_format($pesanan->menu->harga, 0, ',', '.') }}
                          </p>
                        </div>
                      </div>
                      <div class="text-right">
                        <div class="font-semibold text-slate-800 dark:text-white">
                          Rp {{ number_format($pesanan->menu->harga * $pesanan->jumlah, 0, ',', '.') }}
                        </div>
                        <div class="text-xs text-slate-500 dark:text-slate-400">
                          {{ $pesanan->created_at->format('H:i') }}
                        </div>
                      </div>
                    </div>
                    
                    <!-- Customer Info -->
                    <div class="mt-3 pt-3 border-t border-slate-200 dark:border-slate-600">
                      <div class="flex items-center text-sm text-slate-600 dark:text-slate-400">
                        <i class="fas fa-user mr-2"></i>
                        <span>{{ $pesanan->pelanggan->name_pelanggan }}</span>
                        <span class="mx-2">•</span>
                        <i class="fas fa-phone mr-1"></i>
                        <span>{{ $pesanan->pelanggan->phone_number }}</span>
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
          @endforeach
        </div>
      @else
        <!-- Empty State -->
        <div class="text-center py-12">
          <div class="w-24 h-24 bg-slate-100 dark:bg-slate-700 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-shopping-cart text-3xl text-slate-400"></i>
          </div>
          <h3 class="text-xl font-semibold text-slate-800 dark:text-white mb-2">Tidak Ada Pesanan</h3>
          <p class="text-slate-600 dark:text-slate-400 mb-6">Belum ada pesanan yang menunggu pembayaran</p>
          <a href="{{ route('order.index') }}" class="btn-primary inline-flex items-center justify-center px-6 py-3 rounded-xl font-semibold text-sm shadow-lg">
            <i class="fas fa-plus mr-2"></i>
            Buat Pesanan Baru
          </a>
        </div>
      @endif
    </div>
  </div>
</div>
@endsection
