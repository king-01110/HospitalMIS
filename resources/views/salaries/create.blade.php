{{--
@extends('layouts.master')

@section('content')
    <div class="container">
        <h2>Doctor Salaries</h2>

        @if(session('success'))
            <div class="alert alert-success flash-message">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger flash-message">
                {{ session('error') }}
            </div>
    @endif

    <!-- Pay Salary Form -->
        <form action="{{ route('salaries.pay') }}" method="POST" class="mb-4">
            @csrf
            <div class="form-group">
                <label for="doctor_id">Doctor</label>
                <select name="doctor_id" id="doctor_id" class="form-control">
                    @foreach($doctors as $doctor)
                        <option value="{{ $doctor->id }}">{{ $doctor->firstname }} {{ $doctor->lastname }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="amount">Amount</label>
                <input type="number" name="amount" id="amount" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="bonus">Bonus</label>
                <input type="number" name="bonus" id="bonus" class="form-control">
            </div>
            <div class="form-group">
                <label for="date">Date</label>
                <input type="date" name="date" id="date" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Pay Salary</button>
        </form>

        <!-- Doctor Salaries Table -->

    </div>

    <!-- Flash Message Script -->
    <script>
        $(document).ready(function(){
            setTimeout(function() {
                $('.flash-message').fadeOut('slow');
            }, 6000); // 6 seconds
        });


    </script>
@endsection


--}}





@extends('layouts.master')
@section('content')

    <div class="container">
        <h4 class="text-start">Pay Salary to Doctor</h4>
        @if(session('success'))
            <div class="alert alert-success flash-message">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger flash-message">
                {{ session('error') }}
            </div>
        @endif
        <form action="{{ route('salaries.pay') }}" method="POST" class="form-control-sm row">
            @csrf
            <div class="col-xl-6 col-sm-6 col-12">
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="m-0">
                            <div class="input-group">
                                <span class="input-group-text">Doctor Name</span>
                                <select name="doctor_id" id="doctor_id" class="form-control">
                                    @foreach($doctors as $doctor)
                                        <option value="{{ $doctor->id }}">{{ $doctor->firstname }} {{ $doctor->lastname }}</option>
                                    @endforeach
                                </select>
                                @error('doctor_id')
                                <div class="alert alert-danger">{{$message}}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xxl-6 col-lg-6 col-sm-12 col-12">
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="input-group">
                            <span class="input-group-text">Amount</span>
                            <input name="amount" class=" @error('amount') is-invalid @enderror form-control" type="text" placeholder="place Enter amount" >
                            @error('amount')
                            <div class="alert alert-danger">{{$message}}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xxl-6 col-lg-6 col-sm-12 col-12">
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="input-group">
                            <span class="input-group-text">Bonus</span>
                            <input name="bonus" class=" @error('bonus') is-invalid @enderror form-control" type="number" placeholder="place Enter bonus" >
                            @error('bonus')
                            <div class="alert alert-danger">{{$message}}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xxl-6 col-lg-6 col-sm-12 col-12">
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="input-group">
                            <span class="input-group-text">Pay Date</span>
                            <input name="date" class=" @error('date') is-invalid @enderror form-control" type="date" >
                            @error('date')
                            <div class="alert alert-danger">{{$message}}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xxl-6 col-lg-6 col-sm-12 col-12">
                <div class="card mb-3">
                    <div class="card-body">
                        <button type="submit" class="btn btn-outline-info">Pay Salary</button>
                        <button type="reset" class="btn btn-outline-danger">Cancel</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

