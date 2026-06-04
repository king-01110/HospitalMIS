@extends('layouts.master')

@section('title', 'Yearly Income Report')

@section('content')
    <div class="card">
        <div class="card-body  border-1 border-success">
            <h4 class="card-title">{{ $currentYear }} Yearly Income Report</h4>
            <div class="row">
                @foreach ($monthlyIncomes as $month => $data)
                    <div class="col-md-3">
                        <div class="card mb-3">
                            <div class="card-body">
                                <h5 class="card-title">{{ $data['month_name'] }}</h5>
                                <p class="card-text">Income: {{ number_format($data['income'], 2) }} AFN</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-4">
                <h5>Total Yearly Income: {{ number_format($totalIncome, 2) }} AFN</h5>
            </div>
        </div>
    </div>
@endsection
