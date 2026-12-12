<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Position;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $pageTitle = 'Home';

        // Data grafik batang: jumlah karyawan per posisi
        $positions = Position::withCount('employees')->get();

        // Data grafik doughnut: jumlah karyawan per kelompok umur
        $ageLabels = ['20-29 tahun', '30-39 tahun', '40-50 tahun'];
        $ageCounts = [
            Employee::whereBetween('age', [20, 29])->count(),
            Employee::whereBetween('age', [30, 39])->count(),
            Employee::whereBetween('age', [40, 50])->count(),
        ];

        return view('home', [
            'pageTitle' => $pageTitle,
            'labels' => $positions->pluck('name'),
            'counts' => $positions->pluck('employees_count'),
            'ageLabels' => $ageLabels,
            'ageCounts' => $ageCounts,
        ]);
    }

    public function chartData()
    {
        $positions = Position::withCount('employees')->get();

        $ageLabels = ['20-29 tahun', '30-39 tahun', '40-50 tahun'];
        $ageCounts = [
            Employee::whereBetween('age', [20, 29])->count(),
            Employee::whereBetween('age', [30, 39])->count(),
            Employee::whereBetween('age', [40, 50])->count(),
        ];

        return response()->json([
            'position' => [
                'labels' => $positions->pluck('name'),
                'counts' => $positions->pluck('employees_count'),
            ],
            'age' => [
                'labels' => $ageLabels,
                'counts' => $ageCounts,
            ],
        ]);
    }
}
