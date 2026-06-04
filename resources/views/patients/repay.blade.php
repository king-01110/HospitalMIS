    @extends('layouts.master')

    @section('title','Patient Repay List')
    @section('tit','Patients / Repay')
    @section('content')

            <h2>Patient Repay</h2>
            <div class="row" style="padding-bottom: 10px">
            <div class="col-6 col-lg-6">
                <form id="filterForm" method="GET" action="{{ route('patients.repay.index') }}">
                    <div class="form-group">
                    <label for="filterSelect" class="form-label">Filter by:</label>
                    <select id="filterSelect" name="filter" class="form-select" onchange="document.getElementById('filterForm').submit();">
                        <option value="all" {{ request('filter') == 'all' ? 'selected' : '' }}>All</option>
                        <option value="repaid" {{ request('filter') == 'repaid' ? 'selected' : '' }}>Repaid</option>
                        <option value="non-repaid" {{ request('filter') == 'non-repaid' ? 'selected' : '' }}>Non-Repaid</option>
                    </select>
                    </div>
                </form>
            </div>

            <div class="col-6 col-lg-6">
                <label for="searchInput" class="form-label">Search:</label>
                <input type="text" id="searchInput" class="form-control" oninput="searchPatients()" placeholder="Search by name">
            </div>
            </div>
            <table class="table table-bordered">
                <thead>
                <tr>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Gender</th>
                    <th>Fees</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody id="patientTable">
                @foreach($patients as $patient)
                    <tr class="patient-row {{ $patient->is_repaid ? 'repaid' : 'non-repaid' }}">
                        <td>{{ $patient->name }}</td>
                        <td>{{ $patient->age }}</td>
                        <td>{{ $patient->gender }}</td>
                        <td>{{ $patient->fees }}</td>
                        <td>
                            @if(!$patient->is_repaid)
                                <button class="btn btn-outline-warning" onclick="confirmRepay({{ $patient->id }})">
                                    Repay
                                </button>
                            @else
                                <span class="text-success">Repaid</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <!-- Confirmation Modal -->
        <div class="modal fade" id="confirmRepayModal" tabindex="-1" aria-labelledby="confirmRepayLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="confirmRepayLabel">Confirm Repay</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        Are you sure you want to mark this patient as repaid?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <form id="repayForm" method="POST" action="{{ route('patients.repay', ':id') }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" id="repayPatientId">
                            <button type="submit" class="btn btn-danger">Confirm</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function searchPatients() {
                const searchInput = document.getElementById('searchInput').value.toLowerCase();
                const rows = document.querySelectorAll('.patient-row');

                rows.forEach(row => {
                    const name = row.cells[0].textContent.toLowerCase();
                    const shouldShow = name.includes(searchInput);
                    row.style.display = shouldShow ? '' : 'none';
                });
            }

            function confirmRepay(patientId) {
                const repayForm = document.getElementById('repayForm');
                const actionUrl = repayForm.action.replace(':id', patientId);
                repayForm.action = actionUrl;
                document.getElementById('repayPatientId').value = patientId;
                const modal = new bootstrap.Modal(document.getElementById('confirmRepayModal'));
                modal.show();
            }
        </script>
    @endsection
