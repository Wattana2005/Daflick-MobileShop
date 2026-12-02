<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-pink-50 min-h-screen flex flex-col">

    <!-- Header -->
    <header class="bg-pink-300 text-white py-6 shadow-lg">
        <h1 class="text-3xl font-bold text-center">
            {{ $title ?? '' }}
        </h1>
    </header>

    <!-- Content -->
    <main class="flex-1 flex items-start justify-center p-4 mt-6">
        {{ $slot }}
    </main>

</body>
</html>
