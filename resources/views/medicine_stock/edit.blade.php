<!-- resources/views/medicine_stock/edit.blade.php -->

@extends('layouts.master')

@section('content')
    <div class="container">
        <h1>Edit Medicine</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('medicine_stock.update', $medicineStock->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ $medicineStock->name }}" required>
            </div>
            <div class="form-group">
                <label for="quantity">Quantity:</label>
                <input type="number" class="form-control" id="quantity" name="quantity" value="{{ $medicineStock->quantity }}" required>
            </div>
            <div class="form-group">
                <label for="description">Description:</label>
                <textarea class="form-control" id="description" name="description">{{ $medicineStock->description }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Update Medicine</button>
        </form>
    </div>
@endsection
