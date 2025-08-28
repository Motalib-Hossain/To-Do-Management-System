<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'To Do Management System') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />


    <!-- jQuery & DataTables -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>


    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/css/dataTables.min.css', 'resources/js/app.js', 'resources/js/custom.js'])
</head>

<body class="min-h-screen flex flex-col">
    {{-- Header --}}
    @include('layouts.header')

    {{-- Main Content --}}
    <main class="flex-1 lg:pl-72 mx-6">
        <div class="container mx-auto py-6">
            {{ $slot ?? '' }}
            @yield('content')
        </div>
    </main>

    {{-- Footer --}}
    <footer class="lg:pl-72 bg-white border-t border-gray-200 text-center">
        @include('layouts.footer')
    </footer>
</body>

</html>
