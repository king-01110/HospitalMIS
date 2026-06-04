
@extends('layouts.master')

@section('title', 'Print Staff Card')

@section('content')
    <div class="container">
        <div class="card">
            <div class="card-body text-center">
                <img src="{{ asset('storage/' . $staff->image) }}" width="150" height="150" alt="Staff Image" class="rounded-circle img-thumbnail mb-3">
                <h2>{{ $staff->firstname }} {{ $staff->lastname }}</h2>
                <p><strong>{{ ucfirst($staff->role) }}</strong></p>
                <p><strong>Department:</strong> {{ $staff->department->name }}</p>
                <p><strong>Specialist:</strong> {{ $staff->specification }}</p>
                <p><strong>Email:</strong> {{ $staff->email }}</p>
                <p><strong>Phone:</strong> {{ $staff->phone }}</p>
                <p><strong>Address:</strong> {{ $staff->c_address }}</p>
            </div>
        </div>
    </div>
@endsection
