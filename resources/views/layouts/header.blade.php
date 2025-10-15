<header class="glass-effect shadow-lg px-6 h-20 flex items-center justify-between sticky top-0 z-10">
            <div class="flex items-center gap-4">
                <!-- Mobile menu button -->
                <button id="mobile-menu-btn" class="md:hidden p-2 hover:bg-gray-100 rounded-lg">
                    <i class="fas fa-bars text-gray-700 text-xl"></i>
                </button>

                <div>
                    <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                        Dashboard
                    </h1>
                    @auth
                    <p class="text-xs text-gray-500">
                        Welcome back, {{ Auth::user()->nama }} ({{ ucfirst(Auth::user()->role) }})
                    </p>
                    @endauth
                </div>
            </div>

            <div class="flex items-center gap-4">
                <!-- Search -->
                <div class="hidden md:flex items-center gap-2 bg-gray-100 px-4 py-2 rounded-xl">
                    <i class="fas fa-search text-gray-400"></i>
                    <input type="text" placeholder="Cari..." class="bg-transparent border-none outline-none text-sm text-gray-700 w-48">
                </div>


                <!-- User Info -->
                <div class="flex items-center gap-4">
                    @auth
                    <div class="flex items-center gap-3 bg-gray-100 px-3 py-2 rounded-xl">
                        <img src="{{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : 'https://ui-avatars.com/api/?name='.Auth::user()->nama.'&background=667eea&color=fff' }}"
                            alt="Avatar" class="w-8 h-8 rounded-full">
                        <span class="text-sm font-medium text-gray-700">{{ Auth::user()->nama }}</span>
                    </div>
                    @else
                    <a href="{{ route('login') }}" class="text-sm text-blue-600 font-semibold">Login</a>
                    @endauth
                </div>
            </div>
        </header>