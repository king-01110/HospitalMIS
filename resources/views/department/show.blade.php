@extends('layouts.master')

@section('title','Department')
@section('tit',' / Department / Show')
@section('content')

    <div class="container-fluid" style="margin-top: 50px">
        <div class="row">
            <div class="col-sm-12">
                <div class="panel panel-bd lobidrag">
                    <div class="panel-heading">
                        <h3 class="panel-title">Department Details</h3>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Department Name:</strong> {{ $department->name }}</p>
                                <p><strong>Description:</strong> {{ $department->description }}</p>
                                <!-- Add more details as needed -->

                                <hr>

                                <h4>Doctors in this Department:</h4>
                                <ul>
                                    @foreach($department->doctors as $doctor)
                                        <li>{{ $doctor->name }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <a href="{{ route('d_l') }}" class="btn btn-primary">Back to Departments</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
