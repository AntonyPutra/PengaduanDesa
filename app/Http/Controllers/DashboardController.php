<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * 1. Method Utama Dashboard (Menampilkan Halaman Pertama Kali)
     */
    public function index()
    {
        $counts = [
            'total'    => Complaint::count(),
            'menunggu' => Complaint::where('status', 'Menunggu')->count(),
            'proses'   => Complaint::where('status', 'Diproses')->count(),
            'selesai'  => Complaint::where('status', 'Selesai')->count(),
        ];

        // Ambil data untuk grafik kategori aduan
        $categoryData = Complaint::select('category', DB::raw('count(*) as total'))
            ->groupBy('category')
            ->get();

        // Ambil data tren laporan bulanan
        $monthlyData = Complaint::selectRaw("DATE_FORMAT(created_at, '%M') as month, COUNT(*) as total")
            ->groupByRaw("DATE_FORMAT(created_at, '%M'), DATE_FORMAT(created_at, '%m')")
            ->orderByRaw("DATE_FORMAT(created_at, '%m') asc")
            ->get();

        return view('admin.dashboard', compact('counts', 'categoryData', 'monthlyData'));
    }

    /**
     * 2. Method API untuk Kebutuhan Realtime Polling (Format JSON)
     */
    public function getRealtimeStats()
    {
        $counts = [
            'total'    => Complaint::count(),
            'menunggu' => Complaint::where('status', 'Menunggu')->count(),
            'proses'   => Complaint::where('status', 'Diproses')->count(),
            'selesai'  => Complaint::where('status', 'Selesai')->count(),
        ];

        // Ambil 10 aduan terbaru untuk tabel realtime (jika nanti ingin kamu render di dashboard)
        $latestComplaints = Complaint::latest()->take(10)->get()->map(function ($complaint) {
            return [
                'id'            => $complaint->id,
                'ticket_number' => $complaint->ticket_number ?? 'ADU-LAMA',
                'name'          => $complaint->name,
                'category'      => $complaint->category,
                'title'         => $complaint->title,
                'status'        => $complaint->status,
                'date'          => $complaint->created_at->format('d M Y'),
                'show_url'      => route('complaints.show', $complaint->id),
                'delete_url'    => route('complaints.destroy', $complaint->id),
                'csrf_token'    => csrf_token()
            ];
        });

        // Ambil data grafik kategori terbaru dan pastikan berupa indexed list murni
        $categoryData = Complaint::select('category', DB::raw('count(*) as total'))
            ->groupBy('category')
            ->get()
            ->values(); // Memaksa collection menjadi list array [] agar aman di-map JavaScript

        return response()->json([
            'counts'       => $counts,
            'complaints'   => $latestComplaints,
            'categoryData' => $categoryData
        ]);
    }
}