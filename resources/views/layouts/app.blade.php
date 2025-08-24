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

    <!-- jQuery & DataTables JS -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/css/dataTables.min.css', 'resources/js/app.js', 'resources/js/custom.js'])
</head>

<body class="font-sans antialiased">
    {{-- <div class="bg-gray-100 dark:bg-gray-900">
        <div class="flex flex-row">
            @include('layouts.header')
            <div class="flex-1 flex flex-col">
                @include('layouts.topHeader')
                <!-- Page Content -->
                <main>
                    {{ $slot ?? '' }}
                    @yield('content')
                </main>
            </div>
        </div>
    </div> --}}


    <div class="">
        @include('layouts.header')

        <main class="lg:pl-72 pt-16 pb-10">
            <div class="container mx-auto py-6">
                {{ $slot ?? '' }}
                @yield('content')
            </div>
        </main>
    </div>
</body>

</html>
