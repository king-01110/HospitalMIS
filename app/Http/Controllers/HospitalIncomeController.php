<?php


namespace App\Http\Controllers;

use App\Models\patient;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\HospitalIncome;

class HospitalIncomeController extends Controller
{
    public function index()
    {
        $hospitalIncome = HospitalIncome::first();
        return view('income.index', compact('hospitalIncome'));
    }


    public function show()
    {
        $hospitalIncome = HospitalIncome::first();
    //    return view('hospital.income', compact('hospitalIncome'));
    }

    public function weeklyIncomeReport()
    {
        // Get the current week date range
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();

        // Initialize an array to hold the income for each day
        $weeklyIncome = [
            'Saturday' => 0,
            'Sunday' => 0,
            'Monday' => 0,
            'Tuesday' => 0,
            'Wednesday' => 0,
            'Thursday' => 0,
            'Friday' => 0,
        ];

        // Get the patients registered within the current week
        $patients = Patient::whereBetween('created_at', [$startOfWeek, $endOfWeek])->get();

        // Calculate the total income for each day
        foreach ($patients as $patient) {
            $dayOfWeek = Carbon::parse($patient->created_at)->format('l');
            $weeklyIncome[$dayOfWeek] += $patient->fees;
        }

        // Calculate the total income for the week
        $totalIncome = array_sum($weeklyIncome);

        // Pass the data to the view
        return view('income.weekly', compact('weeklyIncome', 'totalIncome'));
    }


    /*public function showWeeklyIncome()
    {
        $daysOfWeek = ['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        $weeklyIncome = [];
        $totalIncome = 0;

        foreach ($daysOfWeek as $day) {
            $dayIncome = HospitalIncome::whereDay('created_at', '=', Carbon::parse($day)->dayOfWeek)
                ->whereWeek('created_at', '=', Carbon::now()->weekOfYear)
                ->sum('amount');
            $weeklyIncome[$day] = $dayIncome;
            $totalIncome += $dayIncome;
        }

        return view('income.weekly', compact('weeklyIncome', 'totalIncome'));
    }*/

    /*public function showMonthlyIncome()
    {
        $weeksOfMonth = [
            'Week 1' => [1, 7],
            'Week 2' => [8, 14],
            'Week 3' => [15, 21],
            'Week 4' => [22, 28],
            'Week 5' => [29, 31]
        ];
        $monthlyIncome = [];
        $totalIncome = 0;

        foreach ($weeksOfMonth as $week => $days) {
            $weekIncome = HospitalIncome::whereBetween('created_at', [
                Carbon::now()->startOfMonth()->addDays($days[0] - 1),
                Carbon::now()->startOfMonth()->addDays($days[1] - 1)
            ])->sum('amount');
            $monthlyIncome[$week] = $weekIncome;
            $totalIncome += $weekIncome;
        }

        return view('income.monthly', compact('monthlyIncome', 'totalIncome'));
    }*/


    public function showIncomeReport($period)
    {
        if ($period === 'weekly') {
            return $this->showWeeklyIncome();
        } elseif ($period === 'monthly') {
            return $this->showMonthlyIncome();
        } else {
            abort(404);
        }
    }

    /*private function showWeeklyIncome()
    {
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();

        $dailyIncomes = [];
        $totalIncome = 0;

        for ($date = $startOfWeek; $date->lte($endOfWeek); $date->addDay()) {
            $income = Income::whereDate('created_at', $date)->sum('amount');
            $dailyIncomes[$date->format('l')] = $income;
            $totalIncome += $income;
        }

        return view('income.weekly', compact('dailyIncomes', 'totalIncome'));
    }*/


    public function showMonthlyIncome($year, $month)
    {
        // Get the current date
        $today = Carbon::now();

        // Fetch income data for the month
        $dailyIncomes = []; // Replace with your actual data fetching logic

        // Filter out days before today
        foreach ($dailyIncomes as $day => $data) {
            $date = Carbon::create($year, $month, $day);
            if ($date->lt($today)) {
                unset($dailyIncomes[$day]);
            }
        }

        // Calculate total income for the filtered days
        $totalIncome = array_sum(array_column($dailyIncomes, 'income'));

        // Get the month name
        $monthName = \Carbon\Carbon::create($year, $month)->format('F Y');

        return view('reports.monthly_income', compact('dailyIncomes', 'totalIncome', 'monthName'));
    }

    /*private function showMonthlyIncome()
    {
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $weeklyIncomes = [];
        $totalIncome = 0;

        $startOfWeek = $startOfMonth->copy();

        while ($startOfWeek->lte($endOfMonth)) {
            $endOfWeek = $startOfWeek->copy()->endOfWeek();
            $income = HospitalIncome::whereBetween('created_at', [$startOfWeek, $endOfWeek])->sum('amount');
            $weeklyIncomes[$startOfWeek->format('W')] = $income;
            $totalIncome += $income;
            $startOfWeek->addWeek();
        }

        return view('income.monthly', compact('weeklyIncomes', 'totalIncome'));
    }*/



/*public function showIncomeReport($period = 'weekly')
{
    $incomeData = [];
    $totalIncome = 0;

    if ($period == 'weekly') {
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();

        for ($date = $startOfWeek; $date <= $endOfWeek; $date->addDay()) {
            $dayIncome = HospitalIncome::whereDate('created_at', $date->toDateString())->sum('amount');
            $incomeData[$date->format('l')] = $dayIncome;
            $totalIncome += $dayIncome;
        }
    } elseif ($period == 'monthly') {
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $weeks = [];
        for ($date = $startOfMonth; $date <= $endOfMonth; $date->addDay()) {
            $weekOfYear = $date->format('W');
            if (!isset($weeks[$weekOfYear])) {
                $weeks[$weekOfYear] = 0;
            }
            $weeks[$weekOfYear] += HospitalIncome::whereDate('created_at', $date->toDateString())->sum('amount');
        }

        foreach ($weeks as $week => $weekIncome) {
            $incomeData["Week {$week}"] = $weekIncome;
            $totalIncome += $weekIncome;
        }
    }

    return view('income.index', [
        'incomeData' => $incomeData,
        'totalIncome' => $totalIncome,
        'period' => ucfirst($period),
    ]);
}*/






/*public function showIncomeReport($period = 'weekly')
{
    $incomeData = [];
    $totalIncome = 0;

    if ($period == 'weekly') {
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();

        for ($date = $startOfWeek; $date <= $endOfWeek; $date->addDay()) {
            $dayIncome = HospitalIncome::whereDate('created_at', $date->toDateString())->sum('amount');
            $incomeData[$date->format('l')] = $dayIncome;
            $totalIncome += $dayIncome;
        }
    } elseif ($period == 'monthly') {
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $weeks = [];
        for ($date = $startOfMonth; $date <= $endOfMonth; $date->addDay()) {
            $weekOfYear = $date->format('W');
            if (!isset($weeks[$weekOfYear])) {
                $weeks[$weekOfYear] = 0;
            }
            $weeks[$weekOfYear] += HospitalIncome::whereDate('created_at', $date->toDateString())->sum('amount');
        }

        foreach ($weeks as $week => $weekIncome) {
            $incomeData["Week {$week}"] = $weekIncome;
            $totalIncome += $weekIncome;
        }
    }

    return view('income.index', [
        'incomeData' => $incomeData,
        'totalIncome' => $totalIncome,
        'period' => ucfirst($period),
    ]);
}*/



    /*public function showWeeklyIncome()
    {
        $startOfWeek = now()->startOfWeek();
        $endOfWeek = now()->endOfWeek();

        $weeklyIncome = [];
        $totalIncome = 0;

        for ($date = $startOfWeek; $date <= $endOfWeek; $date->addDay()) {
            $dayIncome = HospitalIncome::whereDate('created_at', $date->toDateString())->sum('amount');
            $weeklyIncome[$date->format('l')] = $dayIncome;
            $totalIncome += $dayIncome;
        }

        return view('income.index', [
            'weeklyIncome' => $weeklyIncome,
            'totalIncome' => $totalIncome,
            'period' => 'Weekly',
        ]);
    }*/

}

