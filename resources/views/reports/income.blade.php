
@extends('layouts.master')

@section('content')
    <div class="container">
        <h2>{{ $period }} Income Report</h2>

        <div class="card">
            <div class="card-body">
                <h4 class="card-title">{{ $period }} Income</h4>

                <table class="table table-bordered">
                    <thead>
                    <tr>
                        <th>{{ $period == 'Weekly' ? 'Day' : 'Week' }}</th>
                        <th>Income (AFN)</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($incomeData as $key => $income)
                        <tr>
                            <td>{{ $key }}</td>
                            <td>{{ number_format($income, 2) }} افغانی</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

                <h5>Total {{ $period }} Income: {{ number_format($totalIncome, 2) }} افغانی</h5>
            </div>
        </div>
    </div>
@endsection



{{--
@extends('layouts.master')

@section('content')
    <div class="container">
        <h2>{{ $period }} Income Report</h2>

        <div class="card">
            <div class="card-body">
                <h4 class="card-title">{{ $period }} Income</h4>

                <table class="table table-bordered">
                    <thead>
                    <tr>
                        <th>{{ $period == 'Weekly' ? 'Day' : 'Week' }}</th>
                        <th>Income (AFN)</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($incomeData as $key => $income)
                        <tr>
                            <td>{{ $key }}</td>
                            <td>{{ number_format($income, 2) }} افغانی</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

                <h5>Total {{ $period }} Income: {{ number_format($totalIncome, 2) }} افغانی</h5>
            </div>
        </div>
    </div>
@endsection
--}}




{{--

@extends('layouts.master')

@section('content')
    <div class="container-center">

        <h2 class="color-yellow">{{ $period }} Income Report</h2>
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">{{ $period }} Income</h3>
                <h2 class="color-green">Total Income: {{ number_format($income, 2) }} AF</h2>
            </div>
        </div>
    </div>
@endsection
--}}
