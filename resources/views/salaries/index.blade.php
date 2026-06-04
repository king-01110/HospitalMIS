@extends('layouts.master')

@section('content')
    {{--    <form action="{{ route('salaries.pay') }}" method="POST" class="mb-4">
            @csrf
            <div class="form-group col-lg-6">
                <label for="doctor_id">Doctor</label>
                <select name="doctor_id" id="doctor_id" class="form-control">
                    @foreach($doctors as $doctor)
                        <option value="{{ $doctor->id }}">{{ $doctor->firstname }} {{ $doctor->lastname }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-lg-6">
                <label for="amount">Amount</label>
                <input type="number" name="amount" id="amount" class="form-control" required>
            </div>
            <div class="form-group col-lg-6">
                <label for="bonus">Bonus</label>
                <input type="number" name="bonus" id="bonus" class="form-control">
            </div>
            <div class="form-group col-lg-6">
                <label for="date">Date</label>
                <input type="date" name="date" id="date" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary pull-right">Pay Salary</button>
        </form>--}}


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
    <hr>
        <button class="btn btn-success" onclick="downloadExcel()">Download List as Excel</button>
    <hr>

    <div class="col-xxl-12">
        <div class="card mb-3">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="departmentFilter" class="form-label">Filter by Department</label>
                        <select id="departmentFilter" class="form-control">
                            <option value="all">All Departments</option>
                            @foreach($departments as $department)
                                <option value="{{ $department->id }}">{{ $department->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="tableSearch" class="form-label">Search</label>
                        <input type="text" id="tableSearch" class="form-control" placeholder="Search in table">
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="doctorsTable">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Firstname</th>
                            <th>Lastname</th>
                            <th>Department</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Pay Date and Time</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($alldoctors as $doctor)
                            <tr data-department-id="{{ $doctor->department['id'] }}">
                                <td>{{$loop->iteration}}</td>
                                <td>{{$doctor->firstname}}</td>
                                <td>{{$doctor->lastname}}</td>
                                <td>{{$doctor->department->name}}</td>
                                <td>
                                    <span class="badge border border-danger text-success">{{ number_format($doctor->calculateMonthlySalary(), 2) }}</span>
                                </td>
                                <td>
                                    @if($doctor->hasBeenPaidThisMonth())
                                        <span class="badge border border-warning text-info">Paid</span>
                                    @else
                                        <span class="badge border border-danger text-warning">Unpaid</span>
                                    @endif
                                </td>
                                <td>
                                    @if($doctor->hasBeenPaidThisMonth())
                                        <span class="badge border border-info text-danger">{{ $doctor->payDateAndTime() }}</span>
                                    @else
                                        <span class="badge bg-secondary">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if(!$doctor->hasBeenPaidThisMonth())
                                        <form action="{{ route('salaries.pay') }}" method="POST" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="doctor_id" value="{{ $doctor->id }}">
                                            <button type="submit" class="badge border border-info text-warning">Pay Salary</button>
                                        </form>
                                    @else
                                        <span class="badge border border-info text-success" disabled>Already Paid</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script>

        document.getElementById('departmentFilter').addEventListener('change', function() {
            filterTable();
        });

        document.getElementById('tableSearch').addEventListener('input', function() {
            filterTable();
        });

        function filterTable() {
            var selectedDepartment = document.getElementById('departmentFilter').value;
            var searchQuery = document.getElementById('tableSearch').value.toLowerCase();
            var rows = document.querySelectorAll('#doctorsTable tbody tr');

            rows.forEach(row => {
                var departmentId = row.getAttribute('data-department-id');
                var rowText = row.textContent.toLowerCase();

                var matchesDepartment = selectedDepartment === 'all' || departmentId === selectedDepartment;
                var matchesSearch = rowText.includes(searchQuery);

                if (matchesDepartment && matchesSearch) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }


        document.getElementById('departmentFilter').addEventListener('change', function() {
            var selectedDepartment = this.value;
            var rows = document.querySelectorAll('#doctorsTable tbody tr');

            rows.forEach(row => {
                var departmentId = row.getAttribute('data-department-id');
                if (selectedDepartment === 'all' || departmentId === selectedDepartment) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        $(document).ready(function(){
            setTimeout(function() {
                $('.flash-message').fadeOut('slow');
            }, 6000); // 6 seconds
        });

        function downloadExcel() {
            let csvContent = 'data:text/csv;charset=utf-8,Doctor Name,Monthly Salary,Actions\n';
            @foreach($doctors as $doctor)
                csvContent += '{{ $doctor->firstname }} {{ $doctor->lastname }},{{ number_format($doctor->calculateMonthlySalary(), 2) }} ,{{ $doctor->hasBeenPaidThisMonth() ? "Paid" : "Unpaid" }}\n';
                @endforeach
            let encodedUri = encodeURI(csvContent);
            let link = document.createElement('a');
            link.setAttribute('href', encodedUri);
            link.setAttribute('download', 'doctor_salaries.csv');
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }
    </script>
@endsection

    {{--<div class="col-xxl-12">
        <div class="card mb-3">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="departmentFilter" class="form-label">Filter by Department</label>
                        <select id="departmentFilter" class="form-control">
                            <option value="all">All Departments</option>
                            @foreach($departments as $department)
                                <option value="{{ $department->id }}">{{ $department->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="doctorsTable">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Firstname</th>
                            <th>Lastname</th>
                            <th>Department</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Pay Date and Time</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($alldoctors as $doctor)
                            <tr data-department-id="{{ $doctor->department->id }}">
                                <td>{{$loop->iteration}}</td>
                                <td>{{$doctor->firstname}}</td>
                                <td>{{$doctor->lastname}}</td>
                                <td>{{$doctor->department->name}}</td>
                                <td>
                                    <span class="badge border border-danger text-success">{{ number_format($doctor->calculateMonthlySalary(), 2) }}</span>
                                </td>
                                <td>
                                    @if($doctor->hasBeenPaidThisMonth())
                                        <span class="badge border border-warning text-info">Paid</span>
                                    @else
                                        <span class="badge border border-danger text-warning">Unpaid</span>
                                    @endif
                                </td>
                                <td>
                                    @if($doctor->hasBeenPaidThisMonth())
                                        <span class="badge border border-info text-danger">{{ $doctor->payDateAndTime() }}</span>
                                    @else
                                        <span class="badge bg-secondary">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if(!$doctor->hasBeenPaidThisMonth())
                                        <form action="{{ route('salaries.pay') }}" method="POST" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="doctor_id" value="{{ $doctor->id }}">
                                            <button type="submit" class="badge border border-info text-warning">Pay Salary</button>
                                        </form>
                                    @else
                                        <span class="badge border border-info text-success" disabled>Already Paid</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>--}}




        {{-- <div class="col-xxl-12">
        <div class="card mb-3">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Firstname</th>
                            <th>Lastname</th>
                            <th>Department</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Pay Date and Time</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($alldoctors as $doctor)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{$doctor->firstname}}</td>
                                <td>{{$doctor->lastname}}</td>
                                <td>{{$doctor->department->name}}</td>
                                <td>
                                    <span class="badge border border-danger text-success">{{ number_format($doctor->calculateMonthlySalary(), 2) }}</span>
                                </td>
                                <td>
                                    @if($doctor->hasBeenPaidThisMonth())
                                        <span class="badge border border-warning text-info">Paid</span>
                                    @else
                                        <span class="badge border border-danger text-warning">Unpaid</span>
                                    @endif
                                </td>
                                <td>
                                    @if($doctor->hasBeenPaidThisMonth())
                                        <span class="badge border border-info text-danger">{{ $doctor->payDateAndTime() }}</span>
                                    @else
                                        <span class="badge bg-secondary">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if(!$doctor->hasBeenPaidThisMonth())
                                        <form action="{{ route('salaries.pay') }}" method="POST" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="doctor_id" value="{{ $doctor->id }}">
                                            <button type="submit" class="badge border border-info text-warning">Pay Salary</button>
                                        </form>
                                    @else
                                        <span class="badge border border-info text-success" disabled>Already Paid</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>--}}




    {{--   <div class="col-xxl-12">
           <div class="card mb-3">
               <div class="card-body">
                   <div class="table-responsive">
                       <table class="table table-striped table-hover">
                           <thead>
                           <tr>
                               <th>#</th>
                               <th>Firstname</th>
                               <th>Lastname</th>
                               <th>Department</th>
                               <th>Amount</th>
                               <th>Status</th>
                               <th>Actions</th>
                           </tr>
                           </thead>
                           <tbody>
                           @foreach($alldoctors as $doctor)
                               <tr>
                                   <td>{{$loop->iteration}}</td>
                                   <td>{{$doctor->firstname}}</td>
                                   <td>{{$doctor->lastname}}</td>
                                   <td>{{$doctor->department->name}}</td>
                                   <td>
                                       <span class="badge border border-danger text-success">{{ number_format($doctor->calculateMonthlySalary(), 2) }}</span>
                                   </td>
                                   <td>
                                       @if($doctor->hasBeenPaidThisMonth())
                                           <span class="badge bg-success">Paid</span>
                                       @else
                                           <span class="badge bg-warning">Unpaid</span>
                                       @endif
                                   </td>
                                   <td>
                                       @if(!$doctor->hasBeenPaidThisMonth())
                                           <form action="{{ route('salaries.pay') }}" method="POST" class="d-inline">
                                               @csrf
                                               <input type="hidden" name="doctor_id" value="{{ $doctor->id }}">
                                               <button type="submit" class="badge bg-info">Pay Salary</button>
                                           </form>
                                       @else
                                           <span class="badge bg-secondary" disabled>Already Paid</span>
                                       @endif
                                   </td>
                               </tr>
                           @endforeach
                           </tbody>
                       </table>
                   </div>
               </div>
           </div>
       </div>--}}


    <!-- Flash Message Script -->



{{--
@extends('layouts.master')

@section('content')

    <div class="container">
        <h2>Pay Doctor Salaries</h2>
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
        <form action="{{ route('salaries.pay') }}" method="POST">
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
    </div>

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>Doctor Name</th>
            <th>Monthly Salary</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach($doctors as $doctor)
            <tr>
                <td>{{ $doctor->firstname }} {{ $doctor->lastname }}</td>
                <td>{{ number_format($doctor->calculateMonthlySalary(), 2) }}</td>
                <td>
                    @if($doctor->hasBeenPaidThisMonth())
                        <button class="badge badge-primary" disabled> Paid</button>
                    @else
                        <form action="{{ route('salaries.pay') }}" method="POST">
                            @csrf
                            <input type="hidden" name="doctor_id" value="{{ $doctor->id }}">
                            <button type="submit" class="badge badge-primary">Pay Salary</button>
                        </form>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
--}}

    {{--<table class="table table-bordered col-lg-10">
        <thead>
        <tr>
            <th>Doctor Name</th>
            <th>Monthly Salary</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach($doctors as $doctor)
            <tr>
                <td>{{ $doctor->firstname }} {{ $doctor->lastname }}</td>
                <td>{{ number_format($doctor->calculateMonthlySalary(), 2) }}</td>
                <td>
                    @if($doctor->hasBeenPaidThisMonth())
                        <button class=" badge badge-primary" disabled> Paid</button>
                    @else
                        <form action="{{ route('salaries.pay') }}" method="POST">
                            @csrf
                            <input type="hidden" name="doctor_id" value="{{ $doctor->id }}">
                            <button type="submit" class="badge badge-primary">Pay Salary</button>
                        </form>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>--}}

