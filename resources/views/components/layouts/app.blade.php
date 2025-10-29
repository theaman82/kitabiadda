<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'Page Title' }}</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">

</head>

<body>
    <nav class="bg-teal-600 p-5">
        <h2 class="text-white font-semibold text-lg">Kitabiadda</h2>
    </nav>
    {{ $slot }}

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