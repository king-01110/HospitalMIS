@extends('layouts.master')

@section('title','Add Appointment')
@section('tit','Appointment / Add')
@section('content')

    <div class="container border-1 border-danger">
        <h2>Create Appointment</h2>
        <form action="{{ route('appointments.store') }}" method="POST" class="row">
            @csrf

            <div class="col-xl-6 col-sm-6 col-lg-6 col-xl-6">
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="m-0">
                            <div class="input-group">
                                <span class="input-group-text border-danger">Patient Name</span>
                                <select class=" custom-select form-control  border-danger @error('patient_id') is-invalid @enderror" name="patient_id">
                                    <option >Choose Patient</option>
                                    @foreach($patients as $patient)
                                        <option value="{{ $patient->id }}">{{ $patient->name }}  </option>
                                    @endforeach
                                </select>
                                @error('patient_id')
                                <div class="alert alert-danger">{{$message}}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-sm-6 col-12">
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="m-0">
                            <div class="input-group">
                                <span class="input-group-text border-1 border-danger">Doctor Name</span>
                                <select class="select2-selection__placeholder border-1 border-danger form-control  @error('doctor_id') is-invalid @enderror" name="doctor_id">
                                    @foreach($doctors as $doctor)
                                        <option value="{{ $doctor->id }}">{{ $doctor->firstname }} {{ $doctor->lastname }}</option>
                                    @endforeach
                                </select>
                                @error('patient_id')
                                <div class="alert alert-danger">{{$message}}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xxl-6 col-lg-6 col-sm-12 col-12">
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="input-group">
                            <span class="input-group-text border-1 border-danger">Appointment Time</span>
                            <input type="datetime-local" name="appointment_time" id="appointment_time" class="form-control border-1 border-danger" required>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xxl-6 col-lg-6 col-sm-12 col-12">
                <div class="card mb-3">
                    <div class="card-body">

                            <button type="submit" class="btn btn-outline-info">Create Appointment</button>
                            <button type="Reset" class="btn btn-outline-danger">Cancel Appointment</button>

                    </div>
                </div>
            </div>



        </form>
    </div>

    <script>
        $(document).ready(function(){
            setTimeout(function() {
                $('.flash-message').fadeOut('slow');
            }, 6000); // 6 seconds
        });
    </script>

@endsection
