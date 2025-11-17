<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | @yield('title' ?? 'panel')</title>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">
    {{-- resources/views/components/layouts/admin.blade.php (or any parent layout) --}}
@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css">
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js" defer></script>
@endpush
    <style>
        .sidebar-transition {
            transition: all 0.3s ease-in-out;
        }

        @media (max-width: 768px) {
            .sidebar-mobile {
                transform: translateX(-100%);
            }

            .sidebar-mobile.open {
                transform: translateX(0);
            }

            .overlay {
                display: none;
            }

            .overlay.active {
                display: block;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.5);
                z-index: 40;
            }

            /* Hide mobile menu button when sidebar is open */
            .mobile-menu-button {
                z-index: 50;
            }

            .sidebar-mobile.open~.mobile-menu-button {
                display: none;
            }
        }

        .active-nav {
            background: #DFD3C3;
            color: #4A4458;
            font-weight: 600;
        }
    </style>
</head>

<body class="bg-gray-50">
    <div class="flex h-screen">
        <!-- Mobile Menu Button -->
        <div class="mobile-menu-button lg:hidden fixed top-4 left-4 z-50">
            <button id="mobileMenuButton" class="p-2 bg-[#7D6E83] text-white rounded-lg shadow-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16">
                    </path>
                </svg>
            </button>
        </div>

        <!-- Overlay for mobile -->
        <div id="overlay" class="overlay lg:hidden"></div>
        <div id="sidebar"
            class="sidebar-transition fixed lg:static inset-y-0 left-0 z-40 w-64 bg-secondary shadow-xl sidebar-mobile lg:translate-x-0">
            <!-- Logo Header -->
            <div class="p-4 flex items-center justify-between border-b border-primary bg-accent">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center">
                        <span class="text-light font-bold text-sm">K</span>
                    </div>
                    <h1 class="text-lg font-bold text-light truncate">{{ env('APP_NAME') }}</h1>
                </div>
                <!-- Close button for mobile -->
                <button id="closeSidebar" class="lg:hidden text-light hover:text-gray">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 flex flex-col px-3 py-4 space-y-1 h-[calc(100vh-120px)] overflow-y-auto bg-secondary">
                <!-- Dashboard -->
                <a href="{{ route('dashboard') }}" wire:navigate
                    class="flex items-center space-x-3 px-3 py-3 rounded-lg text-light hover:bg-accent hover:text-primary transition-all group">
                    <div class="w-8 h-8 flex items-center justify-center">
                        <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75" />
                        </svg>
                    </div>
                    <span class="font-medium text-sm">Dashboard</span>
                </a>

                <!-- Category -->
                <a href="{{ route('categories.index') }}" wire:navigate
                    class="flex items-center space-x-3 px-3 py-3 rounded-lg text-light hover:bg-accent hover:text-primary transition-all group">
                    <div class="w-8 h-8 flex items-center justify-center">
                        <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 6h.008v.008H6V6Z" />
                        </svg>
                    </div>
                    <span class="font-medium text-sm">Categories</span>
                </a>

                <!-- Author -->
                <a href="{{ route('authors.index') }}" wire:navigate
                    class="flex items-center space-x-3 px-3 py-3 rounded-lg text-light hover:bg-accent hover:text-primary transition-all group">
                    <div class="w-8 h-8 flex items-center justify-center">
                        <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                    </div>
                    <span class="font-medium text-sm">Authors</span>
                </a>
                 <a href="{{ route('manage-publishers') }}" wire:navigate
                    class="flex items-center space-x-3 px-3 py-3 rounded-lg text-light hover:bg-accent hover:text-primary transition-all group">
                    <div class="w-8 h-8 flex items-center justify-center">
                        <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                    </div>
                    <span class="font-medium text-sm">Manage Publishers</span>
                </a>

                <!-- Manage Coupon -->
                <a href="{{ route('manage-coupons') }}" wire:navigate
                    class="flex items-center space-x-3 px-3 py-3 rounded-lg text-light hover:bg-accent hover:text-primary transition-all group">
                    <div class="w-8 h-8 flex items-center justify-center">
                        <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" />
                        </svg>
                    </div>
                    <span class="font-medium text-sm">Coupons</span>
                </a>

                <!-- Manage Seller Book -->
                <a href="{{ route('manage-seller-books') }}" wire:navigate
                    class="flex items-center space-x-3 px-3 py-3 rounded-lg text-light hover:bg-accent hover:text-primary transition-all group">
                    <div class="w-8 h-8 flex items-center justify-center">
                        <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4.75 4.75h14.5v14.5H4.75V4.75zM8.25 8.25h7.5m-7.5 3h7.5m-7.5 3h4.5" />
                        </svg>
                    </div>
                    <span class="font-medium text-sm">Manage Seller</span>
                </a>

                <!-- Manage All Books -->
                <a href="{{ route('manage-all-books') }}" wire:navigate
                    class="flex items-center space-x-3 px-3 py-3 rounded-lg text-light hover:bg-accent hover:text-primary transition-all group">
                    <div class="w-8 h-8 flex items-center justify-center">
                        <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                        </svg>
                    </div>
                    <span class="font-medium text-sm">All Books</span>
                </a>

                <!-- Manage Users -->
                <a href="{{ route('manage-users') }}" wire:navigate
                    class="flex items-center space-x-3 px-3 py-3 rounded-lg text-light hover:bg-accent hover:text-primary transition-all group">
                    <div class="w-8 h-8 flex items-center justify-center">
                        <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                        </svg>
                    </div>
                    <span class="font-medium text-sm">Users</span>
                </a>

                <!-- Manage Orders -->
                <a href="{{ route('manage-orders') }}" wire:navigate
                    class="flex items-center space-x-3 px-3 py-3 rounded-lg text-light hover:bg-accent hover:text-primary transition-all group">
                    <div class="w-8 h-8 flex items-center justify-center">
                        <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                        </svg>
                    </div>
                    <span class="font-medium text-sm">Orders</span>
                </a>

                <!-- Manage Payment -->
                <a href="{{ route('manage-payment') }}" wire:navigate
                    class="flex items-center space-x-3 px-3 py-3 rounded-lg text-light hover:bg-accent hover:text-primary transition-all group">
                    <div class="w-8 h-8 flex items-center justify-center">
                        <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
                        </svg>
                    </div>
                    <span class="font-medium text-sm">Payments</span>
                </a>

                <!-- Manage Roles -->
                <a href="{{ route('manage-roles') }}" wire:navigate
                    class="flex items-center space-x-3 px-3 py-3 rounded-lg text-light hover:bg-accent hover:text-primary transition-all group">
                    <div class="w-8 h-8 flex items-center justify-center">
                        <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
                        </svg>
                    </div>
                    <span class="font-medium text-sm">Manage Roles</span>
                </a>
            </nav>

            <!-- Footer -->
            <div class="text-center border-t border-gray text-xs text-light bg-primary">
               <!-- Login As Seller -->
                <a href="{{ route('seller.dashboard') }}" wire:navigate
                    class="flex items-center p-4 text-light hover:bg-accent hover:text-primary transition-all group border-t border-gray ">
                    <span class="font-medium text-sm">Login As Seller</span>
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-w-0 lg:ml-0">
            <!-- Top Header -->
            <header class="bg-primary ">
                <div class="flex items-center justify-between px-6 py-3">
                    <!-- Left Side - Logo/Brand -->
                    <div class="flex items-center space-x-4">
                        <h2 class="text-xl font-medium text-white">Admin Dashboard</h2>
                    </div>

                    <div class="flex items-center space-x-6">
                        <!-- User Profile Dropdown -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open"
                                class="flex items-center space-x-3 bg-white/10 hover:bg-white/20 px-4 py-1 rounded-lg transition-all duration-200 border border-white/20">
                                <!-- User Avatar -->
                                <div class="w-8 h-8 bg-accent rounded-full flex items-center justify-center">
                                    <span class="text-white font-semibold text-sm">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </span>
                                </div>

                                <!-- User Name -->
                                <div class="text-left">
                                    <p class="text-white font-medium text-sm">{{ auth()->user()->name }}</p>
                                    <p class="text-primary-100 text-xs">Administrator</p>
                                </div>

                                <!-- Chevron Icon -->
                                <svg class="w-4 h-4 text-white transition-transform duration-200"
                                    :class="{ 'rotate-180': open }" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <!-- Dropdown Menu -->
                            <div x-show="open" @click.away="open = false"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 transform scale-95"
                                x-transition:enter-end="opacity-100 transform scale-100"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100 transform scale-100"
                                x-transition:leave-end="opacity-0 transform scale-95"
                                class="absolute right-0 mt-2 w-64 bg-white rounded-lg shadow-xl border border-gray-200 z-50"
                                style="display: none;">
                                <!-- User Info -->
                                <div class="p-4 border-b border-gray-100">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-accent rounded-full flex items-center justify-center">
                                            <span class="text-white font-semibold">
                                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                            </span>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-gray-800">{{ auth()->user()->name }}</p>
                                            <p class="text-sm text-gray-500">{{ auth()->user()->email }}</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- Logout -->
                                <div class="p-2 border-t border-gray-100">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit"
                                            class="flex items-center space-x-3 w-full px-3 py-2 text-danger hover:bg-danger-50 hover:text-danger-700 rounded-lg transition-colors duration-200">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                            </svg>
                                            <span class="font-medium">Logout</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Dashboard Content -->
            <main class="flex-1 overflow-y-auto p-1 bg-gray-50">
                <div class="max-w-7xl mx-auto">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>

    <!-- Notyf JS -->
    <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>
    <script>
        // Mobile sidebar functionality
        const mobileMenuButton = document.getElementById('mobileMenuButton');
        const closeSidebar = document.getElementById('closeSidebar');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');

        function toggleSidebar() {
            sidebar.classList.toggle('open');
            overlay.classList.toggle('active');

            // Toggle mobile menu button visibility
            const mobileMenuContainer = document.querySelector('.mobile-menu-button');
            if (sidebar.classList.contains('open')) {
                mobileMenuContainer.style.display = 'none';
            } else {
                mobileMenuContainer.style.display = 'block';
            }
        }

        mobileMenuButton.addEventListener('click', toggleSidebar);
        closeSidebar.addEventListener('click', toggleSidebar);
        overlay.addEventListener('click', toggleSidebar);

        // Close sidebar when clicking on a link (mobile)
        document.querySelectorAll('nav a').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 1024) {
                    toggleSidebar();
                }
            });
        });

        // Notyf configuration
        window.notyf = new Notyf({
            duration: 3000,
            dismissible: true,
            position: {
                x: 'right',
                y: 'top'
            }
        });

        document.addEventListener('livewire:init', () => {
            Livewire.on('notify', (event) => {
                notyf.success(event.message);
            });

            Livewire.on('notify-error', (event) => {
                notyf.error(event.message);
            });
        });

        // Handle window resize
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                sidebar.classList.remove('open');
                overlay.classList.remove('active');
                // Always show mobile menu button on desktop
                document.querySelector('.mobile-menu-button').style.display = 'none';
            } else {
                // On mobile, show button only when sidebar is closed
                if (!sidebar.classList.contains('open')) {
                    document.querySelector('.mobile-menu-button').style.display = 'block';
                }
            }
        });

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function () {
            if (window.innerWidth >= 1024) {
                document.querySelector('.mobile-menu-button').style.display = 'none';
            }
        });
    </script>
    <livewire:admin.categories.delete-modal />
</body>

</html>
@push('scripts')
<script>
    document.addEventListener('livewire:load', () => {
        Livewire.hook('message.processed', (message, component) => {
            // Re-init TomSelect after Livewire updates the DOM
            if (document.querySelector('#genre-ts')) {
                if (window.genreTomSelect) window.genreTomSelect.destroy();
                window.genreTomSelect = new TomSelect('#genre-ts', {/* same config as above */});
            }
        });
    });

    // Sync TomSelect → hidden select (so Livewire sees the values)
    document.addEventListener('DOMContentLoaded', () => {
        document.addEventListener('change', (e) => {
            if (e.target && e.target.id === 'genre-ts') {
                const hidden = document.getElementById('genre');
                const selected = Array.from(e.target.selectedOptions).map(o => o.value);
                hidden.innerHTML = selected.map(v => `<option value="${v}" selected></option>`).join('');
            }
        });
    });
</script>
@endpush