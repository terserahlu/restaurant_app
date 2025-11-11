@extends('layouts.dashboard.app')

@section('title', 'Detail Pelanggan - Restaurant Nabz')
@section('breadcrumb', 'Pelanggan / Detail')
@section('page-title', 'Detail Pelanggan')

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
  
  .btn-danger {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
    border: none;
    color: white;
    transition: all 0.3s ease;
  }
  
  .btn-danger:hover {
    background: linear-gradient(135deg, #ff5252 0%, #e53e3e 100%);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(255, 107, 107, 0.3);
  }
  
  .card-hover {
    transition: all 0.3s ease;
  }
  
  .card-hover:hover {
    transform: translateY(-4px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
  }
</style>
@endsection

@section('content')
<div class="w-full px-6 py-6 mx-auto">
  <!-- Header Section -->
  <div class="mb-8">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
      <div>
        <h1 class="text-3xl font-bold text-slate-800 dark:text-white mb-2">Detail Pelanggan</h1>
        <p class="text-white dark:text-white text-lg">Informasi lengkap pelanggan</p>
      </div>
      <div class="flex flex-col sm:flex-row gap-3">
        <a href="{{ route('pelanggan.index') }}" class="btn-secondary inline-flex items-center justify-center px-6 py-3 rounded-xl font-semibold text-sm shadow-lg">
          <i class="fas fa-arrow-left mr-2"></i>
          Kembali ke Daftar
        </a>
      </div>
    </div>
  </div>

  <!-- Success/Error Messages -->
  @if (session('success'))
    <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-400 rounded-lg shadow-sm">
      <div class="flex items-center">
        <i class="fas fa-check-circle text-green-500 mr-3 text-lg"></i>
        <div class="flex-1">
          <p class="text-green-800 font-medium">{{ session('success') }}</p>
        </div>
        <button type="button" onclick="this.parentElement.parentElement.style.display='none'" class="text-green-600 hover:text-green-800 text-xl font-bold cursor-pointer ml-4">&times;</button>
      </div>
    </div>
  @endif

  @if (session('failed'))
    <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-400 rounded-lg shadow-sm">
      <div class="flex items-center">
        <i class="fas fa-exclamation-circle text-red-500 mr-3 text-lg"></i>
        <div class="flex-1">
          <p class="text-red-800 font-medium">{{ session('failed') }}</p>
        </div>
        <button type="button" onclick="this.parentElement.parentElement.style.display='none'" class="text-red-600 hover:text-red-800 text-xl font-bold cursor-pointer ml-4">&times;</button>
      </div>
    </div>
  @endif

  <!-- Pelanggan Detail Card -->
  <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-700 overflow-hidden card-hover">
    <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-700">
      <h3 class="text-lg font-semibold text-slate-800 dark:text-white flex items-center">
        <i class="fas fa-user mr-2 text-blue-500"></i>
        Informasi Pelanggan
      </h3>
    </div>
    
    <div class="p-6">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Profile Section -->
        <div class="space-y-6">
          <div class="flex items-center space-x-4">
            <div class="w-20 h-20 bg-gradient-to-br from-green-400 to-blue-500 rounded-full flex items-center justify-center">
              <i class="fas fa-user text-white text-2xl"></i>
            </div>
            <div>
              <h2 class="text-2xl font-bold text-slate-800 dark:text-white">{{ $pelanggan->name_pelanggan }}</h2>
              <p class="text-slate-600 dark:text-slate-400">ID: #{{ $pelanggan->id }}</p>
            </div>
          </div>
          
          <div class="space-y-4">
            <div class="flex items-center space-x-3">
              <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center">
                <i class="fas fa-venus-mars text-blue-600 dark:text-blue-400"></i>
              </div>
              <div>
                <p class="text-sm text-slate-500 dark:text-slate-400">Jenis Kelamin</p>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-sm font-medium {{ $pelanggan->gender ? 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200' : 'bg-pink-100 text-pink-800 dark:bg-pink-900 dark:text-pink-200' }}">
                  <i class="fas {{ $pelanggan->gender ? 'fa-mars' : 'fa-venus' }} mr-1"></i>
                  {{ $pelanggan->gender ? 'Laki-laki' : 'Perempuan' }}
                </span>
              </div>
            </div>
            
            <div class="flex items-center space-x-3">
              <div class="w-10 h-10 bg-green-100 dark:bg-green-900 rounded-lg flex items-center justify-center">
                <i class="fas fa-phone text-green-600 dark:text-green-400"></i>
              </div>
              <div>
                <p class="text-sm text-slate-500 dark:text-slate-400">No. Telepon</p>
                <p class="text-lg font-semibold text-slate-800 dark:text-white">{{ $pelanggan->phone_number }}</p>
              </div>
            </div>
            
            <div class="flex items-start space-x-3">
              <div class="w-10 h-10 bg-purple-100 dark:bg-purple-900 rounded-lg flex items-center justify-center mt-1">
                <i class="fas fa-map-marker-alt text-purple-600 dark:text-purple-400"></i>
              </div>
              <div>
                <p class="text-sm text-slate-500 dark:text-slate-400">Alamat</p>
                <p class="text-lg font-semibold text-slate-800 dark:text-white">{{ $pelanggan->address }}</p>
              </div>
            </div>
          </div>
        </div>
  </div>

  <!-- Recent Orders Section -->
  @if($pelanggan->pesanans->count() > 0)
  <div class="mt-8 bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-700 overflow-hidden card-hover">
    <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-700">
      <div class="flex items-center justify-between">
        <h3 class="text-lg font-semibold text-slate-800 dark:text-white flex items-center">
          <i class="fas fa-history mr-2 text-blue-500"></i>
          Riwayat Pesanan
        </h3>
        <div class="flex items-center space-x-4 text-sm text-slate-600 dark:text-slate-400">
          <span class="flex items-center">
            <i class="fas fa-shopping-cart mr-1"></i>
            {{ $pelanggan->pesanans->count() }} pesanan
          </span>
          <span class="flex items-center ml-2">
            <i class="fas fa-money-bill-wave mr-1"></i>
            Total: Rp {{ number_format($pelanggan->pesanans->sum(function($p) { return $p->menu->harga * $p->jumlah; }), 0, ',', '.') }}
          </span>
        </div>
      </div>
    </div>
    
    <div class="overflow-x-auto">
      <table class="w-full">
        <thead class="bg-slate-100 dark:bg-slate-700">
          <tr>
            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wider">No</th>
            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wider">Menu yang Dipesan</th>
            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wider">Jumlah</th>
            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wider">Harga Satuan</th>
            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wider">Subtotal</th>
            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wider">Tanggal</th>
            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wider">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-200 dark:divide-slate-600">
          @foreach($pelanggan->pesanans->take(10) as $index => $pesanan)
            <tr class="hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="inline-flex items-center justify-center w-8 h-8 bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 text-sm font-semibold rounded-full">
                  {{ $index + 1 }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                  <div class="flex-shrink-0 w-10 h-10">
                    <div class="w-10 h-10 bg-gradient-to-br from-green-400 to-blue-500 rounded-lg flex items-center justify-center">
                      <i class="fas fa-utensils text-white text-sm"></i>
                    </div>
                  </div>
                  <div class="ml-4">
                    <div class="text-sm font-semibold text-slate-900 dark:text-white">{{ $pesanan->menu->name_menu }}</div>
                    <div class="text-sm text-slate-500 dark:text-slate-400">Meja {{ $pesanan->meja->nomer_meja }}</div>
                  </div>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                    {{ $pesanan->jumlah }}x
                  </span>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-900 dark:text-white">
                Rp {{ number_format($pesanan->menu->harga, 0, ',', '.') }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-green-600 dark:text-green-400">
                Rp {{ number_format($pesanan->menu->harga * $pesanan->jumlah, 0, ',', '.') }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-900 dark:text-white">
                <div>{{ $pesanan->created_at->format('d M Y') }}</div>
                <div class="text-xs text-slate-500 dark:text-slate-400">{{ $pesanan->created_at->format('H:i') }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                @if($pesanan->transaksi)
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                    <i class="fas fa-check-circle mr-1"></i>
                    Sudah Dibayar
                  </span>
                @else
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                    <i class="fas fa-clock mr-1"></i>
                    Belum Dibayar
                  </span>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @else
  <div class="mt-8 bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-700 overflow-hidden card-hover">
    <div class="px-6 py-12 text-center">
      <div class="w-20 h-20 bg-slate-100 dark:bg-slate-700 rounded-full flex items-center justify-center mx-auto mb-4">
        <i class="fas fa-shopping-cart text-3xl text-slate-400 dark:text-slate-500"></i>
      </div>
      <h3 class="text-lg font-semibold text-slate-800 dark:text-white mb-2">Belum Ada Pesanan</h3>
      <p class="text-slate-600 dark:text-slate-400">Pelanggan ini belum melakukan pesanan apapun</p>
    </div>
  </div>
  @endif
</div>
@endsection
