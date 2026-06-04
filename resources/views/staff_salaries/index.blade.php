@extends('layouts.master')

@section('content')
    <div class="container mt-5">
        <h2>Staff Salaries</h2>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <table class="table table-bordered mt-3">
            <thead>
            <tr>
                <th>Name</th>
                <th>Department</th>
                <th>Role</th>
                <th>Date Paid</th>
                <th>Amount</th>
                <th>Status</th>
            </tr>
            </thead>
            <tbody>
            @foreach($salaries as $salary)
                <tr>
                    <td>{{ $salary->staff->firstname }} {{ $salary->staff->lastname }}</td>
                    <td>{{ $salary->staff->department->name }}</td>
                    <td>{{ ucfirst($salary->staff->role) }}</td>
                    <td>{{ $salary->paid_at }}</td>
                    <td>{{ number_format($salary->amount, 2) }}</td>
                    <td>Paid</td>
                </tr>
            @endforeach
            @foreach($staffWithoutSalary as $staff)
                <tr>
                    <td>{{ $staff->firstname }} {{ $staff->lastname }}</td>
                    <td>{{ $staff->department->name }}</td>
                    <td>{{ ucfirst($staff->role) }}</td>
                    <td>-</td>
                    <td>-</td>
                    <td>Not Paid</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection




{{--
@extends('layouts.master')

@section('content')
    <div class="container mt-5">
        <h2>Staff Salaries</h2>
        <a href="{{ route('staff-salary.create') }}" class="btn btn-primary mb-3">Pay Salary</a>
        <table class="table table-bordered">
            <thead>
            <tr>
                <th>Staff Name</th>
                <th>Department</th>
                <th>Role</th>
                <th>Gross Amount</th>
                <th>Tax</th>
                <th>Net Amount</th>
                <th>Paid At</th>
                <th>Status</th>
            </tr>
            </thead>
            <tbody>
            @foreach($salaries as $salary)
                <tr>
                    <td>{{ $salary->staff->firstname }} {{ $salary->staff->lastname }}</td>
                    <td>{{ $salary->staff->department->name }}</td>
                    <td>{{ $salary->staff->role }}</td>
                    <td>{{ $salary->amount + $this->calculateTax($salary->amount) }}</td>
                    <td>{{ $this->calculateTax($salary->amount) }}</td>
                    <td>{{ $salary->amount }}</td>
                    <td>{{ $salary->paid_at }}</td>
                    <td>Paid</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
--}}
