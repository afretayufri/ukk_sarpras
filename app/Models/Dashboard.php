<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Student;
use App\Models\Classroom;
use App\Models\Category;
use App\Models\Aspiration;

class DashboardAdmin extends Model
{
    // Tidak terhubung ke tabel khusus, hanya helper untuk dashboard

    /**
     * Total students
     */
    public static function totalStudents()
    {
        return Student::count();
    }

    /**
     * Total classrooms
     */
    public static function totalClassrooms()
    {
        return Classroom::count();
    }

    /**
     * Total categories
     */
    public static function totalCategories()
    {
        return Category::count();
    }

    /**
     * Total aspirations
     */
    public static function totalAspirations()
    {
        return Aspiration::count();
    }

    /**
     * Count aspirations by status
     * Status: 1=Pending, 2=In Progress, 3=Done
     */
    public static function countAspirationsByStatus($status)
    {
        return Aspiration::where('status', $status)->count();
    }

    /**
     * Ambil aspirasi terbaru
     */
    public static function latestAspirations($limit = 5)
    {
        return Aspiration::with('complaint.student.user', 'complaint.category')
            ->latest()
            ->take($limit)
            ->get();
    }
}
