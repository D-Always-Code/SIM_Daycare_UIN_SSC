<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portal Pengasuh — Daycare UIN SSC">
    <title>@yield('title', 'Portal Pengasuh') — Daycare UIN SSC</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-uin.png') }}">

    {{-- Google Fonts: Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Anti-Flicker Theme Script (Bab 11 & 12 Desain_Layout_Pengasuh.md) --}}
    <script>
        (function() {
            const savedTheme = localStorage.getItem('theme') || 'system';
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (savedTheme === 'dark' || (savedTheme === 'system' && prefersDark)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased min-h-screen transition-colors duration-150"
      style="background-color: var(--bg-app); color: var(--text-primary);">

    {{-- Sidebar Pengasuh Component --}}
    @include('components.layout.sidebar-pengasuh')

    {{-- Main Area --}}
    <div id="main-area" class="transition-all duration-200 ease-in-out lg:ml-[260px] min-h-screen flex flex-col">

        {{-- Header Pengasuh Component --}}
        @include('components.layout.header-pengasuh')

        {{-- Main Content Slot --}}
        <main class="flex-1 p-4 sm:p-6">
            @yield('content')
        </main>
    </div>

    @stack('scripts')
    @yield('scripts')
</body>
</html>
