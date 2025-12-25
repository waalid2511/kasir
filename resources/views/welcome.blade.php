<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-r from-indigo-600 to-purple-600 min-h-screen flex items-center justify-center">

    <div class="text-center text-white">
        <h1 class="text-5xl font-extrabold mb-4 drop-shadow-lg">
            Welcome to Website
        </h1>

        <p class="text-2xl font-medium opacity-90">
            Halo Mahasiswa PKL-STI 👋
        </p>

        <div class="mt-8">
            <a href="{{ route('login') }}"
               class="px-6 py-3 bg-white text-indigo-600 rounded-xl font-semibold shadow-lg hover:bg-gray-200 transition">
                Mulai Jelajah
            </a>
        </div>
    </div>

</body>
</html>
