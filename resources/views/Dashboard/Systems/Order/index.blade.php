@extends('layouts.dashboard.app')

@section('title', 'Buat Pesanan - Restaurant Nabz')
@section('breadcrumb', 'Order')
@section('page-title', 'Buat Pesanan')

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
  
  .menu-card {
    border: 2px solid #e2e8f0;
    transition: all 0.3s ease;
    cursor: pointer;
  }
  
  .menu-card:hover {
    border-color: #667eea;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.15);
  }
  
  .menu-card.selected {
    border-color: #667eea;
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.2);
  }
  
  .table-card {
    border: 2px solid #e2e8f0;
    transition: all 0.3s ease;
    cursor: pointer;
  }
  
  .table-card:hover {
    border-color: #667eea;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.15);
  }
  
  .table-card.selected {
    border-color: #667eea;
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.2);
  }
  
  .table-tersedia {
    background: linear-gradient(135deg, #4ade80 0%, #22c55e 100%);
    color: white;
  }
  
  .table-tidak-tersedia {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
    color: white;
  }
  
  .customer-card {
    border: 2px solid #e2e8f0;
    transition: all 0.3s ease;
    cursor: pointer;
  }
  
  .customer-card:hover {
    border-color: #667eea;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.15);
  }
  
  .customer-card.selected {
    border-color: #667eea;
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.2);
  }
  
  .quantity-input {
    width: 80px;
    text-align: center;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    padding: 8px;
    font-weight: 600;
  }
  
  .quantity-input:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    outline: none;
  }
  
  .order-summary {
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    border-radius: 16px;
    padding: 24px;
    border: 2px solid #e2e8f0;
  }
  
  .order-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid #e2e8f0;
  }
  
  .order-item:last-child {
    border-bottom: none;
  }
  
  /* Visual Table Styles for Order */
  .table-visual-order {
    position: relative;
    width: 100px;
    height: 100px;
    margin: 10px;
    cursor: pointer;
    transition: all 0.3s ease;
  }
  
  .table-visual-order:hover {
    transform: scale(1.05);
  }
  
  .table-visual-order.selected {
    transform: scale(1.1);
    box-shadow: 0 0 20px rgba(59, 130, 246, 0.5);
  }
  
  .table-visual-order.disabled {
    opacity: 0.5;
    cursor: not-allowed;
  }
  
  .table-circle-order {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    color: white;
    font-size: 12px;
    border: 2px solid white;
    box-shadow: 0 3px 6px rgba(0, 0, 0, 0.2);
  }
  
  .table-tersedia-order {
    background: linear-gradient(135deg, #4ade80 0%, #22c55e 100%);
  }
  
  .table-tidak-tersedia-order {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
  }
  
  .chair-order {
    position: absolute;
    width: 16px;
    height: 16px;
    background: #8b5cf6;
    border-radius: 50%;
    border: 1px solid white;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
  }
  
  .chair-top-order { top: 0; left: 50%; transform: translateX(-50%); }
  .chair-right-order { top: 50%; right: 0; transform: translateY(-50%); }
  .chair-bottom-order { bottom: 0; left: 50%; transform: translateX(-50%); }
  .chair-left-order { top: 50%; left: 0; transform: translateY(-50%); }
  .chair-top-left-order { top: 8px; left: 8px; }
  .chair-top-right-order { top: 8px; right: 8px; }
  .chair-bottom-left-order { bottom: 8px; left: 8px; }
  .chair-bottom-right-order { bottom: 8px; right: 8px; }
  
  .tables-grid-order {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
    gap: 15px;
    padding: 15px;
    justify-items: center;
  }
  
  .table-info-order {
    text-align: center;
    margin-top: 8px;
  }
  
  .table-number-order {
    font-size: 12px;
    font-weight: 600;
    color: #374151;
  }
  
  .table-status-order {
    font-size: 10px;
    padding: 2px 6px;
    border-radius: 10px;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  
  .status-tersedia-order {
    background: #dcfce7;
    color: #166534;
  }
  
  .status-tidak-tersedia-order {
    background: #fef2f2;
    color: #dc2626;
  }
  
  /* Visual Menu Styles for Order */
  .menu-visual-order {
    position: relative;
    width: 100%;
    height: 160px;
    cursor: pointer;
    transition: all 0.3s ease;
    border-radius: 20px;
    overflow: hidden;
    background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
    border: 2px solid #e2e8f0;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
  }
  
  .menu-visual-order:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    border-color: #667eea;
  }
  
  .menu-visual-order.selected {
    transform: translateY(-6px);
    box-shadow: 0 20px 40px rgba(102, 126, 234, 0.2);
    border-color: #667eea;
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
  }
  
  .menu-content-order {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 100%;
    padding: 20px;
    text-align: center;
  }
  
  .menu-icon-order {
    width: 70px;
    height: 70px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 12px;
    flex-shrink: 0;
  }
  
  .menu-icon-gradient-1 { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
  .menu-icon-gradient-2 { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
  .menu-icon-gradient-3 { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
  .menu-icon-gradient-4 { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }
  .menu-icon-gradient-5 { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
  .menu-icon-gradient-6 { background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); }
  
  .menu-info-order {
    width: 100%;
  }
  
  .menu-name-order {
    font-size: 16px;
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 8px;
    line-height: 1.3;
    word-wrap: break-word;
    overflow-wrap: break-word;
  }
  
  .menu-description-order {
    font-size: 12px;
    color: #64748b;
    margin-bottom: 12px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    line-height: 1.4;
  }
  
  .menu-price-order {
    font-size: 20px;
    font-weight: 700;
    color: #059669;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  
  .menu-price-order::before {
    content: 'Rp';
    font-size: 14px;
    margin-right: 4px;
  }
  
  .menu-selection-indicator {
    position: absolute;
    top: 16px;
    right: 16px;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  }
  
  .menu-visual-order.selected .menu-selection-indicator {
    background: #667eea;
    color: white;
    box-shadow: 0 4px 8px rgba(102, 126, 234, 0.3);
  }
  
  .menu-selection-indicator i {
    font-size: 14px;
  }
 
 /* Allow clicks to pass through indicator to the card */
 .menu-selection-indicator { pointer-events: none; }
  
   .menus-grid-order {
     display: grid;
     grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
     gap: 16px;
     padding: 20px;
     max-height: 500px;
     overflow-y: auto;
   }
  /* Grid layout for table selection (chessboard) */
  .layout-grid-order {
    display: grid;
    grid-template-columns: repeat(12, 1fr);
    grid-template-rows: repeat(8, 1fr);
    gap: 0;
    width: 100%;
    max-width: 900px;
    margin: 0 auto;
    padding: 10px;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
  }
  .layout-cell-order {
    position: relative;
    border-right: 1px solid #cbd5e1;
    border-bottom: 1px solid #cbd5e1;
    background: #f9fafb;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    color: #475569;
    cursor: pointer;
    user-select: none;
    aspect-ratio: 1 / 1;
    transition: background 0.2s ease, border-color 0.2s ease;
  }
  .layout-cell-order.empty:hover { background: #e6fffb; }
  .layout-cell-order.occupied.diisi { background: #fff7ed; }
  .grid-table-marker-order {
    width: 70%;
    height: 70%;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-weight: 700;
    font-size: 12px;
    border: 2px solid #fff;
    box-shadow: 0 2px 6px rgba(0,0,0,0.15);
  }
  .grid-table-tersedia-order { background: linear-gradient(135deg, #4ade80 0%, #22c55e 100%); }
  .grid-table-diisi-order { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); }
  .grid-table-tidak-order { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); }
  .mini-chair-order-small { position: absolute; width: 8px; height: 8px; background: #8b5cf6; border-radius: 50%; border: 1px solid #ffffff; box-shadow: 0 1px 2px rgba(0,0,0,0.2); pointer-events: none; }
  .mini-top-o { top: 2px; left: 50%; transform: translateX(-50%); }
  .mini-right-o { right: 2px; top: 50%; transform: translateY(-50%); }
  .mini-bottom-o { bottom: 2px; left: 50%; transform: translateX(-50%); }
  .mini-left-o { left: 2px; top: 50%; transform: translateY(-50%); }
  .mini-top-left-o { top: 3px; left: 3px; }
  .mini-top-right-o { top: 3px; right: 3px; }
  .mini-bottom-left-o { bottom: 3px; left: 3px; }
  .mini-bottom-right-o { bottom: 3px; right: 3px; }
  .cell-selected-order { outline: 2px solid #3b82f6; outline-offset: -1px; }
  
  /* Responsive adjustments */
  @media (max-width: 768px) {
    .menus-grid-order {
      grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
      gap: 12px;
      padding: 15px;
    }
    
    .menu-visual-order {
      height: 140px;
    }
    
    .menu-icon-order {
      width: 60px;
      height: 60px;
    }
    
    .menu-name-order {
      font-size: 14px;
    }
    
    .menu-price-order {
      font-size: 18px;
    }
  }

  @media (max-width: 480px) {
    .menus-grid-order {
      grid-template-columns: 1fr;
      gap: 10px;
      padding: 10px;
    }
    
    .menu-visual-order {
      height: 120px;
    }
    
    .menu-content-order {
      padding: 15px;
    }
    
    .menu-icon-order {
      width: 50px;
      height: 50px;
      margin-bottom: 8px;
    }
    
    .menu-name-order {
      font-size: 13px;
      margin-bottom: 6px;
    }
    
    .menu-price-order {
      font-size: 16px;
    }
  }
</style>
@endsection

@section('content')
<div class="w-full px-6 py-6 mx-auto">
  <!-- Header Section -->
  <div class="mb-8">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
      <div>
        <h1 class="text-3xl font-bold text-slate-800 dark:text-white mb-2">Buat Pesanan Baru</h1>
        <p class="text-white dark:text-white text-lg">Pilih menu, meja, dan pelanggan untuk pesanan</p>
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

  @if(request('success'))
    <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-400 rounded-lg shadow-sm">
      <div class="flex items-center">
        <i class="fas fa-check-circle text-green-500 mr-3 text-lg"></i>
        <div class="flex-1">
          <p class="text-green-800 font-medium">Pesanan berhasil dibuat!</p>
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

  <form method="POST" action="{{ route('order.store') }}" id="orderForm">
    @csrf
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
      <!-- Table Selection -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-700 overflow-hidden card-hover">
        <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-700">
          <h3 class="text-lg font-semibold text-slate-800 dark:text-white flex items-center">
            <i class="fas fa-chair mr-2 text-blue-500"></i>
            Pilih Meja
          </h3>
          <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">Klik meja yang tersedia untuk memilih</p>
        </div>
        
        <div id="orderLayoutGrid" class="layout-grid-order"></div>
      </div>

    </div>

      <!-- Menu Selection -->
      <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-700 overflow-hidden card-hover mt-4">
        <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-700">
          <h3 class="text-lg font-semibold text-slate-800 dark:text-white flex items-center">
            <i class="fas fa-utensils mr-2 text-blue-500"></i>
            Pilih Menu
          </h3>
          <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">Klik menu yang ingin dipesan</p>
        </div>
        
        <div class="menus-grid-order">
          @forelse($menus as $index => $menu)
            <div class="menu-visual-order" onclick="selectMenu(this, {{ $menu->id }}, '({{ $menu->name_menu ?? $menu->name_menu }})', {{ (int) $menu->harga }})">
              <div class="menu-content-order">
                <div class="menu-icon-order menu-icon-gradient-{{ ($index % 6) + 1 }}">
                  <i class="fas fa-utensils text-white text-xl"></i>
                </div>
                
                <div class="menu-info-order">
                  <div class="menu-name-order" title="{{ $menu->name_menu }}">{{ $menu->name_menu }}</div>
                  <div class="menu-price-order">{{ number_format($menu->harga, 0, ',', '.') }}</div>
                </div>
              </div>
              
              <div class="menu-selection-indicator">
                <i class="fas fa-plus"></i>
              </div>
            </div>
          @empty
            <div class="col-span-full text-center py-8">
              <div class="w-16 h-16 bg-slate-100 dark:bg-slate-700 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-utensils text-2xl text-slate-400 dark:text-slate-500"></i>
              </div>
              <h3 class="text-lg font-semibold text-slate-600 dark:text-slate-400 mb-2">Belum Ada Menu</h3>
              <p class="text-slate-500 dark:text-slate-500">Tidak ada menu yang tersedia</p>
            </div>
          @endforelse
        </div>
      </div>

      

    <!-- Order Summary -->
    <div class="mt-8 bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-700 overflow-hidden card-hover mt-4">
      <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-700">
        <h3 class="text-lg font-semibold text-slate-800 dark:text-white flex items-center">
          <i class="fas fa-book mr-2 text-blue-500"></i>
          Ringkasan Pesanan
        </h3>
      </div>
      
      <div class="p-6">
        <div id="orderSummary" class="order-summary">
          <div class="text-center py-8">
            <div class="w-16 h-16 bg-slate-100 dark:bg-slate-700 rounded-full flex items-center justify-center mx-auto mb-4">
              <i class="fas fa-book text-2xl text-slate-400 dark:text-slate-500"></i>
            </div>
            <h3 class="text-lg font-semibold text-slate-600 dark:text-slate-400 mb-2">Belum Ada Item</h3>
            <p class="text-slate-500 dark:text-slate-500">Pilih menu dan meja untuk melanjutkan</p>
          </div>
        </div>
        
        <!-- Hidden Inputs -->
        <input type="hidden" id="selectedTableId" name="id_meja" value="">
        <input type="hidden" id="selectedPelangganId" name="id_pelanggan" value="">
        
        <!-- Submit Button -->
        <div class="flex justify-end mt-6">
          <button type="button" id="submitOrder" class="btn-primary px-8 py-3 rounded-xl font-semibold text-sm shadow-lg disabled:opacity-50 disabled:cursor-not-allowed" disabled onclick="showCustomerAlert()">
            <i class="fas fa-check mr-2"></i>
            Buat Pesanan
          </button>
        </div>
      </div>
    </div>
  </form>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
/* SweetAlert Custom Styles */
.swal2-popup-custom {
  border-radius: 20px !important;
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25) !important;
}

.swal2-confirm-custom {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
  border: none !important;
  border-radius: 12px !important;
  padding: 12px 24px !important;
  font-weight: 600 !important;
  font-size: 14px !important;
  color: white !important;
  box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4) !important;
  transition: all 0.3s ease !important;
}

.swal2-confirm-custom:hover {
  background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%) !important;
  transform: translateY(-2px) !important;
  box-shadow: 0 6px 16px rgba(102, 126, 234, 0.5) !important;
}

.swal2-cancel-custom {
  background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%) !important;
  border: none !important;
  border-radius: 12px !important;
  padding: 12px 24px !important;
  font-weight: 600 !important;
  font-size: 14px !important;
  color: white !important;
  box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4) !important;
  transition: all 0.3s ease !important;
}

.swal2-cancel-custom:hover {
  background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%) !important;
  transform: translateY(-2px) !important;
  box-shadow: 0 6px 16px rgba(239, 68, 68, 0.5) !important;
}

.swal2-title-custom {
  margin-bottom: 0 !important;
  padding-bottom: 0 !important;
}

/* SweetAlert Input Focus Styles */
.swal2-popup input:focus,
.swal2-popup select:focus,
.swal2-popup textarea:focus {
  outline: none !important;
  border-color: #667eea !important;
  box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1) !important;
}

/* SweetAlert Form Styling */
.swal2-popup form {
  margin-top: 0 !important;
}

.swal2-popup label {
  font-weight: 500 !important;
  color: #374151 !important;
  margin-bottom: 8px !important;
  display: block !important;
}

.swal2-popup input,
.swal2-popup select,
.swal2-popup textarea {
  border-radius: 12px !important;
  border: 2px solid #e5e7eb !important;
  padding: 12px 16px !important;
  font-size: 14px !important;
  transition: all 0.3s ease !important;
  background: #ffffff !important;
}

.swal2-popup input:hover,
.swal2-popup select:hover,
.swal2-popup textarea:hover {
  border-color: #d1d5db !important;
}

/* SweetAlert Container */
.swal2-container {
  z-index: 9999 !important;
}

/* Hide any unwanted checkboxes */
.swal2-popup input[type="checkbox"] {
  display: none !important;
}

/* Ensure no checkbox styling */
.swal2-popup .swal2-checkbox {
  display: none !important;
}

/* Hide any default form elements that might appear */
/* Keep validation messages visible */
.swal2-popup .swal2-validation-message { display: block !important; }
</style>
<script>
let selectedMenus = []; // Array to store multiple selected menus
let selectedTable = null;
const ORDER_GRID_COLS = 12;
const ORDER_GRID_ROWS = 8;
const occupiedOrderMap = new Map();
@foreach($mejas as $meja)
  @if(!is_null($meja->grid_x) && !is_null($meja->grid_y))
    occupiedOrderMap.set("{{ $meja->grid_x }}_{{ $meja->grid_y }}", {
      id: {{ $meja->id }},
      number: `{{ $meja->nomer_meja }}`,
      status: `{{ $meja->status }}`,
      kursi: {{ (int) $meja->kursi }}
    });
  @endif
@endforeach

function buildOrderGrid() {
  const grid = document.getElementById('orderLayoutGrid');
  if (!grid) return;
  grid.innerHTML = '';
  for (let y = 0; y < ORDER_GRID_ROWS; y++) {
    for (let x = 0; x < ORDER_GRID_COLS; x++) {
      const key = `${x}_${y}`;
      const cell = document.createElement('div');
      cell.className = 'layout-cell-order';
      // chessboard background
      cell.style.background = ((x + y) % 2 === 0) ? '#f8fafc' : '#f1f5f9';
      if (occupiedOrderMap.has(key)) {
        const meja = occupiedOrderMap.get(key);
        cell.classList.add('occupied');
        if (meja.status === 'diisi') cell.classList.add('diisi');
        const seatCount = parseInt(meja.kursi || 4);
        const chairs = [];
        const add = (c) => chairs.push(`<div class=\"mini-chair-order-small ${c}\"></div>`);
        if (seatCount === 2) { add('mini-top-o'); add('mini-bottom-o'); }
        else if (seatCount === 4) { add('mini-top-o'); add('mini-right-o'); add('mini-bottom-o'); add('mini-left-o'); }
        else if (seatCount === 6) { add('mini-top-o'); add('mini-top-left-o'); add('mini-top-right-o'); add('mini-bottom-o'); add('mini-bottom-left-o'); add('mini-bottom-right-o'); }
        else { add('mini-top-o'); add('mini-top-left-o'); add('mini-top-right-o'); add('mini-right-o'); add('mini-bottom-o'); add('mini-bottom-left-o'); add('mini-bottom-right-o'); add('mini-left-o'); }
        const cls = meja.status === 'tersedia' ? 'grid-table-tersedia-order' : (meja.status === 'diisi' ? 'grid-table-diisi-order' : 'grid-table-tidak-order');
        cell.innerHTML = `${chairs.join('')}<div class=\"grid-table-marker-order ${cls}\">${meja.number}</div>`;
        // click to select only if available
        if (meja.status === 'tersedia') {
          cell.addEventListener('click', () => {
            selectedTable = { id: meja.id, number: meja.number, seats: meja.kursi };
            // clear selection highlight
            document.querySelectorAll('.layout-cell-order').forEach(c => c.classList.remove('cell-selected-order'));
            cell.classList.add('cell-selected-order');
            updateOrderSummary();
            checkFormValidity();
          });
        } else {
          cell.style.cursor = 'not-allowed';
          cell.title = meja.status === 'diisi' ? 'Meja sedang diisi' : 'Meja tidak tersedia';
        }
      } else {
        cell.classList.add('empty');
      }
      grid.appendChild(cell);
    }
  }
}

function selectMenu(el, menuId, menuName, menuPrice) {
    const existingMenuIndex = selectedMenus.findIndex(m => m.id === menuId);
    if (existingMenuIndex !== -1) {
        selectedMenus.splice(existingMenuIndex, 1);
        el.classList.remove('selected');
        const indicator = el.querySelector('.menu-selection-indicator');
        if (indicator) {
            indicator.innerHTML = '<i class="fas fa-plus"></i>';
            indicator.style.background = 'rgba(107, 114, 128, 0.1)';
            indicator.style.color = '#6b7280';
        }
    } else {
        selectedMenus.push({ id: menuId, name: menuName, price: Number(menuPrice), quantity: 1 });
        el.classList.add('selected');
        const indicator = el.querySelector('.menu-selection-indicator');
        if (indicator) {
            indicator.innerHTML = '<i class="fas fa-check"></i>';
            indicator.style.background = 'linear-gradient(135deg, #4ade80 0%, #22c55e 100%)';
            indicator.style.color = 'white';
        }
    }
    updateOrderSummary();
    checkFormValidity();
}

// Table selection is handled in buildOrderGrid cells now

function showCustomerAlert() {
    if (selectedMenus.length === 0 || !selectedTable) {
        Swal.fire({
            title: 'Pilih Menu dan Meja',
            text: 'Silakan pilih minimal 1 menu dan meja terlebih dahulu',
            icon: 'warning',
            confirmButtonText: 'OK',
            confirmButtonColor: '#667eea'
        });
        return;
    }
    
    Swal.fire({
        title: '<div style="color: #1e293b; font-size: 24px; font-weight: 600;">Informasi Pelanggan</div>',
        html: `
            <div style="display: flex; gap: 30px; margin-top: 20px;">
                <!-- Preview Section -->
                <div style="flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; background: #f8fafc; border-radius: 16px; padding: 30px; border: 2px solid #e2e8f0;">
                    <h3 style="color: #374151; font-size: 16px; font-weight: 600; margin-bottom: 20px;">Preview Pesanan</h3>
                    
                    <!-- Table Preview -->
                    <div style="margin-bottom: 25px;">
                        <div style="font-size: 14px; font-weight: 500; color: #6b7280; margin-bottom: 10px; text-align: center;">Meja Terpilih</div>
                        <div id="tablePreviewOrder" style="position: relative; width: 100px; height: 100px; margin: 0 auto;">
                            <div style="width: 70px; height: 70px; border-radius: 50%; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); display: flex; align-items: center; justify-content: center; font-weight: bold; color: white; font-size: 14px; border: 3px solid white; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); background: linear-gradient(135deg, #4ade80 0%, #22c55e 100%);">
                                ${selectedTable.number}
                            </div>
                        </div>
                        <div style="text-align: center; margin-top: 10px; font-size: 12px; color: #6b7280;">
                            ${selectedTable.seats} Kursi
                        </div>
                    </div>
                    
                    <!-- Menu Preview -->
                    <div style="width: 100%;">
                        <div style="font-size: 14px; font-weight: 500; color: #6b7280; margin-bottom: 15px; text-align: center;">Menu Terpilih</div>
                        <div id="menuPreviewOrder" style="max-height: 200px; overflow-y: auto; space-y: 8px;">
                            <!-- Menu items will be added here -->
                        </div>
                    </div>
                </div>
                
                <!-- Form Section -->
                <div style="flex: 1;">
                    <form id="customerForm" style="display: flex; flex-direction: column; gap: 20px;">
                        <div>
                            <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Nama Pelanggan</label>
                            <input type="text" id="customerNameInput" name="name_pelanggan" 
                                   style="width: 100%; padding: 12px 16px; border: 2px solid #e5e7eb; border-radius: 12px; font-size: 14px; transition: all 0.3s ease; background: #ffffff;" 
                                   onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                                   onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none'"
                                   placeholder="Masukkan nama pelanggan"
                                   required>
                        </div>
                        <div>
                            <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Jenis Kelamin</label>
                            <select id="customerGenderInput" name="gender" 
                                    style="width: 100%; padding: 12px 16px; border: 2px solid #e5e7eb; border-radius: 12px; font-size: 14px; transition: all 0.3s ease; background: #ffffff; cursor: pointer;" 
                                    onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                                    onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none'"
                                    required>
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="1">Laki-laki</option>
                                <option value="0">Perempuan</option>
                            </select>
                        </div>
                        <div>
                            <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Nomor Telepon</label>
                            <input type="text" id="customerPhoneInput" name="phone_number" 
                                   style="width: 100%; padding: 12px 16px; border: 2px solid #e5e7eb; border-radius: 12px; font-size: 14px; transition: all 0.3s ease; background: #ffffff;" 
                                   onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                                   onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none'"
                                   placeholder="08xxxxxxxxxx"
                                   required>
                        </div>
                        <div>
                            <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Alamat</label>
                            <textarea id="customerAddressInput" name="address" 
                                      style="width: 100%; padding: 12px 16px; border: 2px solid #e5e7eb; border-radius: 12px; font-size: 14px; transition: all 0.3s ease; background: #ffffff; resize: vertical; min-height: 80px;" 
                                      onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                                      onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none'"
                                      placeholder="Masukkan alamat lengkap"
                                      required></textarea>
                        </div>
                    </form>
                </div>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Buat Pesanan',
        cancelButtonText: 'Batal',
        width: '900px',
        padding: '30px',
        customClass: {
            popup: 'swal2-popup-custom',
            confirmButton: 'swal2-confirm-custom',
            cancelButton: 'swal2-cancel-custom',
            title: 'swal2-title-custom'
        },
        buttonsStyling: false,
        didOpen: () => {
            // Populate menu preview
            const menuPreview = document.getElementById('menuPreviewOrder');
            if (menuPreview) {
                let menuHtml = '';
                let totalPrice = 0;
                
                selectedMenus.forEach((menu, index) => {
                    const itemTotal = menu.price * menu.quantity;
                    totalPrice += itemTotal;
                    
                    menuHtml += `
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 8px 12px; background: white; border-radius: 8px; margin-bottom: 8px; border: 1px solid #e5e7eb;">
                            <div style="flex: 1;">
                                <div style="font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 2px;">${menu.name}</div>
                                <div style="font-size: 11px; color: #6b7280;">Qty: ${menu.quantity} × Rp ${menu.price.toLocaleString('id-ID')}</div>
                            </div>
                            <div style="font-size: 12px; font-weight: 600; color: #059669;">
                                Rp ${itemTotal.toLocaleString('id-ID')}
                            </div>
                        </div>
                    `;
                });
                
                if (totalPrice > 0) {
                    menuHtml += `
                        <div style="border-top: 2px solid #e5e7eb; padding-top: 8px; margin-top: 8px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; font-weight: 600; color: #1f2937;">
                                <span>Total:</span>
                                <span style="color: #059669;">Rp ${totalPrice.toLocaleString('id-ID')}</span>
                            </div>
                        </div>
                    `;
                }
                
                menuPreview.innerHTML = menuHtml;
            }
        },
        preConfirm: () => {
            const form = document.getElementById('customerForm');
            const formData = new FormData(form);
            
            // Validate form
            const name = document.getElementById('customerNameInput').value.trim();
            const gender = document.getElementById('customerGenderInput').value;
            const phone = document.getElementById('customerPhoneInput').value.trim();
            const address = document.getElementById('customerAddressInput').value.trim();
            
            if (!name || !gender || !phone || !address) {
                Swal.showValidationMessage('Semua field harus diisi');
                return false;
            }
            
            // Validate phone number format
            if (!phone.match(/^08[0-9]{8,12}$/)) {
                Swal.showValidationMessage('Format nomor telepon tidak valid (contoh: 081234567890)');
                return false;
            }
            
            // Create customer via AJAX
            return fetch('/dashboard/pelanggan', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(async response => {
                const contentType = response.headers.get('content-type') || '';
                if (!response.ok) {
                    if (contentType.includes('application/json')) {
                        const err = await response.json();
                        const firstError = err?.errors ? Object.values(err.errors)[0][0] : (err?.message || 'Terjadi kesalahan');
                        throw new Error(firstError);
                    }
                    throw new Error('Gagal membuat pelanggan');
                }
                if (!contentType.includes('application/json')) {
                    throw new Error('Respon tidak valid dari server');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    // Set customer ID to hidden input
                    document.getElementById('selectedPelangganId').value = data.pelanggan.id;
                    // Build a single batched payload for multiple menus
                    const payload = new FormData();
                    payload.append('id_meja', selectedTable.id);
                    payload.append('id_pelanggan', data.pelanggan.id);
                    selectedMenus.forEach((menu, idx) => {
                        payload.append(`orders[${idx}][id_menu]`, menu.id);
                        payload.append(`orders[${idx}][jumlah]`, menu.quantity);
                    });
                    payload.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

                    return fetch('/dashboard/order', {
                        method: 'POST',
                        body: payload,
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });
                } else {
                    throw new Error('Gagal membuat pelanggan');
                }
            })
            .then((resp) => {
                if (!resp.ok) throw new Error('Gagal membuat pesanan');
                // Redirect to order page with success message
                window.location.href = '/dashboard/order?success=1';
            })
            .catch(error => {
                Swal.showValidationMessage(`Error: ${error.message}`);
            });
        }
    });
}

function updateOrderSummary() {
    const summaryDiv = document.getElementById('orderSummary');
    
    if (selectedMenus.length === 0 || !selectedTable) {
        summaryDiv.innerHTML = `
            <div class="text-center py-8">
                <div class="w-16 h-16 bg-slate-100 dark:bg-slate-700 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-book text-2xl text-slate-400 dark:text-slate-500"></i>
                </div>
                <h3 class="text-lg font-semibold text-slate-600 dark:text-slate-400 mb-2">Belum Ada Item</h3>
                <p class="text-slate-500 dark:text-slate-500">Pilih menu dan meja untuk melanjutkan</p>
            </div>
        `;
        return;
    }
    
    let totalPrice = 0;
    let itemsHtml = '';
    
    selectedMenus.forEach((menu, index) => {
        const itemTotal = menu.price * menu.quantity;
        totalPrice += itemTotal;
        
        itemsHtml += `
            <div class="order-item">
                <div>
                    <h4 class="font-semibold text-slate-800 dark:text-white">${menu.name}</h4>
                    <p class="text-sm text-slate-600 dark:text-slate-400">Rp ${menu.price.toLocaleString('id-ID')} × ${menu.quantity}</p>
                </div>
                <div class="flex items-center space-x-2">
                    <button onclick="changeMenuQuantity(${index}, -1)" class="w-8 h-8 bg-slate-200 hover:bg-slate-300 rounded-full flex items-center justify-center text-slate-600">
                        <i class="fas fa-minus text-xs"></i>
                    </button>
                    <input type="number" value="${menu.quantity}" min="1" class="quantity-input" onchange="updateMenuQuantity(${index}, this.value)">
                    <button onclick="changeMenuQuantity(${index}, 1)" class="w-8 h-8 bg-slate-200 hover:bg-slate-300 rounded-full flex items-center justify-center text-slate-600">
                        <i class="fas fa-plus text-xs"></i>
                    </button>
                    <button onclick="removeMenu(${index})" class="w-8 h-8 bg-red-100 hover:bg-red-200 rounded-full flex items-center justify-center text-red-600">
                        <i class="fas fa-trash text-xs"></i>
                    </button>
                </div>
            </div>
        `;
    });
    
    summaryDiv.innerHTML = `
        <div class="space-y-4">
            ${itemsHtml}
            
            <div class="order-item">
                <div>
                    <h4 class="font-semibold text-slate-800 dark:text-white">Meja ${selectedTable.number}</h4>
                    <p class="text-sm text-slate-600 dark:text-slate-400">${selectedTable.seats} Kursi</p>
                </div>
            </div>
            
            <div class="border-t pt-4">
                <div class="flex justify-between items-center">
                    <span class="text-lg font-semibold text-slate-800 dark:text-white">Total:</span>
                    <span class="text-xl font-bold text-green-600">Rp ${totalPrice.toLocaleString('id-ID')}</span>
                </div>
            </div>
        </div>
    `;
}

function changeMenuQuantity(menuIndex, change) {
    const newQuantity = selectedMenus[menuIndex].quantity + change;
    if (newQuantity >= 1) {
        selectedMenus[menuIndex].quantity = newQuantity;
        updateOrderSummary();
    }
}

function updateMenuQuantity(menuIndex, value) {
    const quantity = parseInt(value);
    if (quantity >= 1) {
        selectedMenus[menuIndex].quantity = quantity;
        updateOrderSummary();
    }
}

function removeMenu(menuIndex) {
    selectedMenus.splice(menuIndex, 1);
    
    // Update visual selection
    document.querySelectorAll('.menu-visual-order').forEach(card => {
        const menuId = card.getAttribute('onclick').match(/\d+/)[0];
        const isSelected = selectedMenus.some(menu => menu.id == menuId);
        
        if (isSelected) {
            card.classList.add('selected');
            const indicator = card.querySelector('.menu-selection-indicator');
            if (indicator) {
                indicator.innerHTML = '<i class="fas fa-check"></i>';
                indicator.style.background = 'linear-gradient(135deg, #4ade80 0%, #22c55e 100%)';
                indicator.style.color = 'white';
            }
        } else {
            card.classList.remove('selected');
            const indicator = card.querySelector('.menu-selection-indicator');
            if (indicator) {
                indicator.innerHTML = '<i class="fas fa-plus"></i>';
                indicator.style.background = 'rgba(107, 114, 128, 0.1)';
                indicator.style.color = '#6b7280';
            }
        }
    });
    
    updateOrderSummary();
    checkFormValidity();
}

function checkFormValidity() {
    const submitButton = document.getElementById('submitOrder');
    const isValid = selectedMenus.length > 0 && selectedTable;
    
    submitButton.disabled = !isValid;
    
    if (isValid) {
        // Update hidden inputs - we'll handle multiple menus in form submission
        document.getElementById('selectedTableId').value = selectedTable.id;
    }
}

document.addEventListener('click', function(event) {
    // no-op for order grid
});

document.querySelectorAll('.action-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.stopPropagation();
    });
});
document.addEventListener('DOMContentLoaded', buildOrderGrid);
</script>
@endsection

