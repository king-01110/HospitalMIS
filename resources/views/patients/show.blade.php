@extends('layouts.master')

@section('tit', 'Patient / View')
@section('content')
    <div class="card">
        <div class="card-header">
            <h4>Patient Details</h4>
        </div>
        <div class="card-body">
            <h5>Name: {{ $patient->name }}</h5>
            <p>Age: {{ $patient->age }}</p>
            <p>Gender: {{ $patient->gender }}</p>
            <p>Turn Number: {{ $patient->turn_number }}</p>
            <p>Fees: {{ $patient->fees }}</p>
            <p>Is Repaid: {{ $patient->is_repaid ? 'Yes' : 'No' }}</p>

            <hr>

            <h5>Visits to Hospital</h5>
            @if ($appointments->isEmpty())
                <p>No Appointment record.</p>
            @else
                <ul>
                    @foreach ($appointments as $appointment)
                        <li>
                            <strong>Visit Time:</strong> {{ $appointment->created_at->format('Y-m-d H:i:s') }}<br>
                            <strong>Doctor:</strong> {{ $appointment->doctor->firstname ?? 'N/A' }} {{ $appointment->doctor->lastname ?? '' }}<br>
                            <strong>Fees:</strong> {{ $appointment->fees }} AFN
                        </li>
                        <hr>
                    @endforeach
                </ul>
            @endif

            <hr>

            <h5>Prescriptions</h5>
            @if ($patient->prescriptions->isEmpty())
                <p>No Prescriptions found.</p>
            @else
                <ul>
                    @foreach ($patient->prescriptions as $prescription)
                        <li>
                            <strong>Prescription Date:</strong> {{ $prescription->created_at->format('Y-m-d H:i:s') }}<br>
                            <strong>Doctor:</strong> {{ $prescription->doctor->firstname ?? 'N/A' }} {{ $prescription->doctor->lastname ?? '' }}<br>
                            <strong>Medicines:</strong> {{ $prescription->medicines }}
                        </li>
                        <hr>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
@endsection
