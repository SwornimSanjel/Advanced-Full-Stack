@props([
    "title" => "Student Course App"
])

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex flex-col bg-gray-50">

    <x-navbar />

    <main class="flex-1 w-full max-w-7xl mx-auto px-4 py-6 md:px-8">
        {{ $slot }}
    </main>

    <footer class="bg-gray-100 border-t border-gray-200 text-gray-500 text-center py-4 px-4">
        &copy; Group 4 {{ date("Y") }}
    </footer>

</body>

</html>