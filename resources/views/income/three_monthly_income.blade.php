@extends('layouts.master')

@section('tit', ' / Three-Monthly Income Report')
@section('content')
    <div class="container mt-5">
        @foreach($monthlyIncomes as $monthName => $data)
            <div class="card mb-4">
                <div class="card-body">
                    <h4 class="card-title">{{ $monthName }} Income</h4>
                    <table class="table table-bordered">
                        <thead>
                        <tr>
                            <th>Day</th>
                            <th>Income (AFN)</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($data['dailyIncomes'] as $day => $info)
                            <tr>
                                <td>Day: {{ $day }} - {{ $info['day_name'] }}</td>
                                <td>{{ number_format($info['income'], 2) }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                        <tfoot>
                        <tr>
                            <th>Total Income</th>
                            <th>{{ number_format($data['totalIncome'], 2) }} AFN</th>
                        </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        @endforeach
    </div>
@endsection
