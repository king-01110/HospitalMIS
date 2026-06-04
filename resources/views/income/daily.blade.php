@extends('layouts.master')

@section('tit',' / Daily Income Report')
@section('content')
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">{{ $dayName }} Income</h4>
                    <table class="table table-bordered">
                        <thead>
                        <tr>
                            <th>Time</th>
                            <th>Income (AFN)</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($dailyIncomes as $time => $incomes)
                            <tr>
                                <td>{{ $time }}</td>
                                <td><h5 class="text-success"></h5>{{ number_format($incomes->sum('fees') - $incomes->sum('repaid_amount'), 2) }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                        <tfoot>
                        <tr>
                            <th>Total Income</th>
                            <th>{{ number_format($totalIncome, 2) }} AFN</th>
                        </tr>
                        <tr>
                            <th>Total Repayments</th>
                            <th>{{ number_format($totalRepayments, 2) }} AFN</th>
                        </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
@endsection
