@extends('layouts.master')
@section('title','Appointments')
@section('tit','Appointment / List')
@section('content')
    <div class="container">
        <h4>Appointments</h4>
        @if(session('success'))
            <div class="alert alert-success flash-message">
                {{ session('success') }}
            </div>
        @endif

        <div class="mb-3">
            <label for="searchInput" class="form-label">Search:</label>
            <input type="text" id="searchInput" class="form-control" oninput="searchAppointments()" placeholder="Search by patient or doctor name">
        </div>

        <table class="table table-hover">
            <thead>
            <tr>
                <th>Patient Name</th>
                <th>Doctor Name</th>
                <th>Appointment Time</th>
                <th>Visited</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody id="appointmentsTable">
            @foreach($appointments as $appointment)
                <tr class="appointment-row">
                    <td>{{ $appointment->patient->name }}</td>
                    <td>
                        @if($appointment->doctor)
                            {{ $appointment->doctor->firstname }} {{ $appointment->doctor->lastname }}
                        @else
                            N/A
                        @endif
                    </td>
                    <td>{{ $appointment->appointment_time }}</td>
                    <td>
                        @if($appointment->visited)
                            <span class="btn btn-outline-info">Yes</span>
                        @else
                            <span class="btn btn-outline-warning">No</span>
                        @endif
                    </td>
                    <td>
                        @if(!$appointment->visited)
                            <form action="{{ route('appointments.markAsVisited', $appointment->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-outline-success">Mark as Visited</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <div id="pagination" class="d-flex justify-content-center"></div>
    </div>

    <script>
        const appointmentsTable = document.getElementById('appointmentsTable');
        const searchInput = document.getElementById('searchInput');
        const rows = Array.from(appointmentsTable.getElementsByClassName('appointment-row'));
        const rowsPerPage = 5;
        let currentPage = 1;

        function paginateTable(filteredRows) {
            const totalPages = Math.ceil(filteredRows.length / rowsPerPage);
            const pagination = document.getElementById('pagination');
            pagination.innerHTML = '';

            for (let i = 1; i <= totalPages; i++) {
                const pageLink = document.createElement('button');
                pageLink.textContent = i;
                pageLink.className = 'btn btn-outline-primary mx-1';
                pageLink.onclick = function () {
                    currentPage = i;
                    renderTable(filteredRows);
                };
                pagination.appendChild(pageLink);
            }
        }

        function renderTable(filteredRows) {
            const start = (currentPage - 1) * rowsPerPage;
            const end = start + rowsPerPage;

            rows.forEach(row => row.style.display = 'none'); // Hide all rows initially

            filteredRows.slice(start, end).forEach(row => {
                row.style.display = ''; // Show only the rows for the current page
            });
        }

        function searchAppointments() {
            const query = searchInput.value.toLowerCase();
            const filteredRows = rows.filter(row => {
                const patientName = row.cells[0].textContent.toLowerCase();
                const doctorName = row.cells[1].textContent.toLowerCase();
                return patientName.includes(query) || doctorName.includes(query);
            });

            currentPage = 1; // Reset to the first page whenever the search changes
            paginateTable(filteredRows);
            renderTable(filteredRows);
        }

        document.addEventListener('DOMContentLoaded', function () {
            searchAppointments(); // Initialize with current data

            setTimeout(function() {
                $('.flash-message').fadeOut('slow');
            }, 6000); // 6 seconds
        });
    </script>
@endsection
