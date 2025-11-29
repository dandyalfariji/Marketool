<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <title>MarkeTool - Dashboard</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</HED>
<body class="antialiased">

    @include('layouts.navigation')

    <main class="pt-16 page-fade-in"> @yield('content')
    </main>

    @include('layouts.footer')

</body>
</html>