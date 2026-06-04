@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Medicine Stock</h1>
        <a href="{{ route('medicine_stock.create') }}" class="btn btn-primary mb-3">Add Medicine</a>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($medicines->isEmpty())
            <p>No medicines available.</p>
        @else
            <table class="table table-striped">
                <thead>
                <tr>
                    <th>Name</th>
                    <th>Quantity</th>
                    <th>Description</th>
                </tr>
                </thead>
                <tbody>
                @foreach($medicines as $medicine)
                    <tr>
                        <td>{{ $medicine->name }}</td>
                        <td>{{ $medicine->quantity }}</td>
                        <td>{{ $medicine->description }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection




{{--
<!-- resources/views/medicine_stock/index.blade.php -->

@extends('layouts.master')

@section('content')
    <div class="container">
        <h1>Medicine Stock</h1>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <a href="{{ route('medicine_stock.create') }}" class="btn btn-primary mb-3">Add Medicine</a>

        <table class="table">
            <thead>
            <tr>
                <th>Name</th>
                <th>Quantity</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach($medicines as $medicineStock)
                <tr>
                    <td>{{ $medicineStock->name }}</td>
                    <td>{{ $medicineStock->quantity }}</td>
                    <td>{{ $medicineStock->description }}</td>
                    <td>
                        <a href="{{ route('medicine_stock.edit', $medicineStock->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('medicine_stock.destroy', $medicineStock->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this item?');">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
--}}
