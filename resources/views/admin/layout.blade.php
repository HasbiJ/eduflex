<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Admin EduFlex</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style type="text/tailwindcss">
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .input { @apply mt-1 mb-4 block w-full rounded-lg border border-gray-300 px-3 py-2; }
        .btn { @apply inline-block rounded-full bg-orange-500 px-5 py-2 text-sm font-bold text-white hover:bg-orange-600; }
        th, td { @apply border-b border-gray-100 px-4 py-3 text-left; }
    </style>
</head>
<body class="bg-[#F5F6FA] min-h-screen">
    <nav class="bg-white px-6 py-4 flex flex-wrap items-center gap-4 shadow-sm text-sm font-semibold">
        <p class="font-extrabold text-lg mr-auto"><span class="text-purple-700">Edu</span><span class="text-orange-500">Flex</span> Admin</p>
        @foreach (['users' => 'Akun', 'classes' => 'Data Kelas', 'schedules' => 'Jadwal'] as $key => $label)
            <a href="{{ route("admin.$key.index") }}" class="px-4 py-2 rounded-full {{ request()->routeIs("admin.$key.*") ? 'bg-orange-500 text-white' : 'hover:text-orange-500' }}">{{ $label }}</a>
        @endforeach
        <form action="{{ route('admin.logout') }}" method="POST">@csrf<button class="text-orange-600">Logout</button></form>
    </nav>
    <main class="max-w-5xl mx-auto px-5 py-8">
        <h1 class="text-2xl font-extrabold mb-5">@yield('title')</h1>
        @if (session('success'))
            <div class="mb-4 rounded-lg bg-green-100 px-4 py-2 text-sm text-green-700">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-100 px-4 py-2 text-sm text-red-700">
                @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>
