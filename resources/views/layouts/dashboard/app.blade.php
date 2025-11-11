<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('template/build/assets/img/apple-icon.png') }}" />
    <link rel="icon" type="image/png" href="{{ asset('template/build/assets/img/favicon.png') }}" />
    <title>@yield('title', 'Dashboard - Restaurant Nabz')</title>
    <!--     Fonts and icons     -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Font Awesome Icons -->
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Nucleo Icons -->
    <link href="{{ asset('template/build/assets/css/nucleo-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('template/build/assets/css/nucleo-svg.css') }}" rel="stylesheet" />
    <!-- Popper -->
    <script src="https://unpkg.com/@popperjs/core@2"></script>
    <!-- Main Styling -->
    <link href="{{ asset('template/build/assets/css/argon-dashboard-tailwind.css') }}" rel="stylesheet" />
    @yield('styles')
  </head>

  <body class="m-0 font-sans text-base antialiased font-normal dark:bg-slate-900 leading-default bg-gray-50 text-slate-500">
    <div class="absolute w-full bg-blue-500 dark:hidden min-h-75"></div>
    <!-- sidenav  -->
    <aside id="sidenav-main" class="fixed inset-y-0 flex-wrap items-center justify-between block w-full p-0 my-4 overflow-y-auto antialiased transition-transform duration-200 -translate-x-full bg-white border-0 shadow-xl dark:shadow-none dark:bg-slate-850 max-w-64 ease-nav-brand z-990 xl:ml-6 rounded-2xl xl:left-0 xl:translate-x-0" aria-expanded="false">
      <div class="h-19">
        <i class="absolute top-0 right-0 p-4 opacity-50 cursor-pointer fas fa-times dark:text-white text-slate-400 xl:hidden" sidenav-close></i>
        <a class="block px-8 py-6 m-0 text-sm whitespace-nowrap dark:text-white text-slate-700" href="{{ route('home.page') }}">
          <img src="{{ asset('template/build/assets/img/logo-ct-dark.png') }}" class="inline h-full max-w-full transition-all duration-200 dark:hidden ease-nav-brand max-h-8" alt="main_logo" />
          <img src="{{ asset('template/build/assets/img/logo-ct.png') }}" class="hidden h-full max-w-full transition-all duration-200 dark:inline ease-nav-brand max-h-8" alt="main_logo" />
          <span class="ml-1 font-semibold transition-all duration-200 ease-nav-brand">Restaurant Nabz</span>
        </a>
      </div>

      <hr class="h-px mt-0 bg-transparent bg-gradient-to-r from-transparent via-black/40 to-transparent dark:bg-gradient-to-r dark:from-transparent dark:via-white dark:to-transparent" />

      <div class="items-center block w-auto max-h-screen overflow-auto h-sidenav grow basis-full">
        <ul class="flex flex-col pl-0 mb-0">
          <li class="mt-0.5 w-full">
            <a class="{{ request()->routeIs('dashboard.page') ? 'bg-blue-500/13 dark:text-white dark:opacity-80 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap rounded-lg px-4 font-semibold text-slate-700 py-3' : 'dark:text-white dark:opacity-80 py-2.7 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap px-4' }} transition-colors" href="{{ route('dashboard.page') }}">
              <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-center stroke-0 text-center xl:p-2.5">
                <i class="{{ request()->routeIs('dashboard.page') ? 'relative top-0 text-lg leading-normal text-blue-500 bi bi-speedometer2' : 'relative top-0 text-sm leading-normal text-slate-500 bi bi-speedometer2' }}"></i>
              </div>
              <span class="ml-1 duration-300 opacity-100 pointer-events-none ease">Dashboard</span>
            </a>
          </li>
          @if(Auth::user()->role == 'admin')
          <li class="mt-0.5 w-full">
            <a class="{{ request()->routeIs('meja.*') ? 'bg-blue-500/13 dark:text-white dark:opacity-80 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap rounded-lg px-4 font-semibold text-slate-700 py-3' : 'dark:text-white dark:opacity-80 py-2.7 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap px-4' }} transition-colors" href="{{ route('meja.index') }}">
              <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-center stroke-0 text-center xl:p-2.5">
                <i class="{{ request()->routeIs('meja.*') ? 'relative top-0 text-lg leading-normal text-blue-500 fas fa-chair' : 'relative top-0 text-sm leading-normal text-slate-500 fas fa-chair' }}"></i>
              </div>
              <span class="ml-1 duration-300 opacity-100 pointer-events-none ease">Meja</span>
            </a>
          </li>
          @endif


          @if (Auth::user()->role == 'admin' || Auth::user()->role == 'waiter')
          <li class="mt-0.5 w-full">
              <a class="{{ request()->routeIs('menu.*') ? 'bg-blue-500/13 dark:text-white dark:opacity-80 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap rounded-lg px-4 font-semibold text-slate-700 py-3' : 'dark:text-white dark:opacity-80 py-2.7 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap px-4' }} transition-colors" href="{{ route('menu.index') }}">
                  <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-center stroke-0 text-center xl:p-2.5">
                      <i class="{{ request()->routeIs('menu.*') ? 'relative top-0 text-lg leading-normal text-blue-500 fas fa-utensils' : 'relative top-0 text-sm leading-normal text-slate-500 fas fa-utensils' }}"></i>
                    </div>
                    <span class="ml-1 duration-300 opacity-100 pointer-events-none ease">Menu</span>
                </a>
            </li>
            @endif

            @if (Auth::user()->role == 'waiter')
            <li class="mt-0.5 w-full">
                <a class="{{ request()->routeIs('order.index') ? 'bg-blue-500/13 dark:text-white dark:opacity-80 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap rounded-lg px-4 font-semibold text-slate-700 py-3' : 'dark:text-white dark:opacity-80 py-2.7 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap px-4' }} transition-colors" href="{{ route('order.index') }}">
                    <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-center stroke-0 text-center xl:p-2.5">
                        <i class="{{ request()->routeIs('order.index') ? 'relative top-0 text-lg leading-normal text-blue-500 fas fa-book' : 'relative top-0 text-sm leading-normal text-slate-500 fas fa-book' }}"></i>
                    </div>
                    <span class="ml-1 duration-300 opacity-100 pointer-events-none ease">Order</span>
                </a>
            </li>

            <li class="mt-0.5 w-full">
                <a class="{{ request()->routeIs('order.list') ? 'bg-blue-500/13 dark:text-white dark:opacity-80 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap rounded-lg px-4 font-semibold text-slate-700 py-3' : 'dark:text-white dark:opacity-80 py-2.7 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap px-4' }} transition-colors" href="{{ route('order.list') }}">
                    <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-center stroke-0 text-center xl:p-2.5">
                        <i class="{{ request()->routeIs('order.list') ? 'relative top-0 text-lg leading-normal text-blue-500 fas fa-list' : 'relative top-0 text-sm leading-normal text-slate-500 fas fa-list' }}"></i>
                    </div>
                    <span class="ml-1 duration-300 opacity-100 pointer-events-none ease">Order List</span>
                </a>
            </li>

            <li class="mt-0.5 w-full">
                <a class="{{ request()->routeIs('pelanggan.*') ? 'bg-blue-500/13 dark:text-white dark:opacity-80 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap rounded-lg px-4 font-semibold text-slate-700 py-3' : 'dark:text-white dark:opacity-80 py-2.7 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap px-4' }} transition-colors" href="{{ route('pelanggan.index') }}">
                    <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-center stroke-0 text-center xl:p-2.5">
                        <i class="{{ request()->routeIs('pelanggan.*') ? 'relative top-0 text-lg leading-normal text-blue-500 fas fa-user' : 'relative top-0 text-sm leading-normal text-slate-500 fas fa-user' }}"></i>
                    </div>
                    <span class="ml-1 duration-300 opacity-100 pointer-events-none ease">Pelanggan</span>
                </a>
            </li>
            @endif

            @if (Auth::user()->role == 'kasir')
            <li class="mt-0.5 w-full">
                <a class="{{ request()->routeIs('transaction.*') ? 'bg-blue-500/13 dark:text-white dark:opacity-80 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap rounded-lg px-4 font-semibold text-slate-700 py-3' : 'dark:text-white dark:opacity-80 py-2.7 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap px-4' }} transition-colors" href="{{ route('transaction.index') }}">
                    <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-center stroke-0 text-center xl:p-2.5">
                        <i class="{{ request()->routeIs('transaction.*') ? 'relative top-0 text-lg leading-normal text-blue-500 fas fa-credit-card' : 'relative top-0 text-sm leading-normal text-slate-500 fas fa-credit-card' }}"></i>
                    </div>
                    <span class="ml-1 duration-300 opacity-100 pointer-events-none ease">Transaksi</span>
                </a>
            </li>
            @endif

            @if (!(Auth::user()->role == 'admin'))
            <li class="mt-0.5 w-full">
              <a class="{{ request()->routeIs('report.*') ? 'bg-blue-500/13 dark:text-white dark:opacity-80 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap rounded-lg px-4 font-semibold text-slate-700 py-3' : 'dark:text-white dark:opacity-80 py-2.7 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap px-4' }} transition-colors" href="{{ route('report.index') }}">
                  <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-center stroke-0 text-center xl:p-2.5">
                      <i class="{{ request()->routeIs('report.*') ? 'relative top-0 text-lg leading-normal text-blue-500 fas fa-chart-bar' : 'relative top-0 text-sm leading-normal text-slate-500 fas fa-chart-bar' }}"></i>
                  </div>
                  <span class="ml-1 duration-300 opacity-100 pointer-events-none ease">Report</span>
              </a>
            </li>
            @endif
    </aside>

    <!-- end sidenav -->

    <main class="relative h-full max-h-screen transition-all duration-200 ease-in-out xl:ml-68 rounded-xl">
      <!-- Navbar -->
      <nav class="relative flex flex-wrap items-center justify-between px-0 py-2 mx-6 transition-all ease-in shadow-none duration-250 rounded-2xl lg:flex-nowrap lg:justify-start" navbar-main navbar-scroll="false">
        <div class="flex items-center justify-between w-full px-4 py-1 mx-auto flex-wrap-inherit">
          <nav aria-label="breadcrumb">
            <!-- breadcrumb -->
            <ol class="flex flex-wrap pt-1 mr-12 bg-transparent rounded-lg sm:mr-16">
              <li class="text-sm leading-normal">
                <a class="text-white opacity-50" href="{{ route('home.page') }}">Pages</a>
              </li>
              <li class="text-sm pl-2 capitalize leading-normal text-white before:float-left before:pr-2 before:text-white before:content-['/']" aria-current="page">
                @yield('breadcrumb', 'Dashboard')
              </li>
            </ol>
            <h6 class="mb-0 font-bold text-white capitalize">@yield('page-title', 'Dashboard')</h6>
          </nav>

          <div class="flex items-center mt-2 grow sm:mt-0 sm:mr-6 md:mr-0 lg:flex lg:basis-auto">
            <ul class="flex flex-row justify-end pl-0 mb-0 list-none w-full">
              <li class="flex items-center">
                <form method="POST" action="{{ route('logout') }}" class="inline-block m-0">
                  @csrf
                  <button type="submit" class="block px-0 py-2 text-sm font-semibold text-white transition-all ease-nav-brand hover:text-gray-300">
                    <i class="fa fa-sign-out sm:mr-1"></i>
                    <span class="hidden sm:inline">Logout</span>
                  </button>
                </form>
              </li>
              <li class="flex items-center pl-4 xl:hidden">
                <a href="javascript:;" class="block p-0 text-sm text-white transition-all ease-nav-brand" sidenav-trigger>
                  <div class="w-4.5 overflow-hidden">
                    <i class="ease mb-0.75 relative block h-0.5 rounded-sm bg-gray-600 transition-all"></i>
                    <i class="ease mb-0.75 relative block h-0.5 rounded-sm bg-gray-600 transition-all"></i>
                    <i class="ease relative block h-0.5 rounded-sm bg-gray-600 transition-all"></i>
                  </div>
                </a>
              </li>
            </ul>
          </div>
        </div>
      </nav>

      <!-- end Navbar -->

      @yield('content')

    </main>

    <!-- plugin for charts  -->
    <script src="{{ asset('template/build/assets/js/plugins/chartjs.min.js') }}" async></script>
    <!-- plugin for scrollbar  -->
    <script src="{{ asset('template/build/assets/js/plugins/perfect-scrollbar.min.js') }}" async></script>
    <!-- main script file  -->
    <script src="{{ asset('template/build/assets/js/argon-dashboard-tailwind.js') }}" defer></script>

    <script>
      document.addEventListener('DOMContentLoaded', function () {
        var trigger = document.querySelector('[sidenav-trigger]');
        var closeBtn = document.querySelector('[sidenav-close]');
        var sidenav = document.getElementById('sidenav-main');
        if (!sidenav || !trigger) return;

        function openSidenav() {
          sidenav.classList.remove('-translate-x-full');
          sidenav.classList.add('translate-x-0');
          sidenav.setAttribute('aria-expanded', 'true');
        }

        function closeSidenav() {
          sidenav.classList.add('-translate-x-full');
          sidenav.classList.remove('translate-x-0');
          sidenav.setAttribute('aria-expanded', 'false');
        }

        trigger.addEventListener('click', function () {
          var expanded = sidenav.getAttribute('aria-expanded') === 'true';
          if (expanded) {
            closeSidenav();
          } else {
            openSidenav();
          }
        });

        if (closeBtn) {
          closeBtn.addEventListener('click', function () {
            closeSidenav();
          });
        }
      });
    </script>

    @yield('scripts')
  </body>
</html>
