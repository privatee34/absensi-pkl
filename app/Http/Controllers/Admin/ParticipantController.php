<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreParticipantRequest;
use App\Http\Requests\UpdateParticipantRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ParticipantController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'participant')->orderBy('name', 'asc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('participant_id', 'like', "%{$search}%")
                  ->orWhere('school', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $participants = $query->paginate(10)->withQueryString();

        return view('admin.peserta.index', compact('participants'));
    }

    public function create()
    {
        return view('admin.peserta.tambah');
    }

    public function store(StoreParticipantRequest $request)
    {
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('photos', 'public');
        }

        User::create([
            'name'           => $request->input('name'),
            'email'          => $request->input('email'),
            'password'       => Hash::make($request->input('password')),
            'role'           => 'participant',
            'participant_id' => $request->input('participant_id'),
            'school'         => $request->input('school'),
            'major'          => $request->input('major'),
            'class_name'     => $request->input('class_name'),
            'phone'          => $request->input('phone'),
            'status'         => 'active',
            'start_date'     => $request->input('start_date'),
            'end_date'       => $request->input('end_date'),
            'photo'          => $photoPath,
        ]);

        return redirect()->route('admin.peserta.index')->with('success', 'Data peserta PKL berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $participant = User::where('role', 'participant')->findOrFail($id);
        return view('admin.peserta.edit', compact('participant'));
    }

    public function update(UpdateParticipantRequest $request, $id)
    {
        $participant = User::where('role', 'participant')->findOrFail($id);

        $data = [
            'name'           => $request->input('name'),
            'email'          => $request->input('email'),
            'participant_id' => $request->input('participant_id'),
            'school'         => $request->input('school'),
            'major'          => $request->input('major'),
            'class_name'     => $request->input('class_name'),
            'phone'          => $request->input('phone'),
            'status'         => $request->input('status'),
            'start_date'     => $request->input('start_date'),
            'end_date'       => $request->input('end_date'),
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->input('password'));
        }

        if ($request->hasFile('photo')) {
            if ($participant->photo && Storage::disk('public')->exists($participant->photo)) {
                Storage::disk('public')->delete($participant->photo);
            }
            $data['photo'] = $request->file('photo')->store('photos', 'public');
        }

        $participant->update($data);

        return redirect()->route('admin.peserta.index')->with('success', 'Data peserta PKL berhasil diperbarui.');
    }

    public function toggleStatus($id)
    {
        $participant = User::where('role', 'participant')->findOrFail($id);
        $newStatus = $participant->status === 'active' ? 'inactive' : 'active';
        $participant->update(['status' => $newStatus]);

        $statusText = $newStatus === 'active' ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Akun peserta {$participant->name} berhasil {$statusText}.");
    }

    public function destroy($id)
    {
        $participant = User::where('role', 'participant')->findOrFail($id);
        
        if ($participant->photo && Storage::disk('public')->exists($participant->photo)) {
            Storage::disk('public')->delete($participant->photo);
        }

        $participant->delete();

        return redirect()->route('admin.peserta.index')->with('success', 'Peserta berhasil dihapus dari sistem.');
    }
}
