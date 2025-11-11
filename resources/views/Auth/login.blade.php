@extends('layouts.app')

@section('title', 'Sign In - Restaurant Nabz')

@section('content')
<main class="mt-0 transition-all duration-200 ease-in-out">
  <section>
    <div class="relative flex items-center min-h-screen p-0 overflow-hidden bg-center bg-cover">
      <div class="container z-1">
        <div class="flex flex-wrap -mx-3">
          <div class="flex flex-col w-full max-w-full px-3 mx-auto lg:mx-0 shrink-0 md:flex-0 md:w-7/12 lg:w-5/12 xl:w-4/12">
            <div class="relative flex flex-col min-w-0 break-words bg-transparent border-0 shadow-none lg:py4 dark:bg-gray-950 rounded-2xl bg-clip-border">
              <div class="p-6 pb-0 mb-0">
                <h4 class="font-bold">Sign In</h4>
                <p class="mb-0">Enter your username and password to sign in</p>
              </div>
              <div class="flex-auto p-6">
                <!-- Display errors if any -->
                @if ($errors->any())
                  <div class="mb-4 p-4 bg-red-100 border border-red-300 rounded-lg text-red-700">
                    <ul class="mb-0">
                      @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                      @endforeach
                    </ul>
                  </div>
                @endif

                <!-- Display success/failed messages -->
                @if (session('success'))
                  <div class="mb-4 p-4 bg-green-100 border border-green-300 rounded-lg text-green-700 flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.style.display='none'" class="ml-2 px-3 py-1 text-green-600 hover:text-green-800 text-xl font-bold cursor-pointer">&times;</button>
                  </div>
                @endif

                @if (session('failed'))
                  <div class="mb-4 p-4 bg-red-100 border border-red-300 rounded-lg text-red-700 flex items-center justify-between">
                    <span>{{ session('failed') }}</span>
                    <button type="button" onclick="this.parentElement.style.display='none'" class="ml-2 px-3 py-1 text-red-600 hover:text-red-800 text-xl font-bold cursor-pointer">&times;</button>
                  </div>
                @endif

                <form role="form" method="POST" action="{{ route('login.store') }}">
                  @csrf
                  <div class="mb-4">
                    <input type="text" name="username" placeholder="Username" value="{{ old('username') }}" class="focus:shadow-primary-outline dark:bg-gray-950 dark:placeholder:text-white/80 dark:text-white/80 text-sm leading-5.6 ease block w-full appearance-none rounded-lg border border-solid border-gray-300 bg-white bg-clip-padding p-3 font-normal text-gray-700 outline-none transition-all placeholder:text-gray-500 focus:border-fuchsia-300 focus:outline-none @error('username') border-red-500 @enderror" required />
                    @error('username')
                      <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                  </div>
                  <div class="mb-4">
                    <input type="password" name="password" placeholder="Password" class="focus:shadow-primary-outline dark:bg-gray-950 dark:placeholder:text-white/80 dark:text-white/80 text-sm leading-5.6 ease block w-full appearance-none rounded-lg border border-solid border-gray-300 bg-white bg-clip-padding p-3 font-normal text-gray-700 outline-none transition-all placeholder:text-gray-500 focus:border-fuchsia-300 focus:outline-none @error('password') border-red-500 @enderror" required />
                    @error('password')
                      <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                  </div>
                  <div class="flex items-center pl-12 mb-0.5 text-left min-h-6">
                    <input id="showPassword" class="mt-0.5 rounded-10 duration-250 ease-in-out after:rounded-circle after:shadow-2xl after:duration-250 checked:after:translate-x-5.3 h-5 relative float-left -ml-12 w-10 cursor-pointer appearance-none border border-solid border-gray-200 bg-zinc-700/10 bg-none bg-contain bg-left bg-no-repeat align-top transition-all after:absolute after:top-px after:h-4 after:w-4 after:translate-x-px after:bg-white after:content-[''] checked:border-blue-500/95 checked:bg-blue-500/95 checked:bg-none checked:bg-right" type="checkbox" onchange="togglePassword()" />
                    <label class="ml-2 font-normal cursor-pointer select-none text-sm text-slate-700" for="showPassword">Show password</label>
                  </div>
                  <div class="text-center">
                    <button type="submit" class="inline-block w-full px-16 py-3.5 mt-6 mb-0 font-bold leading-normal text-center text-white align-middle transition-all bg-blue-500 border-0 rounded-lg cursor-pointer hover:-translate-y-px active:opacity-85 hover:shadow-xs text-sm ease-in tracking-tight-rem shadow-md bg-150 bg-x-25">Sign in</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
          <div class="absolute top-0 right-0 flex-col justify-center hidden w-6/12 h-full max-w-full px-3 pr-0 my-auto text-center flex-0 lg:flex">
            <div class="relative flex flex-col justify-center h-full px-24 m-4 overflow-hidden rounded-xl">
              <img 
                src="{{ asset('template/build/assets/img/resturant.png') }}" 
                alt="Restaurant" 
                class="absolute top-0 left-0 w-full h-full object-cover z-10"
              >
              <span class="absolute top-0 left-0 w-full h-full bg-gradient-to-tl from-blue-500 to-violet-500 opacity-60 z-20"></span>
              <h4 class="z-30 mt-12 font-bold text-white relative">"Welcome to Restaurant Nabz"</h4>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<script>
function togglePassword() {
  const passwordField = document.querySelector('input[name="password"]');
  const showPasswordCheckbox = document.getElementById('showPassword');
  
  if (showPasswordCheckbox.checked) {
    passwordField.type = 'text';
  } else {
    passwordField.type = 'password';
  }
}
</script>
@endsection