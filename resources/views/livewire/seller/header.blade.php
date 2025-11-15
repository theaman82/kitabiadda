 <header class="flex items-center justify-between bg-[#1B3C53] text-white px-4 md:px-6 py-3 shadow-lg">
    <!-- Left: Sidebar Toggle + Title -->
    <div class="flex items-center gap-3">
        <button id="toggleSidebar" class="lg:hidden text-white hover:text-gray-200 focus:outline-none focus:ring-2 focus:ring-white/30 rounded-md p-1">
            <i class="fa-solid fa-bars text-xl"></i>
        </button>
        <h2 class="text-lg md:text-xl font-bold tracking-tight">Seller Panel</h2>
    </div>

    <!-- Right: Notifications + User Menu -->
    <div class="flex items-center gap-3 md:gap-5">

        <!-- Notification Dropdown -->
        <div class="relative">
            <button id="dropdownNotificationButton"
                data-dropdown-toggle="dropdownNotification"
                data-dropdown-placement="bottom-end"
                class="relative p-2 text-white hover:bg-white/10 rounded-full transition focus:outline-none focus:ring-2 focus:ring-white/30"
                type="button"
                aria-label="View notifications">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 5.365V3m0 2.365a5.338 5.338 0 0 1 5.133 5.368v1.8c0 2.386 1.867 2.982 1.867 4.175 0 .593 0 1.292-.538 1.292H5.538C5 18 5 17.301 5 16.708c0-1.193 1.867-1.789 1.867-4.175v-1.8A5.338 5.338 0 0 1 12 5.365ZM8.733 18c.094.852.306 1.54.944 2.112a3.48 3.48 0 0 0 4.646 0c.638-.572 1.236-1.26 1.33-2.112h-6.92Z" />
                </svg>
                <!-- Notification Badge -->
                <span class="absolute top-0 right-0 block w-3 h-3 bg-red-500 border-2 border-[#1B3C53] rounded-full ring-2 ring-white"></span>
            </button>

            <!-- Dropdown Menu -->
            <div id="dropdownNotification"
                class="z-50 hidden w-80 max-w-sm bg-white divide-y divide-gray-100 rounded-lg shadow-lg overflow-hidden"
                style="position: absolute; inset: 0px auto auto 0px; margin: 0px; transform: translate3d(0px, 40px, 0px);"
                data-popper-placement="bottom-end">
                
                <!-- Header -->
                <div class="px-4 py-3 text-sm font-semibold text-gray-900 bg-gray-50">
                    Notifications
                </div>

                <!-- Notifications List -->
                <!-- Notifications List -->
<div id="notification-list" class="max-h-96 overflow-y-auto divide-y divide-gray-100">

    @forelse($notifications as $notify)
        <div class="flex p-4 hover:bg-gray-50 transition">
            <div class="relative shrink-0">
                <div class="w-11 h-11 flex items-center justify-center rounded-full bg-blue-100 text-blue-600">
                    <i class="fa-solid fa-box text-lg"></i>
                </div>
            </div>
            <div class="ms-3 flex-1">
                <p class="text-sm text-gray-900">
                    {{ $notify->message }}
                </p>
                <p class="text-xs text-blue-600 mt-1">
                    {{ $notify->created_at->diffForHumans() }}
                </p>
            </div>
        </div>
    @empty
        <div class="p-4 text-gray-500 text-sm text-center">
            No new notifications
        </div>
    @endforelse

</div>


                <!-- Footer -->
                <a href="#" class="block px-4 py-3 text-center text-sm font-medium text-blue-600 bg-gray-50 hover:bg-gray-100 transition">
                    <i class="fa-solid fa-eye me-1"></i> View all notifications
                </a>
            </div>
        </div>

        <!-- User Section (Authenticated) -->
        @auth
            <div class="flex items-center gap-3 border-s border-white/20 ps-3">
                <span class="hidden md:inline text-sm font-medium">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit"
                        class="flex items-center gap-1.5 text-sm text-red-400 hover:text-red-300 transition hover:underline focus:outline-none">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span class="hidden md:inline">Logout</span>
                    </button>
                </form>
            </div>
        @endauth
    </div>
</header> 