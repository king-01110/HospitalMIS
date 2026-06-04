@extends('layouts.master')

@section('content')
    <div class="container">
        <h2>Create Invoice</h2>
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('invoices.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="patient_id">Patient</label>
                <select name="patient_id" id="patient_id" class="form-control">
                    @foreach($patients as $patient)
                        <option value="{{ $patient->id }}">{{ $patient->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="medicines">Medicines</label>
                <select multiple name="medicines[]" id="medicines" class="form-control">
                    @foreach(App\Models\Medicine::all() as $medicine)
                        <option value="{{ $medicine->name }}">{{ $medicine->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Create Invoice</button>
        </form>
    </div>
@endsection
