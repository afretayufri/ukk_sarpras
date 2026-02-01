<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Classroom;
use App\Models\Category;
use App\Models\Aspiration;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // =========================
        // STATISTIK TOTAL
        // =========================
        $totalStudents    = Student::count();
        $totalClassrooms  = Classroom::count();
        $totalCategories  = Category::count();
        $totalAspirations  = Aspiration::count();

        // Hitung termasuk soft delete
        $totalAspirations = Aspiration::withTrashed()->count();

        // =========================
        // STATISTIK ASPIRASI PER STATUS
        // =========================
        $pendingAspirations    = Aspiration::where('status', 1)->count();
        $inProgressAspirations = Aspiration::where('status', 2)->count();
        $doneAspirations       = Aspiration::where('status', 3)->count();


        // =========================
        // DATA ASPIRASI PER BULAN (UNTUK LINE CHART)
        // =========================
        $monthlyAspirations = Aspiration::selectRaw('MONTH(created_at) as month, status, COUNT(*) as total')
            ->whereYear('created_at', now()->year)
            ->groupBy('month', 'status')
            ->orderBy('month')
            ->get();

        // Isi default 12 bulan = 0
        $chartDataPending = array_fill(1, 12, 0);
        $chartDataProses  = array_fill(1, 12, 0);
        $chartDataSelesai = array_fill(1, 12, 0);
        $chartDataTotal = array_fill(1, 12, 0);


        foreach ($monthlyAspirations as $item) {
            if ($item->status == 1) $chartDataPending[$item->month] = $item->total;
            if ($item->status == 2) $chartDataProses[$item->month]  = $item->total;
            if ($item->status == 3) $chartDataSelesai[$item->month] = $item->total;

            // total = semua status
            $chartDataTotal[$item->month] += $item->total;
        }


        // =========================
        // ASPIRASI TERBARU
        // =========================
        $latestAspirations = Aspiration::with('complaint.student.user', 'complaint.category')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalStudents',
            'totalClassrooms',
            'totalCategories',
            'totalAspirations',
            'pendingAspirations',
            'inProgressAspirations',
            'doneAspirations',
            'latestAspirations',
            'chartDataPending',
            'chartDataProses',
            'chartDataSelesai',
            'chartDataTotal'

        ));
    }
}
