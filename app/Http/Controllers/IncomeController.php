<?php
namespace App\Http\Controllers;

use App\Models\HospitalIncome;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Patient;
use Illuminate\Support\Facades\DB;

class IncomeController extends Controller
{

    public function dailyIncomeReport()
    {
        $incomes = DB::table('patients')
            ->whereDate('created_at', Carbon::today())
            ->select('created_at', 'fees', 'is_repaid', 'repaid_amount')
            ->get();

        $dailyIncomes = $incomes->groupBy(function ($income) {
            return Carbon::parse($income->created_at)->format('H:i:s');
        });

        $totalIncome = $incomes->sum(function ($income) {
            return $income->is_repaid ? 0 : $income->fees;
        });

        $totalRepayments = $incomes->sum('repaid_amount');

        $dayName = Carbon::now()->format('l'); // Get the name of the day

        return view('income.daily', compact('dailyIncomes', 'totalIncome', 'totalRepayments', 'dayName'));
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



    public function monthlyIncomeReport()
    {
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        $incomes = DB::table('patients')
            ->whereMonth('created_at', $currentMonth)
            ->whereYear('created_at', $currentYear)
            ->select('created_at', 'fees')
            ->get();

        // Initialize daily incomes with 0
        $dailyIncomes = [];

        for ($day = 1; $day <= Carbon::now()->daysInMonth; $day++) {
            $date = Carbon::createFromDate($currentYear, $currentMonth, $day);
            $dailyIncomes[$day] = [
                'income' => 0,
                'day_name' => $date->format('l')
            ];
        }

        foreach ($incomes as $income) {
            $day = Carbon::parse($income->created_at)->day;
            $dailyIncomes[$day]['income'] += $income->fees;
        }

        $totalIncome = array_sum(array_column($dailyIncomes, 'income'));
        $monthName = Carbon::now()->format('F, Y'); // Get the name of the month and year

        return view('income.monthly', compact('dailyIncomes', 'totalIncome', 'monthName'));
    }

    public function threeMonthlyIncomeReport()
    {
        // Get today's date
        $today = Carbon::today();

        // Calculate the start date for three months ago
        $startDate = $today->copy()->subMonths(3)->startOfMonth();
        $endDate = $today->copy()->endOfMonth();

        // Initialize an array to store monthly income data
        $monthlyIncomes = [];

        // Loop through each month
        for ($date = $startDate; $date->lte($endDate); $date->addMonth()) {
            // Get the month and year
            $monthName = $date->format('F Y');
            $startOfMonth = $date->startOfMonth()->format('Y-m-d');
            $endOfMonth = $date->endOfMonth()->format('Y-m-d');

            // Fetch daily income for the month
            $dailyIncomes = DB::table('incomes')
                ->whereBetween('date', [$startOfMonth, $endOfMonth])
                ->select(DB::raw('DAY(date) as day'), DB::raw('SUM(amount) as income'))
                ->groupBy('day')
                ->orderBy('day')
                ->get()
                ->keyBy('day');

            // Calculate total income for the month
            $totalIncome = $dailyIncomes->sum('income');

            // Format the daily income data
            $formattedDailyIncomes = [];
            foreach ($dailyIncomes as $data) {
                $formattedDailyIncomes[$data->day] = [
                    'day_name' => Carbon::create()->day($data->day)->format('l'),
                    'income' => $data->income,
                ];
            }

            // Add to the results array
            $monthlyIncomes[$monthName] = [
                'dailyIncomes' => $formattedDailyIncomes,
                'totalIncome' => $totalIncome,
            ];
        }

        // Pass the data to the view
        return view('reports.three_monthly_income', ['monthlyIncomes' => $monthlyIncomes]);
    }

    public function yearlyIncomeReport()
    {
        $currentYear = Carbon::now()->year;

        // Query to get income grouped by month for the current year
        $incomes = DB::table('patients')
            ->whereYear('created_at', $currentYear)
            ->select(
                DB::raw('strftime("%m", created_at) as month'),
                DB::raw('SUM(fees) as total_income')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Initialize monthly incomes with 0
        $monthlyIncomes = [];

        for ($month = 1; $month <= 12; $month++) {
            $monthlyIncomes[$month] = [
                'income' => 0,
                'month_name' => Carbon::createFromDate($currentYear, $month, 1)->format('F')
            ];
        }

        foreach ($incomes as $income) {
            $monthNumber = (int) $income->month;
            $monthlyIncomes[$monthNumber]['income'] = $income->total_income;
        }

        $totalIncome = array_sum(array_column($monthlyIncomes, 'income'));

        return view('income.yearly', compact('monthlyIncomes', 'totalIncome', 'currentYear'));
    }



/*    public function yearlyIncomeReport()
    {
        // Get the current year
        $year = Carbon::now()->year;

        // Query to get the total income for each month of the specified year
        $monthlyIncomes = DB::table('income')
            ->select(
                DB::raw("strftime('%m', received_at) as month"),
                DB::raw('SUM(amount) as total_income')
            )
            ->where(DB::raw("strftime('%Y', received_at)"), $year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Convert the data to a format suitable for display
        $incomeData = [];
        $totalYearlyIncome = 0;

        // Fill in the income data with months having 0 income as well
        for ($i = 1; $i <= 12; $i++) {
            $incomeData[$i] = [
                'month_name' => Carbon::create()->month($i)->format('F'),
                'income' => 0
            ];
        }

        foreach ($monthlyIncomes as $income) {
            $monthNumber = (int) $income->month;
            $incomeData[$monthNumber]['income'] = $income->total_income;
            $totalYearlyIncome += $income->total_income;
        }

        // Sort data by month number
        ksort($incomeData);

        return view('income.yearly', [
            'incomeData' => $incomeData,
            'totalYearlyIncome' => $totalYearlyIncome,
            'year' => $year
        ]);
    }*/

}
