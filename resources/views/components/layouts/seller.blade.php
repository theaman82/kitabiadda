<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller | @yield('title' ?? 'panel')</title>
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
        <div class="w-64 bg-[#456882] text-gray-100 shadow-lg">
            <!-- Logo Header -->
            <div class="p-4 flex flex-col items-center border-b border-[#D2C1B6]">
                <h1 class="text-xl font-bold text-gray-100">{{ env('APP_NAME') }}</h1>
            </div>
            <!-- Navigation -->
            <nav class="flex-1 flex flex-col px-4 py-2 space-y-1 h-[80vh] w-64 bg-[#456882] shadow-md">
                <a href="{{ route('seller.dashboard') }}" wire:navigate>Dashboard</a>
                <a href="{{ route('seller.books.list') }}" wire:navigate>Manage Book</a>
                <a href="{{ route('seller.sales.list') }}" wire:navigate>Sales</a>
            </nav>

            <!-- Footer -->
            <div class="p-4 text-center border-t border-[#DFD3C3] text-xs text-[#7D6E83]">
                &copy; {{ date('Y') }} Kitabiadda
            </div>

        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Top Header -->
            <header class="bg-[#1B3C53] text-white p-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl text-[#F8EDE3] font-medium">Seller Dashboard</h2>
                    @auth
                        <h2>{{ auth()->user()->name }}</h2>
                        <!-- Logout -->
                        <form method="POST" action="{{ route('logout') }}" class="mt-auto">
                            @csrf
                            <button type="submit"
                                class="w-full flex items-center space-x-3 text-red-500 hover:bg-red-100 hover:text-red-700 rounded-lg p-3 transition-colors duration-200">
                                <i class="fas fa-right-from-bracket text-lg"></i>
                                <span class="font-medium">Logout</span>
                            </button>
                        </form>
                    @endauth
                </div>
            </header>
            <!-- Main Dashboard Content -->
            <main class="flex-1 p-10 overflow-y-auto">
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