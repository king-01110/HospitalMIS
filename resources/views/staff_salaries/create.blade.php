@extends('layouts.master')

@section('title','Staff Pay')
@section('tit','Staff / Pay')
@section('content')
    <div class="container mt-5">
        <h2>Pay Staff Salary</h2>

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

        <form action="{{ route('staff-salary.pay') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="staff_id">Staff</label>
                <select name="staff_id" id="staff_id" class="form-control" required>
                    <option value="">Select Staff</option>
                    @foreach($staffWithoutSalary as $staff)
                        <option value="{{ $staff->id }}">{{ $staff->firstname }} {{ $staff->lastname }} - {{ $staff->role }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="amount">Amount</label>
                <input type="number" name="amount" id="amount" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="paid_at">Paid Date</label>
                <input type="date" name="paid_at" id="paid_at" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary">Pay Salary</button>
        </form>
    </div>
@endsection
