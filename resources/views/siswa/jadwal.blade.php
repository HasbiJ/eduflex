<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal - EduFlex</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F5F6FA] p-6">
    <main class="max-w-3xl mx-auto">
        <div class="flex justify-between items-center mb-5">
            <h1 class="text-2xl font-extrabold">Jadwal {{ $user->name }}</h1>
            <form action="{{ route('siswa.logout') }}" method="POST">@csrf<button class="font-bold text-orange-600">Logout</button></form>
        </div>
        <div class="overflow-x-auto rounded-2xl bg-white shadow-sm p-4">
            <table class="w-full text-sm text-left">
                <tr><th class="py-2">Hari</th><th>Jam</th><th>Mapel</th><th>Guru</th><th>Ruangan</th></tr>
                @forelse ($schedules as $s)
                    <tr class="border-t">
                        <td class="py-2">{{ $s->hari }}</td>
                        <td>{{ substr($s->jam_mulai, 0, 5) }} - {{ substr($s->jam_selesai, 0, 5) }}</td>
                        <td>{{ $s->mapel }}</td>
                        <td>{{ $s->teacher->name }}</td>
                        <td>{{ $s->ruangan }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-4">Belum ada jadwal. Minta admin memasukkan akunmu ke kelas.</td></tr>
                @endforelse
            </table>
        </div>
    </main>
</body>
</html>
