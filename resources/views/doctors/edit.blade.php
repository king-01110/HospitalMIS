@extends('layouts.master')

@section('title','Edit Doctor')

@section('tit','Doctor / Edit')

@section('content')
    <form id="addDoctorForm" class="row form-group" method="post" action="/doctor/{{$doctor->id}}" enctype="multipart/form-data">
        @csrf
         @method('Patch')
        <div class="col-xxl-4 col-lg-6 col-sm-12 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="input-group">
                        <span class="input-group-text border-success ">Firstname</span>
                        <input type="te xt" name="firstname" class="@error('firstname') is-invalid @enderror border-success form-control" placeholder="Enter Firstname" required value="{{ old('firstname', $doctor->firstname) }}">
                        @error('firstname')
                        <div class="alert alert-danger">{{$message}}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xxl-4 col-lg-6 col-sm-12 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="input-group">
                        <span class="input-group-text border-success">Lastname</span>
                        <input type="te xt" name="lastname" class="@error('lastname') is-invalid @enderror border-success form-control" placeholder="Enter Lastname" required value="{{ old('lastname', $doctor->lastname) }}">
                        @error('lastname')
                        <div class="alert alert-danger">{{$message}}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xxl-4 col-lg-6 col-sm-12 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="input-group">
                        <span class="input-group-text border-success">@</span>
                        <input type="em ail" name="email" class="@error('email') is-invalid @enderror border-success form-control" placeholder="Enter Email" required  value="{{ old('email', $doctor->email) }}">
                        @error('email')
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
                        <span class="input-group-text border-success">Permenant Address</span>
                        <input type="te xt" name="p_address" class="@error('p_address') is-invalid @enderror border-success form-control" placeholder="Enter Permanent Address" required value="{{old('p_address', $doctor->p_address)}}">
                        @error('p_address')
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
                        <span class="input-group-text border-success">Current Address</span>
                        <input type="te xt" name="c_address" class="@error('c_address') is-invalid @enderror border-success form-control" placeholder="Enter Current Address" required value="{{old('c_address', $doctor->c_address)}}">
                        @error('c_address')
                        <div class="alert alert-danger">{{$message}}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-4 col-lg-6 col-sm-12 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="input-group">
                        <span class="input-group-text border-success">Specialization</span>
                        <input type="te xt" name="specification" class="@error('specification') is-invalid @enderror border-success form-control" required  value="{{old('specification', $doctor->specification)}}">
                        @error('specification')
                        <div class="alert alert-danger">{{$message}}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xxl-4 col-lg-6 col-sm-12 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="input-group">
                        <span class="input-group-text border-success">Phone</span>
                        <input type="nu mber" name="phone" class="@error('phone') is-invalid @enderror border-success form-control" placeholder="Enter Mobile" required value="{{old('phone', $doctor->phone)}}">
                        @error('phone')
                        <div class="alert alert-danger">{{$message}}</div>
                        @enderror
                        <span id="phoneError" class="text-danger"></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xxl-4 col-lg-6 col-sm-12 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="input-group">
                        <span class="input-group-text border-success">National ID</span>
                        <input type="te xt" name="n_id" class="@error('n_id') is-invalid @enderror border-success form-control" placeholder="Enter National ID" required value="{{old('n_id', $doctor->n_id)}}">
                        @error('n_id')
                        <div class="alert alert-danger">{{$message}}</div>
                        @enderror
                        <span id="n_idError" class="text-danger"></span>
                    </div>
                </div>
            </div>
        </div>


        <div class="col-xxl-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="input-group">
                        <span class="input-group-text border-success">biography</span>
                        <textarea id="b io" name="bio" class="@error('bio') is-invalid @enderror border-success form-control" rows="3" placeholder="Enter text ...">
                             {{old('bio', $doctor->bio)}}
                        </textarea>
                        @error('bio')
                        <div class="alert alert-danger">{{$message}}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xxl-4 col-lg-4 col-sm-12 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="input-group">
                        <span class="input-group-text border-success">Date of Birth</span>
                        <input name="da te_of_birth" class=" @error('date_of_birth') is-invalid @enderror border-success form-control" type="date" placeholder="Date of Birth" id="date_of_birth"  value="{{old('date_of_birth', $doctor->date_of_birth)}}">
                        @error('date_of_birth')
                        <div class="alert alert-danger">{{$message}}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>


        <div class="col-xxl-4 col-lg-4 col-sm-12 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="m-0">
                        <div class="input-group">
                            <span class="input-group-text border-success">Department</span>
                            <select class="border-success form-control @error('department_id') is-invalid @enderror" id="a5" name="department_id">
                                <option> Select Department</option>
                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}" {{ $doctor->department_id == $department->id ? 'selected' : '' }}>{{ $department->name }}</option>
                                @endforeach
                            </select>
                            @error('department_id')
                            <div class="alert alert-danger">{{$message}}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xxl-4 col-lg-4 col-sm-12 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="m-0">
                        <div class="input-group">
                            <span class="input-group-text border-success">Blood Group</span>
                            <select class=" border-success form-control @error('blood_group') is-invalid @enderror" name="blood_group" id="blood_group">
                                @foreach($doctor->blood_groupOptions() as $blood_groupOptionKey => $blood_groupOptionValue)
                                    <option value="{{ $blood_groupOptionKey }}" {{ $doctor->blood_group == $blood_groupOptionValue ? 'selected' : '' }}>{{ $blood_groupOptionValue }}</option>
                                @endforeach
                            </select>
                            @error('blood_group')
                            <div class="alert alert-danger">{{$message}}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="col-xxl-4 col-lg-4 col-sm-12 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input @error('status') is-invalid @enderror" type="radio" value="1" name="status" id="exampleRadios1" {{ $doctor->status == 1 ? 'checked' : '' }}>
                        <label class="form-check-label" for="inlineRadio1">Active</label>
                        @error('status')
                        <div class="alert alert-danger">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input @error('status') is-invalid @enderror" type="radio" value="0" {{ $doctor->status == 0 ? 'checked' : '' }} name="status" id="exampleRadios2">
                        <label class="form-check-label" for="inlineRadio2">Inactive</label>
                        @error('status')
                        <div class="alert alert-danger">{{$message}}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-4 col-lg-4 col-sm-12 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input @error('gender') is-invalid @enderror" type="radio" name="gender" value="1" id="flexRadioDefault1" {{ $doctor->gender == 0 ? 'checked' : '' }}>
                        <label class="form-check-label" for="inlineRadio1">Male</label>
                        @error('gender')
                        <div class="alert alert-danger">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input @error('gender') is-invalid @enderror" type="radio" name="gender" value="0" {{ $doctor->gender == 1 ? 'checked' : '' }} id="flexRadioDefault2">
                        <label class="form-check-label" for="inlineRadio2">Female</label>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xxl-6 col-lg-6 col-sm-12 col-12">
            @if($doctor->document)
                @php
                    $documentPath = asset('storage/' . $doctor->document);
                    $documentExtension = pathinfo($documentPath, PATHINFO_EXTENSION);
                @endphp

                @if(in_array($documentExtension, ['jpg', 'jpeg', 'png']))
                    <img src="{{ $documentPath }}" alt="Document" height="100" width="100"><br>
                @elseif($documentExtension === 'pdf')
                    <embed src="{{ $documentPath }}" type="application/pdf" height="100" width="100"><br>
                @else
                    <a href="{{ $documentPath }}" target="_blank">View Document</a><br>
                @endif
            @endif
            <input class="border-success form-control" type="file" name="document" id="document">
        </div>

        <div class="col-xxl-6 col-lg-6 col-sm-12 col-12">
            <div class="card mb-3">
                <div class="card-body">
                        <input type="file" name="image" id="picture" class="border-success form-control">
                        @if($doctor->image)
                            <img src="{{ asset('storage/' . $doctor->image) }}" alt="Doctor Image" height="100" width="100"><br>
                        @endif
                </div>
            </div>
        </div>



        <div class="col-xxl-3 col-lg-3 col-sm-12 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <button type="submit" class="btn btn-outline-success">Save Doctor</button>
                    <button type="button" class="btn btn-outline-danger">Cancel</button>
                </div>
            </div>
        </div>
    </form>
@endsection

    <script>
        document.getElementById('editDoctorForm').addEventListener('submit', function(event) {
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
                phoneError.textContent = 'Invalid phone number Should be 07xxxxxxxx.';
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
                        document.getElementById('editDoctorForm').removeEventListener('submit', arguments.callee);
                        document.getElementById('editDoctorForm').submit();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        });
    </script>
