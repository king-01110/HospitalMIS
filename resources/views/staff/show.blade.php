@extends('layouts.master')

@section('title', 'Staff Details')

@section('content')
    <section class="content-header">
        <div class="header-icon">
            <i class="pe-7s-note2"></i>
        </div>
        <div class="header-title">
            <h1>Staff Details</h1>
            <small>Staff Profile</small>
            <ol class="breadcrumb hidden-xs">
                <li><a href="{{ route('home') }}"><i class="pe-7s-home"></i> Home</a></li>
                <li class="active">Staff Details</li>
            </ol>
        </div>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h3>Staff Information</h3>
                    </div>
                    <div class="card-body">
                        <p><strong>Name:</strong> {{ $staff->firstname }} {{ $staff->lastname }}</p>
                        <p><strong>Email:</strong> {{ $staff->email }}</p>
                        <p><strong>Role:</strong> {{ ucfirst($staff->role) }}</p>
                        <p><strong>Department:</strong> {{ $staff->department->name }}</p>
                        <p><strong>Phone:</strong> {{ $staff->phone }}</p>

                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection
{{--<div class="col-md-8">
    <div class="card">
        <div class="card-header">
            <h3>Salaries</h3>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                <tr>
                    <th>Amount</th>
                    <th>Paid At</th>
                </tr>
                </thead>
                <tbody>
                @foreach($staff->staffSalaries as $salary)
                    <tr>
                        <td>{{ number_format($salary->amount, 2) }} AFN</td>
                        <td>{{ $salary->paid_at->format('d M, Y') }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header">
            <h3>Pay Salary</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('staff.paySalary', $staff->id) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="amount">Salary Amount</label>
                    <input type="number" class="form-control" id="amount" name="amount" required>
                </div>
                <div class="form-group">
                    <label for="paid_at">Paid At</label>
                    <input type="date" class="form-control" id="paid_at" name="paid_at" required>
                </div>
                <button type="submit" class="btn btn-primary">Pay Salary</button>
            </form>
        </div>
    </div>
</div>--}}
