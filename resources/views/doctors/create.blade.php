@extends('layouts.master')
@section('title','Add Doctor')
@section('tit','Doctor / Create')
@section('content')


    <form id="addDoctorForm" class="row form-group" method="post" action="/doctor" enctype="multipart/form-data">
        @csrf
        <div class="col-xxl-4 col-lg-6 col-sm-12 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="input-group ">
                        <span class="input-group-text border-1 border-success">Firstname</span>
                        <input type="text" name="firstname" class="@error('firstname') is-invalid @enderror form-control border-1 border-success" placeholder="Enter Firstname" value="{{ old('firstname') }}">
                    </div>
                    @error('firstname')
                    <div class="alert alert-danger">{{$message}}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="col-xxl-4 col-lg-6 col-sm-12 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="input-group">
                        <span class="input-group-text border-1 border-success">Lastname</span>
                        <input type="text" name="lastname" class="border-1 border-success @error('lastname') is-invalid @enderror form-control" placeholder="Enter Lastname" value="{{ old('lastname') }}">
                    </div>
                    @error('lastname')
                    <div class="alert alert-danger">{{$message}}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="col-xxl-4 col-lg-6 col-sm-12 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="input-group">
                        <span class="input-group-text border-1 border-success">@</span>
                        <input type="email" name="email" class="border-1 border-success @error('email') is-invalid @enderror form-control" placeholder="Enter Email" value="{{ old('email') }}">
                    </div>
                    @error('email')
                    <div class="alert alert-danger">{{$message}}</div>
                    @enderror
                </div>
            </div>
        </div>


        <div class="col-xxl-6 col-lg-6 col-sm-12 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="input-group">
                        <span class="input-group-text border-1 border-success">Permenant Address</span>
                        <input type="text" name="p_address" class="border-1 border-success @error('p_address') is-invalid @enderror form-control" placeholder="Enter Permanent Address" value="{{old('p_address')}}" >
                    </div>
                    @error('p_address')
                    <div class="alert alert-danger">{{$message}}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="col-xxl-6 col-lg-6 col-sm-12 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="input-group">
                        <span class="input-group-text border-1 border-success">Current Address</span>
                        <input type="text" name="c_address" class="border-1 border-success @error('c_address') is-invalid @enderror form-control" placeholder="Enter Current Address" value="{{old('c_address')}}">
                    </div>
                    @error('c_address')
                    <div class="alert alert-danger">{{$message}}</div>
                    @enderror
                </div>
            </div>
        </div>
        <div class="col-xxl-4 col-lg-6 col-sm-12 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="input-group">
                        <span class="input-group-text border-1 border-success">Specialization</span>
                        <input type="text" name="specification" class="border-1 border-success @error('specification') is-invalid @enderror form-control"  value="{{old('specification')}}">
                    </div>
                    @error('specification')
                    <div class="alert alert-danger">{{$message}}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="col-xxl-4 col-lg-6 col-sm-12 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="input-group ">
                        <span class="input-group-text border-1 border-success"><i class="bi bi-phone"></i></span>
                        <input type="number" name="phone" class="border-1 border-success  @error('phone') is-invalid @enderror form-control" placeholder="Enter Mobile"  value="{{old('phone')}}">
                    </div>
                    @error('phone')
                    <div class="alert alert-danger">{{$message}}</div>
                    @enderror
                    <span id="phoneError" class="text-danger"></span>
                </div>
            </div>
        </div>

        <div class="col-xxl-4 col-lg-6 col-sm-12 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="input-group">
                        <span class="input-group-text border-1 border-success">National ID</span>
                        <input type="text" name="n_id" class="border-1 border-success @error('n_id') is-invalid @enderror form-control" placeholder="Enter National ID"  value="{{old('n_id')}}">
                        <span id="n_idError" class="text-danger"></span>
                    </div>
                    @error('n_id')
                    <div class="alert alert-danger">{{$message}}</div>
                    @enderror
                </div>
            </div>
        </div>


        <div class="col-xxl-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="input-group">
                        <span class="input-group-text border-1 border-success">biography</span>
                        <textarea id="bio" name="bio" class="border-1 border-success @error('bio') is-invalid @enderror form-control" rows="3" placeholder="Enter text ..." > {{old('bio')}}</textarea>
                    </div>
                    @error('bio')
                    <div class="alert alert-danger">{{$message}}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="m-0">
                        <div class="input-group">
                            <span class="input-group-text border-1 border-success">Department</span>
                            <select class="border-1 border-success form-control @error('department_id') is-invalid @enderror" id="a5" name="department_id">
                                <option> Select Department</option>
                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}" {{$department->id == $department->id ? 'selected' : '' }}>{{ $department->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('department_id')
                        <div class="alert alert-danger">{{$message}}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-3 col-lg-3 col-sm-12 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="input-group">
                        <input class="border-1 border-success form-control @error('image') is-invalid @enderror" type="file" name="image" id="image">
                    </div>
                    @error('image')
                    <div class="alert alert-danger">{{$message}}</div>
                    @enderror
                </div>
            </div>
        </div>
        <div class="col-xxl-3 col-lg-3 col-sm-12 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="input-group">
                        <span class="input-group-text border-1 border-success">Date of Birth</span>
                        <input name="date_of_birth" class="border-1 border-success  @error('date_of_birth') is-invalid @enderror form-control" type="date" placeholder="Date of Birth" id="date_of_birth" value="{{old('date_of_birth')}}" >
                        @error('date_of_birth')
                        <div class="alert alert-danger">{{$message}}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="m-0">
                        <div class="input-group">
                            <span class="input-group-text border-1 border-success">Blood Group</span>
                            <select class="border-1 border-success form-control @error('blood_group') is-invalid @enderror" name="blood_group" id="blood_group">
                                <option value="1">A+</option>
                                <option value="2">AB+</option>
                                <option value="3">O+</option>
                                <option value="4">AB-</option>
                                <option value="5">B+</option>
                                <option value="6">A-</option>
                                <option value="7">B-</option>
                                <option value="8">O-</option>
                            </select>
                            @error('blood_group')
                            <div class="alert alert-danger">{{$message}}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input @error('gender') is-invalid @enderror" type="radio" name="gender" value="1" id="flexRadioDefault1" checked>
                        <label class="form-check-label" for="inlineRadio1">Male</label>
                        @error('gender')
                        <div class="alert alert-danger">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input @error('gender') is-invalid @enderror" type="radio" name="gender" value="0" id="flexRadioDefault2">
                        <label class="form-check-label" for="inlineRadio2">Female</label>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input @error('status') is-invalid @enderror" type="radio" value="1" name="status" id="exampleRadios1" checked>
                        <label class="form-check-label" for="inlineRadio1">Active</label>
                        @error('status')
                        <div class="alert alert-danger">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input @error('status') is-invalid @enderror" type="radio" value="0" name="status" id="exampleRadios2">
                        <label class="form-check-label" for="inlineRadio2">Inactive</label>
                        @error('status')
                        <div class="alert alert-danger">{{$message}}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-12 col-lg-12 col-sm-12 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="input-group border-1 border-success">
                        <input class="border-1 border-success form-control @error('document') is-invalid @enderror" type="file" name="document">
                        @error('document')
                        <div class="alert alert-danger">{{$message}}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-3 col-lg-6 col-sm-12 col-12 form-group">
            <button type="submit" class="btn btn-outline-success">Add Doctor</button>
            <button type="button" class="btn btn-outline-danger">Cancel</button>
        </div>
    </form>

@endsection

<script>
    document.getElementById('addDoctorForm').addEventListener('submit', function(event) {
        event.preventDefault();

        let email = document.querySelector('input[name="email"]').value;
        let phone = document.querySelector('input[name="phone"]').value;
        let n_id = document.querySelector('input[name="n_id"]').value;

        let emailError = document.getElementById('emailError');
        let phoneError = document.getElementById('phoneError');
        let n_idError = document.getElementById('n_idError');

        emailError.textContent = '';
        phoneError.textContent = '';
        n_idError.textContent = '';

        // Afghan phone number regex: should start with +93 or 0 followed by 9 digits
        let phoneRegex = /^(?:\+93|0)?[7-9][0-9]{8}$/;
        if (!phoneRegex.test(phone)) {
            phoneError.textContent = 'Invalid Afghan phone number.';
            return;
        }

        fetch('/api/validate-doctor', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ email, phone, n_id })
        })
            .then(response => response.json())
            .then(data => {
                let hasError = false;

                if (data.emailExists) {
                    emailError.textContent = 'Email is already taken.';
                    hasError = true;
                }

                if (data.phoneExists) {
                    phoneError.textContent = 'Phone number is already taken.';
                    hasError = true;
                }

                if (data.n_idExists) {
                    n_idError.textContent = 'National ID is already taken.';
                    hasError = true;
                }
                if (!hasError) {
                    // Temporarily remove the event listener to allow form submission
                    document.getElementById('addDoctorForm').removeEventListener('submit', arguments.callee);
                    document.getElementById('addDoctorForm').submit();
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
    });

</script>
