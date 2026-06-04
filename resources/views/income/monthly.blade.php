@extends('layouts.master')

@section('tit', ' / Monthly Income Report')
@section('content')
    <div class="card">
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
                @foreach($dailyIncomes as $day => $data)
                    <tr>
                        <td>Day: {{ $day }} - {{ $data['day_name'] }}</td>
                        <td>{{ number_format($data['income'], 2) }}</td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot>
                <tr>
                    <th>Total Income</th>
                    <th>{{ number_format($totalIncome, 2) }} AFN</th>
                </tr>
                </tfoot>
            </table>
        </div>
    </div>
@endsection

{{--
@extends('layouts.master')

@section('tit',' /monthly Income Report')
@section('content')
            <div class="card">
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
                        @foreach($dailyIncomes as $day => $data)
                            <tr>
                                <td>Day: {{ $day }} - {{ $data['day_name'] }}</td>
                                <td>{{ number_format($data['income'], 2) }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                        <tfoot>
                        <tr>
                            <th>Total Income</th>
                            <th>{{ number_format($totalIncome, 2) }} AFN</th>
                        </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
@endsection
--}}
