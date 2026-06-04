@extends('layouts.master')

@section('title','Doctors List')
@section('tit',' / Doctors / List')

@section('content')
    <div class="row gx-3">
        <div class="col-xxl-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="table-responsive">
                        <div class="table-outer border-success">
                            <div class="row" style="margin: 5px">

                             <div class=" col-lg-6 col-xxl-6 col-md-6 col-sm-12">
                            <input type="text" id="searchInput" onkeyup="searchTable()" placeholder="Search for doctors.." class="form-control border-success">
                             </div>
                            <div class="col-lg-6 col-xxl-6 col-md-6 col-sm-12">
                            <a href="{{route('do_c')}}" type="button"  class="btn btn-outline-success" value="Add Doctor"> Add Doctor
                            </a>
                             </div>
                            </div>
                            <hr>

                            <table class="table align-middle table-hover m-0 border-success" id="doctorTable">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Address</th>
                                    <th>Gender</th>
                                    <th>Status</th>
                                    <th>Salary</th>
                                    <th>Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($doctors as $doctor)
                                    <tr>
                                        <td>{{$loop->iteration}}</td>
                                        <td>
                                            @if ($doctor->image)
                                                <img class="rounded-circle img-3x me-2" src="{{ asset('storage/' . $doctor->image) }}">
                                            @else
                                                No Image
                                            @endif
                                        </td>
                                        <td>{{ $doctor->firstname }} {{ $doctor->lastname }}</td>
                                        <td>{{ $doctor->phone }}</td>
                                        <td>{{ $doctor->email }}</td>
                                        <td>{{ $doctor->c_address }}</td>
                                        <td>{{ $doctor->gender == 0 ? 'Male' : 'Female' }}</td>
                                        <td>{{ $doctor->status == 1 ? 'Active' : 'Inactive' }}</td>
                                        <td>{{ number_format($doctor->calculateMonthlySalary(), 2) }}</td>
                                        <td>
                                            <div class="card mb-3">
                                                <div class="card-body">
                                                    <div class="d-inline-flex gap-2">
                                                        <button onclick="showDeleteModal({{ $doctor->id }})" class="delete-btn btn btn-outline-danger bi bi-trash" data-toggle="modal" id="deleteModal" title="Delete"></button>
                                                        <button type="button" class="btn btn-outline-success"><i class="bi bi-printer"></i></button>
                                                    </div>
                                                    <div class="d-flex flex-wrap gap-2">
                                                        <a href="/doctor/{{$doctor->id}}/edit" class="btn btn-outline-info bi bi-pencil"></a>

                                                        <a href="/doctor/{{$doctor->id}}" class="btn btn-outline-warning"><i class="bi bi-tv"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach

                                <div class="modal fade" id="deleteModal" aria-hidden="true"
                                     aria-labelledby="exampleModalToggleLabel" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalToggleLabel">
                                                    Confirm Delete
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body bg-danger">
                                                Are sure to Delete Doctor Recored ?
                                            </div>
                                            <div class="modal-footer">
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-outline-success" data-bs-dismiss="modal" aria-label="Close"> Cancel</button>
                                                    <form id="deleteForm" action="" method="post" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger">Confirm</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="pagination-controls mt-3">
                        <button id="prevPageBottom" onclick="prevPage()" class="btn btn-outline-success">Previous</button>
                        <span id="pageInfoBottom"></span>
                        <button id="nextPageBottom" onclick="nextPage()" class="btn btn-outline-warning">Next</button>
                    </div>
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



        const rowsPerPage = 10;
        let currentPage = 1;
        const table = document.getElementById("doctorTable");
        const rows = table.getElementsByTagName("tr");
        const pageInfo = document.getElementById("pageInfo");
        const pageInfoBottom = document.getElementById("pageInfoBottom");

        function searchTable() {
            // Declare variables
            var input, filter, table, tr, td, i, j, txtValue;
            input = document.getElementById('searchInput');
            filter = input.value.toLowerCase();
            table = document.getElementById('doctorTable');
            tr = table.getElementsByTagName('tr');

            // Loop through all table rows, and hide those who don't match the search query
            for (i = 1; i < tr.length; i++) {
                tr[i].style.display = 'none'; // Hide the row initially
                td = tr[i].getElementsByTagName('td');
                for (j = 0; j < td.length; j++) {
                    if (td[j]) {
                        txtValue = td[j].textContent || td[j].innerText;
                        if (txtValue.toLowerCase().indexOf(filter) > -1) {
                            tr[i].style.display = ''; // Show the row if a match is found
                            break; // Stop checking other cells in the row
                        }
                    }
                }
            }

            // Reset pagination
            currentPage = 1;
            paginateTable();
        }

        function paginateTable() {
            const start = (currentPage - 1) * rowsPerPage + 1;
            const end = start + rowsPerPage;
            let visibleRows = 0;

            for (let i = 1; i < rows.length; i++) {
                if (rows[i].style.display === '') {
                    visibleRows++;
                    if (i >= start && i < end) {
                        rows[i].style.display = '';
                    } else {
                        rows[i].style.display = 'none';
                    }
                }
            }

            const totalPages = Math.ceil(visibleRows / rowsPerPage);
            pageInfo.innerText = `Page ${currentPage} of ${totalPages}`;
            pageInfoBottom.innerText = `Page ${currentPage} of ${totalPages}`;

            document.getElementById("prevPage").disabled = currentPage === 1;
            document.getElementById("nextPage").disabled = currentPage === totalPages;
            document.getElementById("prevPageBottom").disabled = currentPage === 1;
            document.getElementById("nextPageBottom").disabled = currentPage === totalPages;
        }

        function prevPage() {
            if (currentPage > 1) {
                currentPage--;
                paginateTable();
            }
        }

        function nextPage() {
            const totalPages = Math.ceil((rows.length - 1) / rowsPerPage);
            if (currentPage < totalPages) {
                currentPage++;
                paginateTable();
            }
        }

        // Initialize pagination
        paginateTable();
    </script>
@endsection

