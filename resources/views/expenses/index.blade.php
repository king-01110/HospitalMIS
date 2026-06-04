@extends('layouts.master')

@section('content')
    <div class="container mt-5">
        <h2>Expenses</h2>
        <form method="POST" action="{{ route('expenses.store') }}">
            @csrf
            <div class="mb-3">
                <label for="description" class="form-label">Description:</label>
                <input type="text" id="description" name="description" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="amount" class="form-label">Amount:</label>
                <input type="number" id="amount" name="amount" class="form-control" step="0.01" required>
            </div>
            <button type="submit" class="btn btn-primary">Add Expense</button>
        </form>

        <table class="table table-bordered mt-4">
            <thead>
            <tr>
                <th>Description</th>
                <th>Amount</th>
                <th>Created At</th>
            </tr>
            </thead>
            <tbody>
            @foreach($expenses as $expense)
                <tr>
                    <td>{{ $expense->description }}</td>
                    <td>${{ number_format($expense->amount, 2) }}</td>
                    <td>{{ $expense->created_at->format('Y-m-d H:i:s') }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
