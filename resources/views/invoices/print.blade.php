@extends('layouts.master')

@section('content')
    <div class="container">
        <h2>Invoice</h2>
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Patient: {{ $patient->mr_mrs }} {{ $patient->name }}</h4>
                <h5 class="card-subtitle mb-2 text-muted">Date: {{ $invoice->created_at->format('d/m/Y') }}</h5>
                <h5 class="card-subtitle mb-2 text-muted">Doctor: {{ $doctor->firstname }} {{ $doctor->lastname }}</h5>
                <h5 class="card-subtitle mb-2 text-muted">Department: {{ $doctor->department->name }}</h5>

                <div class="mt-4">
                    <h5>Medicines</h5>
                    <ul>
                        @foreach($medicines as $medicine)
                            <li>{{ $medicine }} - ${{ App\Models\Medicine::where('name', $medicine)->first()->price }}</li>
                        @endforeach
                    </ul>
                </div>

                <div class="mt-4">
                    <h5>Total: ${{ $invoice->total }}</h5>
                </div>

                <div class="mt-4">
                    <button class="btn btn-primary" onclick="window.print()">Print Invoice</button>
                </div>
            </div>
        </div>
    </div>
@endsection
