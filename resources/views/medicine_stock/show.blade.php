@extends('layouts.master')

@section('title', 'View Medicine')

@section('content')
    <div class="container mt-4">
        <h2>View Medicine</h2>
        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <td>{{ $medicine->id }}</td>
            </tr>
            <tr>
                <th>Name</th>
                <td>{{ $medicine->name }}</td>
            </tr>
            <tr>
                <th>Quantity</th>
                <td>{{ $medicine->quantity }}</td>
            </tr>
            <tr>
                <th>Description</th>
                <td>{{ $medicine->description }}</td>
            </tr>
        </table>
        <a href="{{ route('medicines.index') }}" class="btn btn-secondary">Back to List</a>
    </div>
@endsection
