<?php

namespace App\Http\Controllers;

use App\Models\Aspiration;
use App\Models\Complaint;
use Illuminate\Support\Facades\Auth;

class DashboardStudentController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $year = now()->year;

        // 1. Initialize arrays 12 bulan
        $pending = array_fill(0, 12, 0);
        $inProgress = array_fill(0, 12, 0);
        $done = array_fill(0, 12, 0);
        $totalComplaints = array_fill(0, 12, 0);

        // 2. Ambil semua aspirasi user tahun ini
        $aspirations = Aspiration::with('complaint')
            ->whereHas('complaint', fn($q) => $q->where('created_by', $userId))
            ->whereYear('created_at', $year)
            ->get();

        // 3. Hitung per bulan
        foreach ($aspirations as $aspiration) {
            if (!$aspiration->complaint) continue;
            $month = $aspiration->created_at->month - 1;

            $totalComplaints[$month]++;
            match($aspiration->status) {
                1 => $pending[$month]++,
                2 => $inProgress[$month]++,
                3 => $done[$month]++,
                default => null,
            };
        }

        // 4. Statistik cards
        $totalAspirations = array_sum($totalComplaints);
        $pendingAspirations = array_sum($pending);
        $inProgressAspirations = array_sum($inProgress);
        $doneAspirations = array_sum($done);

        // 5. Latest 5 aspirasi
        $latestAspirations = Aspiration::with(['complaint.category'])
            ->whereHas('complaint', fn($q) => $q->where('created_by', $userId))
            ->latest()
            ->limit(5)
            ->get();

        return view('student.dashboard', compact(
            'pending',
            'inProgress',
            'done',
            'totalComplaints',
            'totalAspirations',
            'pendingAspirations',
            'inProgressAspirations',
            'doneAspirations',
            'latestAspirations'
        ));
    }
}
