@extends('layouts.master')

@section('title', 'Edit Staff')

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form id="addDoctorForm" class="row form-group" method="post" action="/staff/{{$staff->id}}" enctype="multipart/form-data">
        @csrf
        @method('Patch')
        <div class="col-xxl-4 col-lg-6 col-sm-12 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="m-0">
                        <div class="input-group">
                            <span class="input-group-text">Staff Type</span>
                            <select class="form-control" name="role" id="role-select">
                                <option value="nurse" {{ old('role', $staff->role) == 'nurse' ? 'selected' : '' }}>Nurse</option>
                                <option value="lab_technician" {{ old('role', $staff->role) == 'lab_technician' ? 'selected' : '' }}>Lab Technician
                                <option value="pharmacist" {{ old('role', $staff->role) == 'pharmacist' ? 'selected' : '' }}>Pharmacist</option>
                                <option value="receptionist" {{ old('role', $staff->role) == 'receptionist' ? 'selected' : '' }}>Receptionist</option>
                                <option value="cleaner" {{ old('role', $staff->role) == 'cleaner' ? 'selected' : '' }}>Cleaner</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xxl-4 col-lg-6 col-sm-12 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="input-group">
                        <span class="input-group-text">Firstname</span>
                        <input type="text" name="firstname" class="@error('firstname') is-invalid @enderror form-control" placeholder="Enter Firstname" required value="{{ old('firstname', $staff->firstname) }}">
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
                        <span class="input-group-text">Lastname</span>
                        <input type="text" name="lastname" class="@error('lastname') is-invalid @enderror form-control" placeholder="Enter Lastname" required value="{{ old('lastname', $staff->lastname) }}">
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
                        <span class="input-group-text">@</span>
                        <input type="email" name="email" class="@error('email') is-invalid @enderror form-control" placeholder="Enter Email" required  value="{{ old('email', $staff->email) }}">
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
                        <span class="input-group-text">Permenant Address</span>
                        <input type="text" name="p_address" class="@error('p_address') is-invalid @enderror form-control" placeholder="Enter Permanent Address" required value="{{old('p_address', $staff->p_address)}}">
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
                        <span class="input-group-text">Current Address</span>
                        <input type="text" name="c_address" class="@error('c_address') is-invalid @enderror form-control" placeholder="Enter Current Address" required value="{{old('c_address', $staff->c_address)}}">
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
                        <span class="input-group-text">Specialization</span>
                        <input type="text" name="specification" class="@error('specification') is-invalid @enderror form-control" required  value="{{old('specification', $staff->specification)}}">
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
                        <span class="input-group-text">Phone</span>
                        <input type="number" name="phone" class="@error('phone') is-invalid @enderror form-control" placeholder="Enter Mobile" required value="{{old('phone', $staff->phone)}}">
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
                        <span class="input-group-text">National ID</span>
                        <input type="text" name="n_id" class="@error('n_id') is-invalid @enderror form-control" placeholder="Enter National ID" required value="{{old('n_id', $staff->n_id)}}">
                        @error('n_id')
                        <div class="alert alert-danger">{{$message}}</div>
                        @enderror
                        <span id="n_idError" class="text-danger"></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-6 col-sm-6 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="m-0">
                        <div class="input-group">
                            <span class="input-group-text">Department</span>
                            <select class="form-control @error('department_id') is-invalid @enderror" id="a5" name="department_id">
                                <option> Select Department</option>
                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}" {{ $staff->department_id == $department->id ? 'selected' : '' }}>{{ $department->name }}</option>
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


        <div class="col-xxl-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="input-group">
                        <span class="input-group-text">biography</span>
                        <textarea id="bio" name="bio" class="@error('bio') is-invalid @enderror form-control" rows="3" placeholder="Enter text ...">{{old('bio', $staff->bio)}}</textarea>
                        @error('bio')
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
                        <span class="input-group-text">Date of Birth</span>
                        <input name="date_of_birth" class=" @error('date_of_birth') is-invalid @enderror form-control" type="text" placeholder="Date of Birth" id="date_of_birth"  value="{{old('date_of_birth', $staff->date_of_birth)}}">
                        @error('date_of_birth')
                        <div class="alert alert-danger">{{$message}}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xxl-6 col-lg-6 col-sm-12 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="m-0">
                        <div class="input-group">
                            <span class="input-group-text">Blood Group</span>
                            <select class="form-control @error('blood_group') is-invalid @enderror" name="blood_group" id="blood_group">
                                @foreach($staff->blood_groupOptions() as $blood_groupOptionKey => $blood_groupOptionValue)
                                    <option value="{{ $blood_groupOptionKey }}" {{ $staff->blood_group == $blood_groupOptionValue ? 'selected' : '' }}>{{ $blood_groupOptionValue }}</option>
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


        <div class="col-xxl-6 col-lg-6 col-sm-12 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="input-group">
                        <label>Picture upload</label>
                        <input type="file" name="image" id="picture">
                        @if($staff->image)
                            <img src="{{ asset('storage/' . $staff->image) }}" alt="Doctor Image" height="80" width="80"><br>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xxl-3 col-lg-6 col-sm-12 col-12">
            <label for="document" class="label label-primary">Document Upload</label>
            @if($staff->document)
                @php
                    $documentPath = asset('storage/' . $staff->document);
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
            <input class="form-control" type="file" name="document" id="document">
        </div>



        <div class="col-xxl-3 col-lg-6 col-sm-12 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input @error('gender') is-invalid @enderror" type="radio" name="gender" value="1" id="flexRadioDefault1" {{ $staff->gender == 0 ? 'checked' : '' }}>

                        <label class="form-check-label" for="inlineRadio1">Male</label>
                        @error('gender')
                        <div class="alert alert-danger">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input @error('gender') is-invalid @enderror" type="radio" name="gender" value="0" {{ $staff->gender == 1 ? 'checked' : '' }} id="flexRadioDefault2">
                        <label class="form-check-label" for="inlineRadio2">Female</label>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xxl-3 col-lg-6 col-sm-12 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input @error('status') is-invalid @enderror" type="radio" value="1" name="status" id="exampleRadios1" {{ $staff->status == 1 ? 'checked' : '' }}>
                        <label class="form-check-label" for="inlineRadio1">Active</label>
                        @error('status')
                        <div class="alert alert-danger">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input @error('status') is-invalid @enderror" type="radio" value="0" {{ $staff->status == 0 ? 'checked' : '' }} name="status" id="exampleRadios2">
                        <label class="form-check-label" for="inlineRadio2">Inactive</label>
                        @error('status')
                        <div class="alert alert-danger">{{$message}}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xxl-6 col-lg-6 col-sm-12 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <button type="submit" class="btn btn-outline-success">Save Staff</button>
                    <button type="button" class="btn btn-outline-danger">Cancel</button>
                </div>
            </div>
        </div>
    </form>

@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const roleSelect = document.getElementById('role-select');
            const documentUpload = document.getElementById('document-upload');

            function toggleDocumentUpload() {
                if (roleSelect.value === 'cleaner') {
                    documentUpload.style.display = 'none';
                } else {
                    documentUpload.style.display = 'block';
                }
            }

            roleSelect.addEventListener('change', toggleDocumentUpload);

            // Initialize the visibility of the document upload field based on the current role
            toggleDocumentUpload();
        });
    </script>
@endsection
