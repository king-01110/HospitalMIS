@extends('layouts.master')

@section('content')


    <div class="container-fluid">
        <h2>Edit Patient</h2>
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('patients.update', $patient->id) }}" method="POST" class="form-group row">
            @csrf
            @method('PATCH')
            <div class="form-group col-md-3">
                <label for="mr_mrs">Mr./Mrs.</label>
                <select name="mr_mrs" id="mr_mrs" class="form-control">
                    <option value="Mr." {{ $patient->mr_mrs == 'Mr.' ? 'selected' : '' }}>Mr.</option>
                    <option value="Mrs." {{ $patient->mr_mrs == 'Mrs.' ? 'selected' : '' }}>Mrs.</option>
                </select>
            </div>
            <div class="form-group col-4">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ $patient->name }}">
            </div>
            <div class="form-group col-2">
                <label for="age">Age</label>
                <input type="number" name="age" id="age" class="form-control" value="{{ $patient->age }}">
            </div>
            <div class="form-group col-md-2">
                <label for="gender">Gender</label>
                <select name="gender" id="gender" class="form-control">
                    <option value="Male" {{ $patient->gender == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ $patient->gender == 'Female' ? 'selected' : '' }}>Female</option>
                </select>
            </div>
            <div class="form-group col-6">
                <label for="fees">Fees</label>
                <input type="text" name="fees" id="fees" class="form-control" value="{{ $patient->fees }}">
            </div>
            <div class="form-group col-6">
                <label for="doctor_id">Doctor</label>
                <select name="doctor_id" id="doctor_id" class="form-control">
                    @foreach($doctors as $doctor)
                        <option value="{{ $doctor->id }}" {{ $patient->doctor_id == $doctor->id ? 'selected' : '' }}>
                            {{ $doctor->firstname }} {{ $doctor->lastname }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-3 pull-right">

                <button type="submit" class="btn btn-primary ">Update</button>
            </div>
        </form>
    </div>

@endsection
