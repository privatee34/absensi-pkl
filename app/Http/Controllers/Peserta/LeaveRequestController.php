<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLeaveRequest;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;

class LeaveRequestController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $leaveRequests = LeaveRequest::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('peserta.pengajuan', compact('leaveRequests'));
    }

    public function store(StoreLeaveRequest $request)
    {
        $user = auth()->user();

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('leave_attachments', 'public');
        }

        LeaveRequest::create([
            'user_id'    => $user->id,
            'type'       => $request->input('type'),
            'date'       => $request->input('date'),
            'reason'     => $request->input('reason'),
            'attachment' => $attachmentPath,
            'status'     => 'pending',
        ]);

        return redirect()->route('peserta.pengajuan.index')->with('success', 'Pengajuan berhasil dikirim dan menunggu persetujuan.');
    }
}
