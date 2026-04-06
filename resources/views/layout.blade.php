<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Pokedex</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-10 font-sans text-slate-800">
    <div class="max-w-5xl mx-auto mb-8 bg-red-600 text-white p-4 rounded-lg shadow-md flex justify-between items-center">
        <h1 class="text-2xl font-bold tracking-widest">POKEDEX</h1>
        <a href="/" class="font-semibold hover:text-red-200">Home</a>
    </div>

    <main class="max-w-5xl mx-auto">
        @yield('content')
    </main>
</body>
</html>