<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MuaSchedule;
use Illuminate\Http\Request;

class JadwalMuaController extends Controller
{
    public function index()
    {
        return view('modules.jadwal-mua.index', [
            'schedules' => MuaSchedule::latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'schedule_date' => ['required', 'date'],
            'schedule_time' => ['required'],
            'mua_name' => ['required', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:150'],
            'booking_code' => ['nullable', 'string', 'max:50'],
            'status' => ['required', 'in:scheduled,pending,completed,cancelled'],
        ]);

        MuaSchedule::create($data);

        return redirect()->route('admin.jadwal-mua')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function update(Request $request, MuaSchedule $jadwalMua)
    {
        $data = $request->validate([
            'schedule_date' => ['required', 'date'],
            'schedule_time' => ['required'],
            'mua_name' => ['required', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:150'],
            'booking_code' => ['nullable', 'string', 'max:50'],
            'status' => ['required', 'in:scheduled,pending,completed,cancelled'],
        ]);

        $jadwalMua->update($data);

        return redirect()->route('admin.jadwal-mua')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(MuaSchedule $jadwalMua)
    {
        $jadwalMua->delete();

        return redirect()->route('admin.jadwal-mua')->with('success', 'Jadwal berhasil dihapus.');
    }
}
