@extends('layouts.master')

@section('content')

    <style>
        .patient-card {
            width: 300px;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 10px;
            background-color: #f9f9f9;
            margin: 20px auto;
        }

        .patient-card-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .patient-card-body {
            font-size: 16px;
        }

        .patient-card-footer {
            text-align: center;
            margin-top: 20px;
        }
    </style>

    <div class="patient-card">
        <div class="patient-card-header">
            <h2>Patient Details</h2>
        </div>
        <div class="patient-card-body">
            <p><strong>Name:</strong> {{ $patient->title }} {{ $patient->name }}</p>
            <p><strong>Age:</strong> {{ $patient->age }}</p>
            <p><strong>Gender:</strong> {{ $patient->gender == 'Male' ? 'Male' : 'Female' }}</p>
            <p><strong>Doctor:</strong> {{ $patient->doctor->firstname }} {{ $patient->doctor->lastname }}</p>
            <p><strong>Turn Number:</strong> {{ $patient->turn_number }}</p>
            <p><strong>Fees:</strong> ${{ number_format($patient->fees, 2) }}</p>
        </div>
        <div class="patient-card-footer no-print">
            <button class="btn btn-primary" onclick="window.print()">Print</button>
        </div>
    </div>

@endsection
