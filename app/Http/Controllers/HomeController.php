<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\doctor;
use App\Models\patient;
use App\Models\Prescription;
use App\Models\Staff;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
/*    public function __construct()
    {
        $this->middleware('auth');
    }*/

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */



    public function index()
    {

        $user = Auth::user(); // Get the currently authenticated user


        $activeStaffCounts = Staff::select('role', DB::raw('count(*) as count'))
            ->where('status', 1) // Assuming 'status' 1 means active
            ->groupBy('role')
            ->pluck('count', 'role');

        // Prepare data for JavaScript
        $chartData = [
            'series' => $activeStaffCounts->values()->toArray(),
            'labels' => $activeStaffCounts->keys()->map(function ($role) {
                return ucfirst(str_replace('_', ' ', $role)) . 's';
            })->toArray(),
            'colors' => ['#f03b59', '#3975f9', '#0fc079'], // Define colors for each series
            'total' => $activeStaffCounts->sum(), // Calculate total count
        ];

        return view('home', compact('chartData','user'));

    }

    public function getIncomeData()
    {
        // Example: Calculate daily income from patient fees for the past week
        $data = [];
        $categories = [];
        $today = Carbon::today();

        for ($i = 6; $i >= 0; $i--) {
            $date = $today->copy()->subDays($i);
            $day = $date->format('D');
            $income = Patient::whereDate('created_at', $date)->sum('fees'); // Sum fees for each day
            $data[] = $income;
            $categories[] = $day;
        }

        return response()->json(['categories' => $categories, 'data' => $data]);
    }

    private function getDailyIncome()
    {
        // Example logic: Fetch income for each hour in the current day
        $data = [];
        $categories = [];

        for ($hour = 0; $hour < 24; $hour++) {
            $start = Carbon::today()->addHours($hour);
            $end = Carbon::today()->addHours($hour + 1);

            $income = DB::table('payments')
                ->whereBetween('created_at', [$start, $end])
                ->sum('amount');

            $data[] = $income;
            $categories[] = $start->format('H:i');
        }

        return response()->json(['data' => $data, 'categories' => $categories]);
    }

    public function getcomeData(Request $request)
    {
        $period = $request->query('period', 'daily'); // Default to daily if no period is specified

        switch ($period) {
            case 'daily':
                return $this->getDailyIncome();
            case 'weekly':
                return $this->getWeeklyIncome();
            case 'monthly':
                return $this->getMonthlyIncome();
            default:
                return response()->json(['error' => 'Invalid period specified'], 400);
        }
    }

    private function getWeeklyIncome()
    {
        // Example logic: Fetch total daily income for each day of the current week
        $data = [];
        $categories = [];

        for ($day = 0; $day < 7; $day++) {
            $date = Carbon::now()->startOfWeek()->addDays($day);

            $income = DB::table('payments')
                ->whereDate('created_at', $date)
                ->sum('amount');

            $data[] = $income;
            $categories[] = $date->format('l'); // Full weekday name
        }

        return response()->json(['data' => $data, 'categories' => $categories]);
    }

    private function getMonthlyIncome()
    {
        // Example logic: Fetch total weekly income for each week of the current month
        $data = [];
        $categories = [];

        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $currentWeekStart = $startOfMonth->copy();

        while ($currentWeekStart <= $endOfMonth) {
            $currentWeekEnd = $currentWeekStart->copy()->endOfWeek();

            $income = DB::table('payments')
                ->whereBetween('created_at', [$currentWeekStart, $currentWeekEnd])
                ->sum('amount');

            $data[] = $income;
            $categories[] = 'Week ' . $currentWeekStart->weekOfMonth;

            $currentWeekStart = $currentWeekEnd->addDay();
        }

        return response()->json(['data' => $data, 'categories' => $categories]);
    }



    /*$activeStaffCounts = Staff::select('role', DB::raw('count(*) as count'))
        ->where('status', 1) // Assuming 'status' 1 means active
        ->groupBy('role')
        ->pluck('count', 'role');

    // Prepare data for JavaScript
    $chartData = [
        'series' => $activeStaffCounts->values()->toArray(),
        'labels' => $activeStaffCounts->keys()->map(function ($role) {
            return ucfirst(str_replace('_', ' ', $role)) . 's';
        })->toArray(),
        'colors' => ['#f03b59', '#3975f9', '#0fc079'], // Define colors for each series
    ];

    return view('home', compact('chartData'));*/



/*        $totalPatients = Patient::count();
        $totalDoctors = Doctor::count();
        $totalAppointments = Appointment::count();
        $totalPrescriptions = Prescription::count();


        $activeStaffCounts = Staff::select('role', DB::raw('count(*) as count'))
            ->where('status', 1) // Assuming 'status' 1 means active
            ->groupBy('role')
            ->pluck('count', 'role');

*/



/*
        $desktopUsers = 900; // Replace with actual logic to fetch data
        $mobileUsers = 600;  // Replace with actual logic to fetch data
        $tabletUsers = 400;  // Replace with actual logic to fetch data*/








}
