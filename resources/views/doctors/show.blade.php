@extends('layouts.master')
@section('title','doctor detail')
@section('tit','doctor / Detail')
@section('content')

    <style>
        .profile-img {
            width: 150px;
            height: 150px;
            border-radius: 8px;
            object-fit: cover;
            margin-bottom: 20px;
        }
        .info {
            font-size: 18px;
            margin-bottom: 10px;
        }
        .qr-code {
            width: 150px;
            height: 150px;
            margin-top: 20px;
        }
        .card {

            padding: 20px;
            margin-top: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .card-header {
            background: blue;
            color: white;
            padding: 10px 0;
            border-radius: 8px 8px 0 0;
            font-size: 20px;
            font-weight: bold;
            text-align: center;
        }
        .no-print {
            display: inline-block;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>

                <div class="card-header bg-success">{{$doctor->firstname}} {{$doctor->lastname}}'s Full Details</div>
                <div class="card-body">
                    <div class="text-center">
                        @if(isset($doctor->image))
                            <img src="{{ asset('storage/' . $doctor->image) }}" alt="Doctor Photo" class="profile-img">
                        @else
                            <p>No Photo Available</p>
                        @endif
                    </div>
                    <ul class="list-group border-success">
                        <li class="list-group-item text-info border-success "><strong>Full Name:</strong> <h6 class="d-inline text-warning">  {{$doctor->firstname}}  {{$doctor->lastname}}</h6></li>
                        <li class="list-group-item text-info border-success "><strong>Email Address:</strong> <h6 class="d-inline text-warning"> {{$doctor->email}} </h6> </li>
                        <li class="list-group-item text-info border-success" ><strong>Phone Number:</strong> <h6 class="d-inline text-warning">  +93 (0) {{ $doctor->phone }}</h6></li>
                        <li class="list-group-item text-info border-success"><strong>Gender:</strong> <h6 class="d-inline text-warning"> {{ $doctor->gender == 0 ? 'Male' : 'Female' }}</h6> </li>
                        <li class="list-group-item text-info border-success"><strong>Date of Birth:</strong> <h6 class="d-inline text-warning">  {{ $doctor->date_of_birth }}</h6></li>
                        <li class="list-group-item text-info border-success"><strong> Current Address:</strong> <h6 class="d-inline text-warning">  {{ $doctor->c_address }}</h6></li>
                        <li class="list-group-item text-info border-success"><strong> Permenant Address:</strong><h6 class="d-inline text-warning">  {{ $doctor->p_address }}</h6></li>
                        <li class="list-group-item text-info border-success"><strong>Specialization:</strong> <h6 class="d-inline text-warning"> {{ $doctor->specification }}</h6> </li>

                        <li class="list-group-item text-info border-success"><strong>Blood Group:</strong>
                            <h6 class="d-inline text-warning">
                            @if($doctor->blood_group==1)
                                 A
                            @elseif($doctor->blood_group==2)
                                B
                            @elseif($doctor->blood_group==3)
                                -A
                            @elseif($doctor->blood_group==4)
                                -B
                            @elseif($doctor->blood_group==5)
                                AB
                            @elseif($doctor->blood_group==6)
                                -AB
                            @elseif($doctor->blood_group==7)
                                O
                            @else
                                -O
                            @endif
                            </h6>
                        </li>
                        <li class="list-group-item text-info border-success"><strong>Department:</strong>  <h6 class="d-inline text-warning"> {{ $doctor->department->name }}</h6> </li>
                        <li class="list-group-item text-info border-success"><strong>Document:</strong>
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
                            @else
                                No Document Available
                            @endif
                        </li>
                        {{--<li class="list-group-item"><strong>QR Code:</strong>
                            @php
                                try {
                                    $qrCode = DNS2D::getBarcodePNG($doctor->id, 'QRCODE');
                                } catch (Exception $e) {
                                    $qrCode = null;
                                }
                            @endphp
                            @if($qrCode)
                                <img src="data:image/png;base64,{{ $qrCode }}" alt="QR code" class="qr-code">
                            @else
                                <p>No QR Code Available</p>
                            @endif
                        </li>--}}
                    </ul>
                    <div class="mt-4 text-center">
                        <button class="btn btn-outline-primary btn-group" onclick="printIDCard({{ $doctor->id }})">Print ID Card</button>
                        {{--<button class="btn btn-primary no-print" onclick="window.print()">Print ID Card</button>--}}
                        <a href="{{ route('doctor.edit', $doctor->id) }}" class="btn btn-outline-warning no-print">Edit</a>
                        <button class="btn btn-outline-danger btn-group" onclick="showDeleteModal({{ $doctor->id }})">Delete</button>
                    </div>
                </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true"></span>
                    </button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary inline  pull-left" data-dismiss="modal">Cancel</button>

                    <form id="deleteForm" action="" method="post" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Confirm</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showDeleteModal(doctorId) {
            var deleteForm = document.getElementById('deleteForm');
            deleteForm.action = '/doctor/' + doctorId;
            $('#deleteModal').modal('show');
        }

        function printIDCard(doctorId) {
            // Open a new window or tab for printing
            var printWindow = window.open('/doctor/' + doctorId + '/print', '_blank');
            printWindow.focus();
            printWindow.print();
        }

        $(document).ready(function(){
            setTimeout(function() {
                $('.flash-message').fadeOut('slow');
            }, 6000); // 6 seconds
        });
    </script>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

@endsection
