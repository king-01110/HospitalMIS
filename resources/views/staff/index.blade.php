@extends('layouts.master')

@section('title', 'Staff List')
@section('tit','Staff / List')
@section('content')
    <section class="content">
        <div class="row">
            <div class="col-sm-12">
                <div class="panel panel-bd">
                    <div class="panel-heading">
                        <input type="text" id="searchInput" class="form-control" placeholder="Search by name, email, or role">
                    </div>
                    <div class="panel-body">
                        <div class="text-center">
                            <a href="{{ route('staff.index') }}" class="btn btn-default">All</a>
                            @foreach($roles as $role)
                                <a href="{{ route('staff.index', ['role' => $role]) }}" class="btn btn-info">{{ ucfirst($role) }}</a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <table id="staffTable" class="table table-bordered table-responsive table-hover">
            <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Department</th>
                <th>Image</th>
                <th>Action</th>
            </tr>
            </thead>
            <tbody>
            @foreach($staff as $member)
                <tr>
                    <td>{{ $member->firstname }} {{ $member->lastname }}</td>
                    <td>{{ $member->email }}</td>
                    <td>{{ $member->role }}</td>
                    <td>{{ $member->department->name }}</td>
                    <td>
                        @if ($member->image)
                            <img src="{{ asset('storage/' . $member->image) }}" alt="Staff Image" style="max-width: 100px;">
                        @else
                            No Image
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('staff.show', $member->id) }}" class="btn btn-outline-info">View</a>
                        <a href="{{ route('staff.edit', $member->id) }}" class="btn btn-outline-warning">Edit</a>
                        <button class="btn btn-outline-success print-staff-card" data-staff-id="{{ $member->id }}">Print</button>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <div id="pagination" class="text-center">
            <!-- Pagination controls will be dynamically added here -->
        </div>
    </section>

@endsection


    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('searchInput');
            const table = document.getElementById('staffTable');
            const tableBody = table.getElementsByTagName('tbody')[0];
            const rows = Array.from(tableBody.getElementsByTagName('tr'));
            const paginationDiv = document.getElementById('pagination');
            const rowsPerPage = 10;
            let currentPage = 1;

            searchInput.addEventListener('keyup', function () {
                const query = searchInput.value.toLowerCase();
                currentPage = 1;
                filterAndPaginate(query);
            });

            function filterAndPaginate(query) {
                let filteredRows = rows.filter(row => {
                    return Array.from(row.cells).some(cell => cell.textContent.toLowerCase().includes(query));
                });

                // Paginate filtered rows
                paginate(filteredRows);
            }

            function paginate(filteredRows) {
                const totalPages = Math.ceil(filteredRows.length / rowsPerPage);
                const startIndex = (currentPage - 1) * rowsPerPage;
                const endIndex = startIndex + rowsPerPage;

                // Clear current table rows
                tableBody.innerHTML = '';

                // Append paginated rows
                filteredRows.slice(startIndex, endIndex).forEach(row => {
                    tableBody.appendChild(row);
                });

                renderPaginationControls(totalPages);
            }

            function renderPaginationControls(totalPages) {
                paginationDiv.innerHTML = '';

                for (let i = 1; i <= totalPages; i++) {
                    const pageLink = document.createElement('a');
                    pageLink.href = '#';
                    pageLink.className = 'page-link btn btn-primary';
                    pageLink.textContent = i;
                    pageLink.style.margin = '0 5px';

                    if (i === currentPage) {
                        pageLink.classList.add('active');
                    }

                    pageLink.addEventListener('click', function (event) {
                        event.preventDefault();
                        currentPage = i;
                        filterAndPaginate(searchInput.value.toLowerCase());
                    });

                    paginationDiv.appendChild(pageLink);
                }
            }

            // Initial pagination
            filterAndPaginate('');
        });
    </script>




{{--
@extends('layouts.master')

@section('title', 'Staff List')
@section('tit','Staff / List')
@section('content')
    <section class="content">
        <div class="row">
            <div class="col-sm-12">
                <div class="panel panel-bd">
                    <div class="panel-heading">
                    </div>
                    <div class="panel-body">
                        <div class="text-center">
                            <a href="{{ route('staff.index') }}" class="btn btn-default">All</a>
                            @foreach($roles as $role)
                                <a href="{{ route('staff.index', ['role' => $role]) }}" class="btn btn-info">{{ ucfirst($role) }}</a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <table class="table table-bordered table-responsive table-hover">
            <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Department</th>
                <th>Image</th>
                <th>Action</th>
            </tr>
            </thead>
            <tbody>
            @foreach($staff as $member)
                <tr>
                    <td>{{ $member->firstname }} {{ $member->lastname }}</td>
                    <td>{{ $member->email }}</td>
                    <td>{{ $member->role }}</td>
                    <td>{{ $member->department->name }}</td>
                    <td>
                        @if ($member->image)
                            <img src="{{ asset('storage/' . $member->image) }}" alt="Staff Image" style="max-width: 100px;">
                        @else
                            No Image
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('staff.show', $member->id) }}" class="btn btn-outline-info">View</a>
                        <a href="{{ route('staff.edit', $member->id) }}" class="btn btn-outline-warning">Edit</a>
                        <button class="btn btn-outline-success print-staff-card" data-staff-id="{{ $member->id }}">Print</button>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </section>

@endsection

@section('scripts')
    <script>
        // Print staff card functionality
        document.addEventListener('DOMContentLoaded', function () {
            const printButtons = document.querySelectorAll('.print-staff-card');

            printButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const staffId = this.getAttribute('data-staff-id');
                    printStaffCard(staffId);
                });
            });

            function printStaffCard(staffId) {
                // Open a new window for printing
                const printWindow = window.open('{{ url('staff') }}/' + staffId + '/card', '_blank');
                if (printWindow) {
                    printWindow.focus();
                } else {
                    alert('Please allow popups for this site');
                }
            }
        });
    </script>

@endsection


--}}
{{--
@extends('layouts.master')

@section('title', 'Staff Details')

@section('content')
    <section class="content-header">
        <div class="header-title">
            <h1>Staff Details</h1>
            <small>Staff information</small>
        </div>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-xs-12">
                <div class="panel panel-bd">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-xs-12 text-center">
                                <img src="{{ asset('storage/' . $staff->image) }}" width="150" height="150" alt="Staff Image" class="img-circle">
                                <h2>{{ $staff->firstname }} {{ $staff->lastname }}</h2>
                                <p>{{ ucfirst($staff->role) }}</p>
                                <p>Department: {{ $staff->department->name }}</p>
                                <p>Specialist: {{ $staff->specification }}</p>
                                <p>Email: {{ $staff->email }}</p>
                                <p>Phone: {{ $staff->phone }}</p>
                                <p>Address: {{ $staff->c_address }}</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xs-12 text-center">
                                <a href="{{ route('staff.edit', $staff->id) }}" class="btn btn-primary">Edit</a>
                                <a href="{{ route('staff.index') }}" class="btn btn-default">Back</a>
                            </div>
                        </div>

                        <!-- Salary Payment Form -->
                        <div class="row">
                            <div class="col-xs-12">
                                <form action="{{ route('staff.paySalary', $staff->id) }}" method="POST">
                                    @csrf
                                    <div class="form-group">
                                        <label>Salary Amount</label>
                                        <input type="number" name="amount" class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Payment Date</label>
                                        <input type="date" name="paid_at" class="form-control" required>
                                    </div>
                                    <button type="submit" class="btn btn-success">Pay Salary</button>
                                </form>
                            </div>
                        </div>

                        <!-- Display Salary Records -->
                        <div class="row">
                            <div class="col-xs-12">
                                <h3>Salary Records</h3>
                                <table class="table table-bordered">
                                    <thead>
                                    <tr>
                                        <th>Amount</th>
                                        <th>Paid At</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @forelse($staff->salaries as $salary)
                                        <tr>
                                            <td>{{ $salary->amount }}</td>
                                            <td>{{ $salary->paid_at }}</td>
                                            <td>
                                                <!-- You can add actions here, like delete or edit salary -->
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3">No salary records found.</td>
                                        </tr>
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- End of Salary Records -->

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection




--}}{{--

