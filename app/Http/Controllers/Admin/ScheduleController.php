<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index()
    {
        $schedules = Schedule::all();
        return view('admin.jadwal.index', compact('schedules'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'start_time'  => 'required',
            'end_time'    => 'required',
            'description' => 'nullable|string|max:255',
        ], [
            'start_time.required' => 'Jam masuk wajib diisi.',
            'end_time.required'   => 'Jam pulang wajib diisi.',
        ]);

        $schedule = Schedule::findOrFail($id);
        $schedule->update([
            'start_time'  => $request->input('start_time'),
            'end_time'    => $request->input('end_time'),
            'description' => $request->input('description'),
            'active'      => $request->has('active'),
        ]);

        return back()->with('success', "Jadwal hari {$schedule->day} berhasil diperbarui.");
    }
}
