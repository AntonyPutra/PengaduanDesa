<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\ComplaintHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ComplaintController extends Controller {
    
    public function create() {
        return view('complain-form');
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'category' => 'required|in:Infrastruktur,Kebersihan,Keamanan,Pelayanan Desa,Fasilitas Umum',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        // Generate Nomor Tiket Unik, Contoh: ADU-20260716-XYZ12
        $ticketNumber = 'ADU-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('complaints', 'public');
        }

        $complaint = Complaint::create([
            'ticket_number' => $ticketNumber,
            'name' => $request->name,
            'phone' => $request->phone,
            'category' => $request->category,
            'title' => $request->title,
            'description' => $request->description,
            'photo' => $photoPath,
            'status' => 'Menunggu'
        ]);

        ComplaintHistory::create([
            'complaint_id' => $complaint->id,
            'status' => 'Menunggu',
            'description' => 'Laporan berhasil dibuat oleh warga dan menunggu validasi.'
        ]);

        // Kirim nomor tiket ke flash session sukses
        return redirect()->back()->with('success', "Aduan Anda berhasil dikirim! Simpan Nomor Tiket Anda: {$ticketNumber}");
    }

    // Fungsi Lacak Laporan untuk Warga (Tanpa Login)
    public function track(Request $request) {
        $request->validate([
            'search' => 'required|string'
        ]);

        // Cari berdasarkan Nomor HP ATAU Nomor Tiket
        $results = Complaint::where('phone', $request->search)
            ->orWhere('ticket_number', $request->search)
            ->with('histories')
            ->latest()
            ->get();

        return view('track-results', compact('results'));
    }

    public function index() {
        $complaints = Complaint::latest()->get();
        return view('admin.index', compact('complaints'));
    }

    public function show(Complaint $complaint) {
        return view('admin.show', compact('complaint'));
    }

    public function updateStatus(Request $request, Complaint $complaint) {
        $request->validate([
            'status' => 'required|in:Menunggu,Diproses,Selesai',
            'note' => 'nullable|string'
        ]);

        $complaint->update(['status' => $request->status]);

        ComplaintHistory::create([
            'complaint_id' => $complaint->id,
            'status' => $request->status,
            'description' => $request->note ?? "Status laporan diubah menjadi {$request->status}."
        ]);

        return redirect()->back()->with('success', 'Status pengaduan berhasil diperbarui.');
    }

    public function destroy(Complaint $complaint) {
        if ($complaint->photo) {
            Storage::disk('public')->delete($complaint->photo);
        }
        $complaint->delete();
        return redirect()->route('complaints.index')->with('success', 'Laporan berhasil dihapus.');
    }
}