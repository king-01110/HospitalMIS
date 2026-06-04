<?php



// app/Http/Controllers/ReportController.php

namespace App\Http\Controllers;

use App\Models\HospitalIncome;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReportController extends Controller
{
    public function dailyIncome()
    {
        $income = Patient::getDailyIncome();
        return view('reports.income', compact('income'))->with('period', 'Daily');
    }

    public function weeklyIncome()
    {
        $income = Patient::getWeeklyIncome();
        return view('reports.income', compact('income'))->with('period', 'Weekly');
    }

    public function monthlyIncome()
    {
        $income = Patient::getMonthlyIncome();
        return view('reports.income', compact('income'))->with('period', 'Monthly');
    }

    public function yearlyIncome()
    {
        $income = Patient::getYearlyIncome();
        return view('reports.income', compact('income'))->with('period', 'Yearly');
    }


}



/*
namespace App\Http\Controllers;

    use Illuminate\Http\Request;
    use App\Models\Income;
    use App\Models\Expense;
    use Carbon\Carbon;

class ReportController extends Controller
{
    public function index()
    {
        $dailyReports = $this->generateReport('daily');
        $weeklyReports = $this->generateReport('weekly');
        $monthlyReports = $this->generateReport('monthly');
        $yearlyReports = $this->generateReport('yearly');

        return view('reports.index', compact('dailyReports', 'weeklyReports', 'monthlyReports', 'yearlyReports'));
    }

    private function generateReport($period)
    {
        switch ($period) {

            case 'daily':
                $start = Carbon::today();
                break;
            case 'weekly':
                $start = Carbon::now()->startOfWeek();
                break;
            case 'monthly':
                $start = Carbon::now()->startOfMonth();
                break;
            case 'yearly':
                $start = Carbon::now()->startOfYear();
                break;
            default:
                $start = Carbon::today();
                break;
        }
        $end = Carbon::now();

        $income = Income::whereBetween('created_at', [$start, $end])->sum('amount');
        $expenses = Expense::whereBetween('created_at', [$start, $end])->sum('amount');
        $profit = $income - $expenses;

        return compact('income', 'expenses', 'profit');
    }
}






*/
