@extends('layouts.master')
@section('title', 'Weekly Income Report')
@section('tit',' /Weekly Income Report')
@section('content')
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Weekly Income</h4>
                    <table class="table table-bordered table-hover">
                        <thead>
                        <tr>
                            <th>Day</th>
                            <th>Income (AFN)</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($weeklyIncome as $day => $income)
                            <tr>
                                <td>{{ $day }}</td>
                                <td>{{ number_format($income, 2) }}</td>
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
