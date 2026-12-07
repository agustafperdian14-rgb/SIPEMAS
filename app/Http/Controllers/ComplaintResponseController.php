<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\ComplaintResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ComplaintResponseController extends Controller
{
    public function store(Request $request, Complaint $complaint): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Complaint::STATUSES))],
            'message' => ['required', 'string', 'min:5'],
        ]);

        $complaint->update([
            'status' => $validated['status'],
            'resolved_at' => $validated['status'] === 'selesai' ? now() : null,
        ]);

        ComplaintResponse::create([
            'complaint_id' => $complaint->id,
            'user_id' => $request->user()->id,
            'message' => $validated['message'],
            'status_after' => $validated['status'],
        ]);

        return redirect()->route('complaints.show', $complaint)
            ->with('success', 'Tanggapan berhasil disimpan dan status tiket diperbarui.');
    }
}
