<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LeaveRequestController extends Controller
{
    public function index(Request $request)
    {
        $query = LeaveRequest::with(['user', 'reviewer'])->orderBy('created_at', 'desc');

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        $leaveRequests = $query->paginate(15)->withQueryString();

        return view('admin.pengajuan.index', compact('leaveRequests'));
    }

    public function approve($id)
    {
        $leaveRequest = LeaveRequest::findOrFail($id);

        $leaveRequest->update([
            'status'      => 'approved',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => Carbon::now('Asia/Jakarta'),
        ]);

        // Buat atau perbarui record absensi peserta pada tanggal tersebut
        Attendance::updateOrCreate(
            [
                'user_id'         => $leaveRequest->user_id,
                'attendance_date' => $leaveRequest->date->toDateString(),
            ],
            [
                'status' => $leaveRequest->type === 'sick' ? 'sick' : 'permission',
                'notes'  => 'Pengajuan ' . ($leaveRequest->type === 'sick' ? 'Sakit' : 'Izin') . ' disetujui.',
            ]
        );

        return back()->with('success', 'Pengajuan berhasil disetujui.');
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'admin_note' => 'required|string|max:500',
        ], [
            'admin_note.required' => 'Catatan alasan penolakan wajib diisi.',
        ]);

        $leaveRequest = LeaveRequest::findOrFail($id);

        $leaveRequest->update([
            'status'      => 'rejected',
            'admin_note'  => $request->input('admin_note'),
            'reviewed_by' => auth()->id(),
            'reviewed_at' => Carbon::now('Asia/Jakarta'),
        ]);

        return back()->with('success', 'Pengajuan berhasil ditolak.');
    }
}
