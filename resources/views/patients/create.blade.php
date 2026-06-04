@extends('layouts.master')

@section('content')

        <h2>Register Patient</h2>
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('patients.store') }}" method="POST" class="row">
            @csrf
            <div class="col-xl-6 col-sm-6 col-lg-6 col-xl-6">
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="m-0">
                            <div class="input-group">
                                <span class="input-group-text border-1 border-success">Mr. Mrs.</span>
                                <select class=" custom-select form-control border-1 border-success @error('mr_mrs') is-invalid @enderror" name="mr_mrs">
                                    <option value="Mr.">Mr.</option>
                                    <option value="Mrs.">Mrs.</option>
                                </select>
                                @error('mr_mrs')
                                <div class="alert alert-danger">{{$message}}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-sm-6 col-lg-6 col-xl-6">
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="m-0">
                            <div class="input-group">
                                <span class="input-group-text border-1 border-success">Gender</span>
                                <select class="form-control border-1 border-success @error('gender') is-invalid @enderror" name="gender">
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                                @error('gender')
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
                            <span class="input-group-text border-1 border-success">Age</span>
                            <input type="number" name="age" id="age" class="form-control border-1 border-success" placeholder="Enter Age" required>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xxl-6 col-lg-6 col-sm-12 col-12">
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="input-group">
                            <span class="input-group-text border-1 border-success">Name</span>
                            <input type="text" name="name" id="name" class="form-control border-1 border-success" placeholder="Enter Name" required>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xxl-6 col-lg-6 col-sm-12 col-12">
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="input-group">
                            <span class="input-group-text border-1 border-success">Fee</span>
                            <input type="text" name="fees" id="name" class="form-control border-1 border-success" placeholder="Enter fees" required>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xxl-6 col-lg-6 col-sm-12 col-12">
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="input-group">
                            <span class="input-group-text border-1 border-success">Department</span>
                            <select name="department_id" id="department_id" class="form-control border-1 border-success">
                                <option value="">Select Department</option>
                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}">{{ $department->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xxl-6 col-lg-6 col-sm-12 col-12">
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="input-group">
                            <span class="input-group-text border-1 border-success">Department</span>
                            <select name="doctor_id" id="doctor_id" class="form-control border-1 border-success">
                                <option value="">Select Doctor</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xxl-6 col-lg-6 col-sm-12 col-12">
                <div class="card mb-3">
                    <div class="card-body">
                            <button type="submit" class="btn btn-outline-success">Register</button>
                            <button type="reset" class="btn btn-outline-danger">Cancel</button>
                    </div>
                </div>
            </div>
        </form>


        <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
        <script>
            $(document).ready(function() {
                $('#department_id').change(function() {
                    var departmentId = $(this).val();
                    if (departmentId) {
                        $.ajax({
                            url: '/get-doctors/' + departmentId,
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                $('#doctor_id').empty();
                                $('#doctor_id').append('<option value="">Select Doctor</option>');
                                $.each(data, function(key, value) {
                                    $('#doctor_id').append('<option value="'+ value.id +'">'+ value.firstname + ' ' + value.lastname +'</option>');
                                });
                            }
                        });
                    } else {
                        $('#doctor_id').empty();
                        $('#doctor_id').append('<option value="">Select Doctor</option>');
                    }
                });

                $('form').on('submit', function(event) {
                    var fee = parseFloat($('input[name="fees"]').val());
                    if (fee < 350) {
                        event.preventDefault();
                        alert('The fee must be at least 350 Afghani.');
                    }
                });
            });
        </script>
@endsection
