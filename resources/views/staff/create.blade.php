@extends('layouts.master')

@section('title', 'Add Staff')

@section('tit','Staff / Add')
@section('content')
                             <form  class="row form-group" method="post" action="{{ route('staff.store') }}" enctype="multipart/form-data">
                                 @csrf

                                 <div class="col-xxl-4 col-lg-6 col-sm-12 col-12">
                                     <div class="card mb-3">
                                         <div class="card-body">
                                             <div class="input-group">
                                                 <span class="input-group-text">Type</span>
                                                 <select class="form-control" name="role" id="role-select">
                                                     <option> Choose Staff Type</option>
                                                     <option value="nurse" {{ old('role') == 'nurse' ? 'selected' : '' }}>Nurse</option>
                                                     <option value="lab_technician" {{ old('role') == 'lab_technician' ? 'selected' : '' }}>Lab Technician</option>
                                                     <option value="pharmacist" {{ old('role') == 'pharmacist' ? 'selected' : '' }}>Pharmacist</option>
                                                     <option value="receptionist" {{ old('role') == 'receptionist' ? 'selected' : '' }}>Receptionist</option>
                                                     <option value="cleaner" {{ old('role') == 'cleaner' ? 'selected' : '' }}>Cleaner</option>
                                                 </select>
                                             </div>

                                         </div>
                                     </div>
                                 </div>

                                 <div class="col-xxl-4 col-lg-6 col-sm-12 col-12">
                                     <div class="card mb-3">
                                         <div class="card-body">
                                             <div class="input-group">
                                                 <span class="input-group-text">Firstname</span>
                                                 <input type="text" name="firstname" class="@error('firstname') is-invalid @enderror form-control" placeholder="Enter Firstname" required>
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
                                                 <input type="text" name="lastname" class="@error('lastname') is-invalid @enderror form-control" placeholder="Enter Lastname" required>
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
                                                 <input type="email" name="email" class="@error('email') is-invalid @enderror form-control" placeholder="Enter Email" required>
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
                                                 <input type="text" name="p_address" class="@error('p_address') is-invalid @enderror form-control" placeholder="Enter Permanent Address" required>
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
                                                 <input type="text" name="c_address" class="@error('c_address') is-invalid @enderror form-control" placeholder="Enter Current Address" required>
                                                 @error('c_address')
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
                                                 <span class="input-group-text">Specialization</span>
                                                 <input type="text" name="specification" placeholder="Enter Specialization" class="@error('specification') is-invalid @enderror form-control" required>
                                                 @error('specification')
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
                                                 <span class="input-group-text"><i class="bi bi-phone"></i></span>
                                                 <input type="number" name="phone" class="@error('phone') is-invalid @enderror form-control" placeholder="Enter Phone Number" required>
                                                 @error('phone')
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
                                                 <span class="input-group-text">National ID</span>
                                                 <input type="text" name="n_id" class="@error('n_id') is-invalid @enderror form-control" placeholder="Enter National ID" required>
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
                                                 <span class="input-group-text">biography</span>
                                                 <textarea id="bio" name="bio" class="@error('bio') is-invalid @enderror form-control" rows="3" placeholder="Enter text ..."></textarea>
                                                 @error('bio')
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
                                                     <span class="input-group-text">Department</span>
                                                     <select class="form-control @error('department_id') is-invalid @enderror" id="a5" name="department_id">
                                                         <option> Select Department</option>
                                                         @foreach($departments as $department)
                                                             <option value="{{ $department->id }}">{{ $department->name }}</option>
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
                                 <div class="col-xxl-3 col-lg-3 col-sm-12 col-12">
                                     <div class="card mb-3">
                                         <div class="card-body">
                                             <div class="input-group">
                                                 <input class="form-control @error('image') is-invalid @enderror" type="file" name="image" id="image">
                                                 @error('image')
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
                                                 <span class="input-group-text">Date of Birth</span>
                                                 <input name="date_of_birth" class=" @error('date_of_birth') is-invalid @enderror form-control" type="date" placeholder="Date of Birth" id="date_of_birth">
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
                                                     <span class="input-group-text">Blood Group</span>
                                                     <select class="form-control @error('blood_group') is-invalid @enderror" name="blood_group" id="blood_group">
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
                                             <div class="input-group">
                                                 <input class="form-control @error('document') is-invalid @enderror" type="file" name="document">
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

    {{--
    @extends('layouts.master')

    @section('title', 'Add Staff')

    @section('content')
        <div class="container-fluid">
            <div class="header-icon">
                <i class="pe-7s-note2"></i>
            </div>
            <div class="row">
                <form action="#" method="get" class="sidebar-form search-box pull-right hidden-md hidden-lg hidden-sm">
                    <div class="input-group">
                        <input type="text" name="q" class="form-control" placeholder="Search...">
                        <span class="input-group-btn">
                        <button type="submit" name="search" id="search-btn" class="btn"><i class="fa fa-search"></i></button>
                    </span>
                    </div>
                </form>
                <h1>Staff</h1>
                <small>Staff list</small>
                <ol class="breadcrumb hidden-xs">
                    <li><a href="{{ route('home') }}"><i class="pe-7s-home"></i> Home</a></li>
                    <li class="active">Dashboard</li>
                </ol>
            </div>
        </div>

        <section class="content">
            <div class="row">
                <!-- Form controls -->
                <div class="col-sm-12">
                    <div class="panel panel-bd lobidrag">
                        <div class="panel-heading">
                            <div class="btn-group">
                                <a class="btn btn-primary" href=""> <i class="fa fa-list"></i> Staff List </a>
                            </div>
                        </div>
                        <div class="panel-body">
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

                            <form class="col-sm-12" method="post" action="/staff" enctype="multipart/form-data">
                                @csrf
                                <div class="col-sm-6 form-group">
                                    <label>First Name</label>
                                    <input type="text" name="firstname" class="form-control" placeholder="Enter firstname" value="{{ old('firstname') }}" required>
                                </div>
                                <div class="col-sm-6 form-group">
                                    <label>Last Name</label>
                                    <input type="text" name="lastname" class="form-control" placeholder="Enter Lastname" value="{{ old('lastname') }}" required>
                                </div>
                                <div class="col-sm-6 form-group">
                                    <label>Email</label>
                                    <input type="email" name="email" class="form-control" placeholder="Enter Email" value="{{ old('email') }}" required>
                                </div>
                                <div class="col-sm-6 form-group">
                                    <label>Permanent Address</label>
                                    <input type="text" name="p_address" class="form-control" placeholder="Enter Permanent Address" value="{{ old('p_address') }}" required>
                                </div>
                                <div class="col-sm-6 form-group">
                                    <label>Department</label>
                                    <select class="form-control" name="department_id" size="1">
                                        @foreach($departments as $department)
                                            <option value="{{ $department->id }}" {{ old('department_id') == $department->id ? 'selected' : '' }}>{{ $department->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-sm-6 form-group">
                                    <label>Current Address</label>
                                    <input type="text" name="c_address" class="form-control" placeholder="Current Address" value="{{ old('c_address') }}" required>
                                </div>
                                <div class="col-sm-6 form-group">
                                    <label>Specialist</label>
                                    <input type="text" name="specification" class="form-control" placeholder="Specialist" value="{{ old('specification') }}" required>
                                </div>
                                <div class="col-sm-6 form-group">
                                    <label>Mobile</label>
                                    <input type="number" name="phone" class="form-control" placeholder="Enter Mobile" value="{{ old('phone') }}" required>
                                </div>
                                <div class="col-sm-6 form-group">
                                    <label>National ID</label>
                                    <input type="text" name="n_id" class="form-control" placeholder="Enter National ID" value="{{ old('n_id') }}" required>
                                </div>
                                <div class="col-sm-6 form-group">
                                    <label>Picture upload</label>
                                    <input type="file" name="image" id="picture">
                                </div>
                                <div class="col-sm-12 form-group">
                                    <label>Short Biography</label>
                                    <textarea id="some-textarea" name="bio" class="form-control" rows="3" placeholder="Enter text ...">{{ old('bio') }}</textarea>
                                </div>
                                <div class="col-sm-6 form-group">
                                    <label>Date of Birth</label>
                                    <input name="date_of_birth" class="datepicker form-control hasDatepicker" type="text" placeholder="Date of Birth" id="date_of_birth" value="{{ old('date_of_birth') }}">
                                </div>
                                <div class="col-sm-6 form-group">
                                    <label>Blood group</label>
                                    <select class="form-control" name="blood_group" id="exampleSelect">
                                        <option value="A+" {{ old('blood_group') == 'A+' ? 'selected' : '' }}>A+</option>
                                        <option value="A-" {{ old('blood_group') == 'A-' ? 'selected' : '' }}>A-</option>
                                        <option value="B+" {{ old('blood_group') == 'B+' ? 'selected' : '' }}>B+</option>
                                        <option value="B-" {{ old('blood_group') == 'B-' ? 'selected' : '' }}>B-</option>
                                        <option value="AB+" {{ old('blood_group') == 'AB+' ? 'selected' : '' }}>AB+</option>
                                        <option value="AB-" {{ old('blood_group') == 'AB-' ? 'selected' : '' }}>AB-</option>
                                        <option value="O+" {{ old('blood_group') == 'O+' ? 'selected' : '' }}>O+</option>
                                        <option value="O-" {{ old('blood_group') == 'O-' ? 'selected' : '' }}>O-</option>
                                    </select>
                                </div>
                                <div class="col-sm-6 form-group">
                                    <label>Gender</label><br>
                                    <label class="radio-inline">
                                        <input type="radio" name="gender" value="1" {{ old('gender') == '1' ? 'checked' : '' }}>Male
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="gender" value="0" {{ old('gender') == '0' ? 'checked' : '' }}>Female
                                    </label>
                                </div>
                                <div class="col-sm-6 form-group">
                                    <label>Status</label><br>
                                    <label class="radio-inline">
                                        <input type="radio" name="status" value="1" {{ old('status') == '1' ? 'checked' : '' }}>Active
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="status" value="0" {{ old('status') == '0' ? 'checked' : '' }}>Inactive
                                    </label>
                                </div>
                                <div class="col-sm-6 form-group">
                                    <label>Role</label>
                                    <select class="form-control" name="role" id="role-select">
                                        <option value="nurse" {{ old('role') == 'nurse' ? 'selected' : '' }}>Nurse</option>
                                        <option value="lab_technician" {{ old('role') == 'lab_technician' ? 'selected' : '' }}>Lab Technician</option>
                                        <option value="pharmacist" {{ old('role') == 'pharmacist' ? 'selected' : '' }}>Pharmacist</option>
                                        <option value="receptionist" {{ old('role') == 'receptionist' ? 'selected' : '' }}>Receptionist</option>
                                        <option value="cleaner" {{ old('role') == 'cleaner' ? 'selected' : '' }}>Cleaner</option>
                                    </select>
                                </div>
                                <div class="col-sm-6 form-group" id="document-upload">
                                    <label>Document Upload</label>
                                    <input type="file" name="document" id="document">
                                </div>
                                <div class="col-sm-12 reset-button">
                                    <button type="submit" class="btn btn-success fa-pull-right">Save Staff</button>
                                    <button type="reset" class="btn btn-warning pull-left">Reset</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            </div>
            </div>
        </section>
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
    --}}
