<div>
  <nav class="bg-gradient-to-r from-sky-400 to-teal-400 text-white shadow-sm backdrop-blur-sm">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="flex h-16 items-center justify-between">

        <!-- Logo dan Menu Utama -->
        <div class="flex items-center">
          <!-- Logo -->
          <div class="shrink-0">
            <img src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=500"
                 alt="Your Company" class="h-8 w-8"/>
          </div>

          <!-- Menu Utama Desktop -->
          <div class="hidden md:block">
              <div class="ml-10 flex items-baseline space-x-4">
              <a href="{{ url('/') }}" class="rounded-md px-3 py-2 text-sm font-medium text-white hover:bg-teal-300/30 transition {{ url()->current() === url('/') ? 'bg-teal-400/50' : '' }}">Home</a>
              <a href="{{ url('/about') }}" class="rounded-md px-3 py-2 text-sm font-medium text-white hover:bg-teal-300/30 transition {{ url()->current() === url('/about') ? 'bg-teal-400/50' : '' }}">About</a>
              <a href="{{ url('/hobi') }}" class="rounded-md px-3 py-2 text-sm font-medium text-white hover:bg-teal-300/30 transition {{ url()->current() === url('/hobi') ? 'bg-teal-400/50' : '' }}">Hobi</a>
              <a href="{{ url('/kontak') }}" class="rounded-md px-3 py-2 text-sm font-medium text-white hover:bg-teal-300/30 transition {{ url()->current() === url('/kontak') ? 'bg-teal-400/50' : '' }}">Kontak</a>
              <a href="{{ url('/skills') }}" class="rounded-md px-3 py-2 text-sm font-medium text-white hover:bg-teal-300/30 transition {{ url()->current() === url('/skills') ? 'bg-teal-400/50' : '' }}">Skills</a>
              <a href="{{ url('/admin/dashboard') }}" class="rounded-md px-3 py-2 text-sm font-medium text-white hover:bg-teal-300/30 transition {{ url()->current() === url('/admin/dashboard') ? 'bg-teal-400/50' : '' }}">
                <i class="bi bi-gear"></i> Admin
              </a>
            </div>
          </div>
        </div>

        <!-- Notifikasi & Profil Desktop -->
        @auth
        <div class="hidden md:block">
          <div class="ml-4 flex items-center md:ml-6">
            
            <!-- Tombol Notifikasi -->
              <button type="button" class="relative rounded-full p-1 text-gray-100 hover:text-white focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:ring-offset-2">
              <span class="sr-only">View notifications</span>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="h-6 w-6" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0"/>
              </svg>
            </button>

            <!-- Dropdown Profil -->
            <el-dropdown class="relative ml-3">
              <button class="relative flex max-w-xs items-center rounded-full focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                <span class="sr-only">Open user menu</span>
                @if(auth()->user()->avatar)
                    <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}" 
                         class="h-8 w-8 rounded-full outline outline-1 outline-white/10 object-cover"/>
                @else
                    <div class="h-8 w-8 rounded-full outline outline-1 outline-white/10 bg-indigo-600 flex items-center justify-center">
                        <span class="text-white text-sm font-medium">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    </div>
                @endif
              </button>

    <el-menu anchor="bottom end" popover
        class="w-48 origin-top-right rounded-md bg-white/95 py-1 border border-teal-100 shadow-sm transition
          data-[closed]:scale-95 data-[closed]:transform data-[closed]:opacity-0 data-[enter]:duration-100
          data-[enter]:ease-out data-[leave]:duration-75 data-[leave]:ease-in">
      <a href="{{ route('profile') }}" class="block px-4 py-2 text-sm text-gray-800 hover:bg-teal-50">Your profile</a>
      <a href="{{ route('settings') }}" class="block px-4 py-2 text-sm text-gray-800 hover:bg-teal-50">Settings</a>

                <form method="POST" action="{{ route('logout') }}">
                @csrf
                 <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-300 hover:bg-white/5">
                Sign out
               </button>
              </form>
              </el-menu>
            </el-dropdown>

          </div>
        </div>
        @else
        <div class="hidden md:block">
          <div class="ml-4 flex items-center md:ml-6">
            <a href="{{ route('login') }}" class="px-3 py-2 rounded-md text-sm font-medium text-white bg-teal-400 hover:bg-teal-500 transition">Login</a>
          </div>
        </div>
        @endauth

        <!-- Tombol Mobile -->
        <div class="-mr-2 flex md:hidden">
          <button type="button" data-command="toggle" data-command-for="mobile-menu"
                  class="inline-flex items-center justify-center rounded-md p-2 text-gray-400 hover:bg-white/5 hover:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
            <span class="sr-only">Open main menu</span>
            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24" stroke-width="1.5">
              <path stroke-linecap="round" stroke-linejoin="round"
                    d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
            </svg>
          </button>
        </div>

      </div>
    </div>

    <!-- Menu Mobile -->
  <el-disclosure id="mobile-menu" hidden class="block md:hidden bg-gradient-to-b from-sky-400 to-teal-400">
      @auth
      <!-- Menu Links -->
      <div class="space-y-1 px-2 pt-2 pb-3 sm:px-3">
        <a href="{{ url('/') }}" class="block rounded-md px-3 py-2 text-base font-medium text-white hover:bg-teal-300/30 transition {{ url()->current() === url('/') ? 'bg-teal-400/50' : '' }}">Home</a>
        <a href="{{ url('/about') }}" class="block rounded-md px-3 py-2 text-base font-medium text-white hover:bg-teal-300/30 transition {{ url()->current() === url('/about') ? 'bg-teal-400/50' : '' }}">About</a>
        <a href="{{ url('/hobi') }}" class="block rounded-md px-3 py-2 text-base font-medium text-white hover:bg-teal-300/30 transition {{ url()->current() === url('/hobi') ? 'bg-teal-400/50' : '' }}">Hobi</a>
        <a href="{{ url('/kontak') }}" class="block rounded-md px-3 py-2 text-base font-medium text-white hover:bg-teal-300/30 transition {{ url()->current() === url('/kontak') ? 'bg-teal-400/50' : '' }}">Kontak</a>
        <a href="{{ url('/skills') }}" class="block rounded-md px-3 py-2 text-base font-medium text-white hover:bg-teal-300/30 transition {{ url()->current() === url('/skills') ? 'bg-teal-400/50' : '' }}">Skills</a>
      </div>

      <!-- Profil Mobile -->
      <div class="border-t border-white/10 pt-4 pb-3">
        <div class="flex items-center px-5">
          <div class="shrink-0">
            @if(auth()->user()->avatar)
                <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}" 
                     class="h-10 w-10 rounded-full outline outline-1 outline-white/10 object-cover"/>
            @else
                <div class="h-10 w-10 rounded-full outline outline-1 outline-white/10 bg-indigo-600 flex items-center justify-center">
                    <span class="text-white text-sm font-medium">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                </div>
            @endif
          </div>
          <div class="ml-3">
            <div class="text-base font-medium text-white">{{ auth()->user()->name }}</div>
            <div class="text-sm font-medium text-gray-400">{{ auth()->user()->email }}</div>
          </div>
        </div>

        <div class="mt-3 space-y-1 px-2">
          <a href="{{ route('profile') }}" class="block rounded-md px-3 py-2 text-base font-medium text-gray-400 hover:bg-white/5">Your profile</a>
          <a href="{{ route('settings') }}" class="block rounded-md px-3 py-2 text-base font-medium text-gray-400 hover:bg-white/5">Settings</a>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full text-left px-3 py-2 text-base font-medium text-gray-400 hover:bg-white/5">Sign out</button>
          </form>
        </div>
      </div>
      @else
      <div class="space-y-1 px-2 pt-2 pb-3 sm:px-3">
        <a href="{{ route('login') }}" class="block rounded-md px-3 py-2 text-base font-medium text-white bg-indigo-600">Login</a>
      </div>
      @endauth
    </el-disclosure>

  </nav>

  <!-- Tailwind Elements Script -->
  <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>
</div>
