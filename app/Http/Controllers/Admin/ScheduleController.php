<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $schedules = Schedule::with(['schoolClass', 'teacher'])
            ->when($request->kelas, fn ($q, $id) => $q->where('school_class_id', $id))
            ->orderByRaw("CASE hari WHEN 'Senin' THEN 1 WHEN 'Selasa' THEN 2 WHEN 'Rabu' THEN 3 WHEN 'Kamis' THEN 4 WHEN 'Jumat' THEN 5 ELSE 6 END")
            ->orderBy('jam_mulai')
            ->paginate(15)
            ->withQueryString();
        $classes = SchoolClass::orderBy('name')->get();

        $ringkas = [
            'jadwal'  => Schedule::count(),
            'guru'    => Schedule::distinct()->count('teacher_id'),
            'ruangan' => Schedule::distinct()->count('ruangan'),
        ];

        $perHari = Schedule::selectRaw('hari, count(*) as total')->groupBy('hari')->pluck('total', 'hari');

        return view('admin.schedules.index', compact('schedules', 'classes', 'ringkas', 'perHari'));
    }

    public function create()
    {
        return $this->form(new Schedule);
    }

    public function store(Request $request)
    {
        Schedule::create($this->validated($request, new Schedule));

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal berhasil ditambahkan');
    }

    public function edit(Schedule $schedule)
    {
        return $this->form($schedule);
    }

    public function update(Request $request, Schedule $schedule)
    {
        $schedule->update($this->validated($request, $schedule));

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal berhasil diperbarui');
    }

    public function destroy(Schedule $schedule)
    {
        $schedule->delete();

        return back()->with('success', 'Jadwal berhasil dihapus');
    }

    private function form(Schedule $schedule)
    {
        return view('admin.schedules.form', [
            'schedule' => $schedule,
            'classes'  => SchoolClass::orderBy('name')->get(),
            'teachers' => User::where('role', 'guru')->orderBy('name')->get(),
        ]);
    }

    private function validated(Request $request, Schedule $schedule): array
    {
        $data = $request->validate([
            'school_class_id' => 'required|exists:school_classes,id',
            'teacher_id'      => ['required', Rule::exists('users', 'id')->where('role', 'guru')],
            'mapel'           => 'required|string',
            'hari'            => ['required', Rule::in(Schedule::HARI)],
            'jam_mulai'       => 'required|date_format:H:i',
            'jam_selesai'     => 'required|date_format:H:i|after:jam_mulai',
            'ruangan'         => 'required|string',
        ]);

        $bentrok = Schedule::with(['schoolClass', 'teacher'])
            ->where('hari', $data['hari'])
            ->where('jam_mulai', '<', $data['jam_selesai'])
            ->where('jam_selesai', '>', $data['jam_mulai'])
            ->when($schedule->id, fn ($q, $id) => $q->where('id', '!=', $id))
            ->where(fn ($q) => $q->where('teacher_id', $data['teacher_id'])
                ->orWhere('school_class_id', $data['school_class_id'])
                ->orWhere('ruangan', $data['ruangan']))
            ->first();

        if ($bentrok) {
            throw ValidationException::withMessages([
                'jam_mulai' => sprintf(
                    'Jadwal bentrok: %s (%s, %s, ruang %s) pada %s %s-%s.',
                    $bentrok->mapel, $bentrok->teacher->name, $bentrok->schoolClass->name, $bentrok->ruangan,
                    $bentrok->hari, substr($bentrok->jam_mulai, 0, 5), substr($bentrok->jam_selesai, 0, 5)
                ),
            ]);
        }

        return $data;
    }
}
