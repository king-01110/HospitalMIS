<!-- resources/views/medicine_stock/create.blade.php -->

@extends('layouts.master')

@section('content')
    <div class="container">
        <h1>Add Medicine</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('medicine_stock.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="quantity">Quantity:</label>
                <input type="number" class="form-control" id="quantity" name="quantity" required>
            </div>
            <div class="form-group">
                <label for="description">Description:</label>
                <textarea class="form-control" id="description" name="description"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Add Medicine</button>
        </form>
    </div>

    <hr>

    <div class="container">
        <h1>Medicine Stock</h1>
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
