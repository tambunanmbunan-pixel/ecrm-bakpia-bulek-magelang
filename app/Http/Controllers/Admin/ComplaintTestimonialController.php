<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComplaintTestimonialController extends Controller
{
    public function index(): View
    {
        $complaints = Complaint::with(['user', 'responder'])->latest()->get();
        $testimonials = Testimonial::with(['user', 'order'])->latest()->get();

        return view('admin.complaints.index', compact('complaints', 'testimonials'));
    }

    public function respond(Request $request, Complaint $complaint): RedirectResponse
    {
        $validated = $request->validate([
            'admin_response' => ['required', 'string', 'min:5', 'max:1000'],
            'status' => ['nullable', 'in:diproses,selesai'],
        ], [
            'admin_response.required' => 'Tanggapan resmi Admin wajib diisi.',
            'admin_response.min' => 'Tanggapan minimal 5 karakter.',
        ]);

        $complaint->update([
            'admin_response' => trim($validated['admin_response']),
            'status' => $validated['status'] ?? 'selesai',
            'responded_by' => auth()->id(),
            'responded_at' => now(),
        ]);

        return back()->with('success', "Tiket {$complaint->ticket_code} berhasil ditanggapi dan diperbarui menjadi ".strtoupper($complaint->status).'.');
    }

    public function toggleTestimonial(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->update(['is_approved' => ! $testimonial->is_approved]);

        return back()->with(
            'success',
            $testimonial->is_approved
                ? 'Testimoni disetujui untuk tayang di Beranda.'
                : 'Testimoni disembunyikan dari halaman publik.'
        );
    }

    public function destroyTestimonial(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->delete();

        return back()->with('success', 'Testimoni berhasil dihapus.');
    }
}
