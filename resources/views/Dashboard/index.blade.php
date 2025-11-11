@extends('layouts.dashboard.app')

@section('title', 'Dashboard - Restaurant Nabz')
@section('breadcrumb', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
      <!-- Welcome Section -->
      <div class="w-full px-6 py-6 mx-auto">
        <div class="mb-8">
          <div class="bg-gradient-to-r from-blue-500 to-purple-600 rounded-2xl p-6 text-white">
            <div class="flex items-center justify-between">
              <div>
                <h1 class="text-2xl font-bold mb-2">
                  Selamat Datang, {{ $user->name_user ?? 'User' }}!
                </h1>
                <p class="text-blue-100">
                  {{ ucfirst($user->role ?? 'user') }} • {{ now()->format('d F Y') }}
                </p>
              </div>
              <div class="text-right">
                <div class="text-4xl font-bold">{{ now()->format('H:i') }}</div>
                <div class="text-blue-100">{{ now()->format('l') }}</div>
              </div>
            </div>
          </div>
        </div>
        <!-- row 1 -->
        <div class="flex flex-wrap -mx-3">
          <!-- card1 -->
          <div class="w-full max-w-full px-3 mb-6 sm:w-1/2 sm:flex-none xl:mb-0 xl:w-1/4">
            <div class="relative flex flex-col min-w-0 break-words bg-white shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-2xl bg-clip-border">
              <div class="flex-auto p-4">
                <div class="flex flex-row -mx-3">
                  <div class="flex-none w-2/3 max-w-full px-3">
                    <div>
                      <p class="mb-0 font-sans text-sm font-semibold leading-normal uppercase dark:text-white dark:opacity-60">Pendapatan Hari Ini</p>
                      <h5 class="mb-2 font-bold dark:text-white">Rp {{ number_format($todayRevenue ?? 0, 0, ',', '.') }}</h5>
                      <p class="mb-0 dark:text-white dark:opacity-60">
                        <span class="text-sm font-bold leading-normal text-emerald-500">{{ $todayTransactionCount ?? 0 }}</span>
                        transaksi hari ini
                      </p>
                    </div>
                  </div>
                  <div class="px-3 text-right basis-1/3">
                    <div class="inline-block w-12 h-12 text-center rounded-circle bg-gradient-to-tl from-blue-500 to-violet-500">
                      <i class="fas fa-money-bill-wave text-lg relative top-3.5 text-white"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- card2 -->
          <div class="w-full max-w-full px-3 mb-6 sm:w-1/2 sm:flex-none xl:mb-0 xl:w-1/4">
            <div class="relative flex flex-col min-w-0 break-words bg-white shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-2xl bg-clip-border">
              <div class="flex-auto p-4">
                <div class="flex flex-row -mx-3">
                  <div class="flex-none w-2/3 max-w-full px-3">
                    <div>
                      <p class="mb-0 font-sans text-sm font-semibold leading-normal uppercase dark:text-white dark:opacity-60">Pelanggan Hari Ini</p>
                      <h5 class="mb-2 font-bold dark:text-white">{{ $todayCustomers ?? 0 }}</h5>
                      <p class="mb-0 dark:text-white dark:opacity-60">
                        <span class="text-sm font-bold leading-normal text-emerald-500">{{ $todayOrders ?? 0 }}</span>
                        pesanan hari ini
                      </p>
                    </div>
                  </div>
                  <div class="px-3 text-right basis-1/3">
                    <div class="inline-block w-12 h-12 text-center rounded-circle bg-gradient-to-tl from-red-600 to-orange-600">
                      <i class="fas fa-users text-lg relative top-3.5 text-white"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- card3 -->
          <div class="w-full max-w-full px-3 mb-6 sm:w-1/2 sm:flex-none xl:mb-0 xl:w-1/4">
            <div class="relative flex flex-col min-w-0 break-words bg-white shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-2xl bg-clip-border">
              <div class="flex-auto p-4">
                <div class="flex flex-row -mx-3">
                  <div class="flex-none w-2/3 max-w-full px-3">
                    <div>
                      <p class="mb-0 font-sans text-sm font-semibold leading-normal uppercase dark:text-white dark:opacity-60">Status Meja</p>
                      <h5 class="mb-2 font-bold dark:text-white">{{ $activeTables ?? 0 }}/{{ ($activeTables ?? 0) + ($availableTables ?? 0) }}</h5>
                      <p class="mb-0 dark:text-white dark:opacity-60">
                        <span class="text-sm font-bold leading-normal text-emerald-500">{{ $availableTables ?? 0 }}</span>
                        meja tersedia
                      </p>
                    </div>
                  </div>
                  <div class="px-3 text-right basis-1/3">
                    <div class="inline-block w-12 h-12 text-center rounded-circle bg-gradient-to-tl from-emerald-500 to-teal-400">
                      <i class="fas fa-table text-lg relative top-3.5 text-white"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- card4 -->
          <div class="w-full max-w-full px-3 sm:w-1/2 sm:flex-none xl:w-1/4">
            <div class="relative flex flex-col min-w-0 break-words bg-white shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-2xl bg-clip-border">
              <div class="flex-auto p-4">
                <div class="flex flex-row -mx-3">
                  <div class="flex-none w-2/3 max-w-full px-3">
                    <div>
                      <p class="mb-0 font-sans text-sm font-semibold leading-normal uppercase dark:text-white dark:opacity-60">Total Dibayar</p>
                      <h5 class="mb-2 font-bold dark:text-white">Rp {{ number_format($todayPaid ?? 0, 0, ',', '.') }}</h5>
                      <p class="mb-0 dark:text-white dark:opacity-60">
                        <span class="text-sm font-bold leading-normal text-emerald-500">Rp {{ number_format(($todayPaid ?? 0) - ($todayRevenue ?? 0), 0, ',', '.') }}</span>
                        kembalian hari ini
                      </p>
                    </div>
                  </div>
                  <div class="px-3 text-right basis-1/3">
                    <div class="inline-block w-12 h-12 text-center rounded-circle bg-gradient-to-tl from-orange-500 to-yellow-500">
                      <i class="fas fa-coins text-lg relative top-3.5 text-white"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- cards row 2 -->
        <div class="flex flex-wrap mt-6 -mx-3">
          <div class="w-full max-w-full px-3 mt-0 lg:w-7/12 lg:flex-none">
            <div class="border-black/12.5 dark:bg-slate-850 dark:shadow-dark-xl shadow-xl relative z-20 flex min-w-0 flex-col break-words rounded-2xl border-0 border-solid bg-white bg-clip-border">
              <div class="border-black/12.5 mb-0 rounded-t-2xl border-b-0 border-solid p-6 pt-4 pb-0">
          <h6 class="capitalize dark:text-white">Statistik Restoran</h6>
                <p class="mb-0 text-sm leading-normal dark:text-white dark:opacity-60">
                  <i class="fa fa-calendar text-emerald-500"></i>
            <span class="font-semibold">{{ now()->format('d F Y') }}</span> - Data hari ini
                </p>
              </div>
              <div class="flex-auto p-4">
                <div>
                  <canvas id="chart-line" height="300"></canvas>
                </div>
              </div>
            </div>
          </div>

          <div class="w-full max-w-full px-3 lg:w-5/12 lg:flex-none">
            <div class="border-black/12.5 shadow-xl dark:bg-slate-850 dark:shadow-dark-xl relative flex min-w-0 flex-col break-words rounded-2xl border-0 border-solid bg-white bg-clip-border">
              <div class="p-4 pb-0 rounded-t-4">
          <h6 class="mb-0 dark:text-white">Ringkasan Hari Ini</h6>
              </div>
              <div class="flex-auto p-4">
                <ul class="flex flex-col pl-0 mb-0 rounded-lg">
                  <li class="relative flex justify-between py-2 pr-4 mb-2 border-0 rounded-t-lg rounded-xl text-inherit">
                    <div class="flex items-center">
                      <div class="inline-block w-8 h-8 mr-4 text-center text-black bg-center shadow-sm fill-current stroke-none bg-gradient-to-tl from-blue-500 to-violet-500 rounded-xl">
                        <i class="text-white fas fa-shopping-cart relative top-0.75 text-xxs"></i>
                      </div>
                      <div class="flex flex-col">
                  <h6 class="mb-1 text-sm leading-normal text-slate-700 dark:text-white">Pesanan Hari Ini</h6>
                  <span class="text-xs leading-tight dark:text-white/80">{{ $todayOrders ?? 0 }} pesanan dibuat, <span class="font-semibold">{{ $todayTransactionCount ?? 0 }} transaksi</span></span>
                      </div>
                    </div>
                  </li>
                  <li class="relative flex justify-between py-2 pr-4 mb-2 border-0 rounded-xl text-inherit">
                    <div class="flex items-center">
                      <div class="inline-block w-8 h-8 mr-4 text-center text-black bg-center shadow-sm fill-current stroke-none bg-gradient-to-tl from-emerald-500 to-teal-400 rounded-xl">
                        <i class="text-white fas fa-table relative top-0.75 text-xxs"></i>
                      </div>
                      <div class="flex flex-col">
                  <h6 class="mb-1 text-sm leading-normal text-slate-700 dark:text-white">Status Meja</h6>
                  <span class="text-xs leading-tight dark:text-white/80">{{ $activeTables ?? 0 }} terisi, <span class="font-semibold">{{ $availableTables ?? 0 }} tersedia</span></span>
                      </div>
                    </div>
                  </li>
                  <li class="relative flex justify-between py-2 pr-4 mb-2 border-0 rounded-b-lg rounded-xl text-inherit">
                    <div class="flex items-center">
                      <div class="inline-block w-8 h-8 mr-4 text-center text-black bg-center shadow-sm fill-current stroke-none bg-gradient-to-tl from-orange-500 to-yellow-500 rounded-xl">
                        <i class="text-white fas fa-money-bill-wave relative top-0.75 text-xxs"></i>
                      </div>
                      <div class="flex flex-col">
                  <h6 class="mb-1 text-sm leading-normal text-slate-700 dark:text-white">Pendapatan</h6>
                  <span class="text-xs leading-tight dark:text-white/80"><span class="font-semibold">Rp {{ number_format($todayRevenue ?? 0, 0, ',', '.') }}</span> hari ini</span>
                      </div>
                    </div>
                  </li>
                </ul>
            </div>
          </div>
        </div>

        <footer class="pt-4">
          <div class="w-full px-6 mx-auto">
            <div class="flex flex-wrap items-center -mx-3 lg:justify-between">
              <div class="w-full max-w-full px-3 mt-0 mb-6 shrink-0 lg:mb-0 lg:w-1/2 lg:flex-none">
                <div class="text-sm leading-normal text-center text-slate-500 lg:text-left">
                  ©
                  <script>
                    document.write(new Date().getFullYear() + ",");
                  </script>
                  made with <i class="fa fa-heart"></i> by
                  <a href="https://www.creative-tim.com" class="font-semibold text-slate-700 dark:text-white" target="_blank">Creative Tim</a>
            for Restaurant Nabz.
          </div>
              </div>
            </div>
          </div>
        </footer>
      </div>
      <!-- end cards -->
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Chart data from database
    const chartData = {
        labels: {!! json_encode($chartLabels ?? []) !!},
        datasets: [{
            label: 'Pendapatan Harian',
            data: {!! json_encode($chartData ?? []) !!},
            borderColor: 'rgb(75, 192, 192)',
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            tension: 0.1,
            yAxisID: 'y'
        }, {
            label: 'Jumlah Transaksi',
            data: {!! json_encode($chartTransactionCount ?? []) !!},
            borderColor: 'rgb(255, 99, 132)',
            backgroundColor: 'rgba(255, 99, 132, 0.2)',
            tension: 0.1,
            yAxisID: 'y1'
        }]
    };

    // Chart configuration
    const config = {
        type: 'line',
        data: chartData,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                },
                title: {
                    display: true,
                    text: 'Statistik Pendapatan Restoran'
                }
            },
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    beginAtZero: true,
                    grid: {
                        drawOnChartArea: false,
                    },
                    ticks: {
                        callback: function(value) {
                            return value + ' transaksi';
                        }
                    }
                }
            }
        }
    };

    // Create chart
    const ctx = document.getElementById('chart-line').getContext('2d');
    new Chart(ctx, config);
});
</script>
@endsection
