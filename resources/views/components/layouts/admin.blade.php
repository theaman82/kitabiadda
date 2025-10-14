<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
        integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- for flash message  -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">


</head>

<body class="">
    <div class="flex h-screen ">
        <!-- Sidebar -->
        <div class="w-64 bg-[#D0B8A8] shadow-lg">
            <!-- Logo Header -->
            <div class="p-4 flex flex-col items-center border-b border-[#F8EDE3]">
                <h1 class="text-xl font-bold text-gray-700">{{ env('APP_NAME') }}</h1>
            </div>

            <!-- Sidebar -->
 category/crud
               

                <!-- Navigation -->
                <nav class="flex-1 flex flex-col px-4 py-2 space-y-1 h-[80vh] w-64 bg-[#F8EDE3] shadow-md">
                    <!-- Dashboard -->
                    <a href="{{route('dashboard')}}" wire:navigate
                        class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-[#7D6E83] hover:bg-[#DFD3C3] hover:text-[#4A4458] transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75" />
                        </svg>
                        <span  class="font-medium">Dashboard</span>
                    </a>

                    <!-- Category -->
                    <a href="{{ route('categories.index') }}" wire:navigate
                        class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-[#7D6E83] hover:bg-[#DFD3C3] hover:text-[#4A4458] transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
                        </svg>
                        <span class="font-medium">Categories</span>
                    </a>

                    <!-- Author -->
                    <a href="{{ route('authors.create') }}" wire:navigate
                        class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-[#7D6E83] hover:bg-[#DFD3C3] hover:text-[#4A4458] transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                        <span class="font-medium">Authors</span>
                    </a>

                    <!-- Manage Books -->
                    <a href="{{ route('admin.books.add') }}" wire:navigate
                        class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-[#7D6E83] hover:bg-[#DFD3C3] hover:text-[#4A4458] transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        <span class="font-medium">Manage Books</span>
                    </a>
                </nav>

                <!-- Footer -->
                <div class="p-4 text-center border-t border-[#DFD3C3] text-xs text-[#7D6E83]">
                    &copy; {{ date('Y') }} Kitabiadda
                </div>



            <!-- Navigation -->
            <nav class="flex-1 flex flex-col px-4 py-2 space-y-1 h-[80vh] w-64 bg-[#F8EDE3] shadow-md">
                <!-- Dashboard -->
                <a href="#" wire:navigate
                    class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-[#7D6E83] hover:bg-[#DFD3C3] hover:text-[#4A4458] transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75" />
                    </svg>
                    <span class="font-medium">Dashboard</span>
                </a>

                <!-- Category -->
                <a href="{{ route('categories.index') }}" wire:navigate
                    class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-[#7D6E83] hover:bg-[#DFD3C3] hover:text-[#4A4458] transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
                    </svg>
                    <span class="font-medium">Categories</span>
                </a>

                <!-- Author -->
                <a href="{{ route('authors.create') }}" wire:navigate
                    class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-[#7D6E83] hover:bg-[#DFD3C3] hover:text-[#4A4458] transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                    <span class="font-medium">Authors</span>
                </a>

                <!-- Manage Books -->
                <a href="{{ route('admin.books.add') }}" wire:navigate
                    class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-[#7D6E83] hover:bg-[#DFD3C3] hover:text-[#4A4458] transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span class="font-medium">Manage Books</span>
                </a>

                <!-- Manage Coupon -->
                <a href="{{ route('manage-coupons') }}" wire:navigate
                    class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-[#7D6E83] hover:bg-[#DFD3C3] hover:text-[#4A4458] transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" />
                    </svg>
                    <span class="font-medium">Manage Coupons</span>
                </a>

                <!-- Manage Users -->
                <a href="{{ route('manage-users') }}" wire:navigate
                    class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-[#7D6E83] hover:bg-[#DFD3C3] hover:text-[#4A4458] transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                    </svg>
                    <span class="font-medium">Manage Users</span>
                </a>

                <!-- Manage Orders -->
                <a href="{{ route('manage-orders') }}" wire:navigate
                    class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-[#7D6E83] hover:bg-[#DFD3C3] hover:text-[#4A4458] transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                    </svg>
                    <span class="font-medium">Manage Orders</span>
                </a>

                <!-- Manage Payment -->
                <a href="" wire:navigate
                    class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-[#7D6E83] hover:bg-[#DFD3C3] hover:text-[#4A4458] transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
                    </svg>
                    <span class="font-medium">Manage Payments</span>
                </a>
            </nav>

            <!-- Footer -->
            <div class="p-4 text-center border-t border-[#DFD3C3] text-xs text-[#7D6E83]">
                &copy; {{ date('Y') }} Kitabiadda
            </div>
 

        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Top Header -->
            <header class="bg-[#7D6E83] text-white p-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl text-[#F8EDE3] font-medium">Admin Dashboard</h2>

                </div>
            </header>
            <!-- Main Dashboard Content -->
            <main class="flex-1  overflow-y-auto">
                {{ $slot }}
            </main>
        </div>
    </div>

    <!-- Notyf JS -->
    <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>
    <script>
        window.notyf = new Notyf({
            duration: 3000, // auto close after 5s
            dismissible: true, // adds an ✖ close button
            position: {
                x: 'right',
                y: 'top'
            }
        });


        document.addEventListener('livewire:init', () => {
            // Success
            Livewire.on('notify', (event) => {
                notyf.success(event.message);
            });

            // Error
            Livewire.on('notify-error', (event) => {
                notyf.error(event.message);
            });
        });
    </script>
</body>

</html>
