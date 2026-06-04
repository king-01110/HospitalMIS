@extends('layouts.master')
@section('title', 'Patient List')

@section('tit', 'Patient / List')
@section('content')
    <!-- Search Box -->
    <div class="row mb-3">
        <div class="col-md-6">
            <input type="text" id="searchInput" class="form-control" placeholder="Search Patients...">
        </div>
    </div>

    <!-- Table -->
    <table class="table table-hover border-1 border-success" id="patientTable">
        <thead>
        <tr>
            <th>Serial</th>
            <th>Name</th>
            <th>Age</th>
            <th>Gender</th>
            <th>Appointed Doctor</th>
            <th>Fees</th>
            <th>Repaid</th>
            <th>Repay</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach($patients as $patient)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $patient->name }}</td>
                <td>{{ $patient->age }}</td>
                <td>{{ $patient->gender }}</td>
                <td>
                    @if($patient->appointments->isNotEmpty())
                        @foreach($patient->appointments as $appointment)
                            {{ isset($appointment->doctor->firstname) ? $appointment->doctor->firstname : 'N/A' }} {{ isset($appointment->doctor->lastname) ? $appointment->doctor->lastname : '' }}<br>
                        @endforeach
                    @else
                        Not Appointed
                    @endif
                </td>
                <td>{{ $patient->fees }}</td>
                <td> <span class="badge bg-opacity-50 bg-success"> {{ $patient->is_repaid ? 'Yes' : 'No' }}</span> </td>
                <td>
                    @if(!$patient->is_repaid)
                        <button class="btn btn-outline-info" data-toggle="modal" data-target="#repayModal" data-id="{{ $patient->id }}">Repay Fees</button>
                    @else
                        <span>Repaid: {{ $patient->repaid_amount }} AFN</span>
                    @endif
                </td>
                <td>

                    {{--<a href="{{ route('prescriptions.print', $patient->id) }}" class="btn btn-outline-warning">
                        <i class="bi bi-passport"></i>
                    </a>--}}
                    <a href="{{ route('patients.show', $patient->id) }}" class="btn btn-outline-success"><i class="bi bi-tv"></i></a>
                    <a href="{{ route('patients.edit', $patient->id) }}" class="btn btn-outline-info"><i class="bi bi-pencil"></i></a>
                    <button type="button" onclick="showDeleteModal({{ $patient->id }})" class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <!-- Pagination Controls -->
    <nav>
        <ul class="pagination" id="paginationControls"></ul>
    </nav>

    <!-- Modals -->
    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalToggleLabel">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body bg-danger">
                    Are you sure you want to delete this patient?
                </div>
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

    <!-- Repay Confirmation Modal -->
    <div class="modal fade" id="repayModal" tabindex="-1" role="dialog" aria-labelledby="repayModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="repayModalLabel">Repay Confirmation</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Are you sure you want to repay the fees for this patient?
                </div>
                <div class="modal-footer">
                    <form id="repayForm" action="" method="POST">
                        @csrf
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-warning">Repay</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const rowsPerPage = 100; // Number of rows per page
        let currentPage = 1;
        const table = document.getElementById('patientTable');
        const tbody = table.querySelector('tbody');
        const paginationControls = document.getElementById('paginationControls');
        const searchInput = document.getElementById('searchInput');

        // Function to filter table rows based on search input
        function filterTableRows() {
            const filter = searchInput.value.toLowerCase();
            const rows = Array.from(tbody.getElementsByTagName('tr'));
            rows.forEach(row => {
                const cells = row.getElementsByTagName('td');
                let rowContainsSearchText = false;
                Array.from(cells).forEach(cell => {
                    if (cell.textContent.toLowerCase().includes(filter)) {
                        rowContainsSearchText = true;
                    }
                });
                row.style.display = rowContainsSearchText ? '' : 'none';
            });
            currentPage = 1; // Reset to the first page after filtering
            updatePagination();
        }

        // Function to update pagination
        function updatePagination() {
            const rows = Array.from(tbody.getElementsByTagName('tr')).filter(row => row.style.display !== 'none');
            const totalRows = rows.length;
            const totalPages = Math.ceil(totalRows / rowsPerPage);

            paginationControls.innerHTML = '';

            // Previous button
            const prevLi = document.createElement('li');
            prevLi.className = 'page-item' + (currentPage === 1 ? ' disabled' : '');
            prevLi.innerHTML = '<a class="page-link" href="#">Previous</a>';
            prevLi.addEventListener('click', function (event) {
                event.preventDefault();
                if (currentPage > 1) {
                    currentPage--;
                    paginateRows(rows);
                    updatePagination();
                }
            });
            paginationControls.appendChild(prevLi);

            for (let i = 1; i <= totalPages; i++) {
                const li = document.createElement('li');
                li.className = 'page-item' + (i === currentPage ? ' active' : '');
                li.innerHTML = `<a class="page-link" href="#">${i}</a>`;
                li.addEventListener('click', function (event) {
                    event.preventDefault();
                    currentPage = i;
                    paginateRows(rows);
                    updatePagination();
                });
                paginationControls.appendChild(li);
            }

            // Next button
            const nextLi = document.createElement('li');
            nextLi.className = 'page-item' + (currentPage === totalPages ? ' disabled' : '');
            nextLi.innerHTML = '<a class="page-link" href="#">Next</a>';
            nextLi.addEventListener('click', function (event) {
                event.preventDefault();
                if (currentPage < totalPages) {
                    currentPage++;
                    paginateRows(rows);
                    updatePagination();
                }
            });
            paginationControls.appendChild(nextLi);

            paginateRows(rows);
        }

        // Function to paginate table rows
        function paginateRows(rows) {
            rows.forEach((row, index) => {
                const start = (currentPage - 1) * rowsPerPage;
                const end = start + rowsPerPage;
                row.style.display = (index >= start && index < end) ? '' : 'none';
            });
        }

        // Event listeners
        searchInput.addEventListener('input', filterTableRows);

        // Initial setup
        filterTableRows();
    });

    function showDeleteModal(patientId) {
        var deleteForm = document.getElementById('deleteForm');
        deleteForm.action = '/patients/' + patientId;
        $('#deleteModal').modal('show');
    }

    $('#repayModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget);
        var patientId = button.data('id');
        var action = '{{ route('patients.repay', ':id') }}';
        action = action.replace(':id', patientId);
        $('#repayForm').attr('action', action);
    });
</script>
