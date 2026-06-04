@extends('layouts.master')

<style>
    #presc {
        width: 480px;
        background-color: white;
        border: 2px solid white;
        margin: 0 auto;
        padding: 20px;
        font-family: Arial, sans-serif;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    #header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid #ccc;
        padding-bottom: 10px;
    }

    #ls {
        width: 100px;
    }

    #ml {
        flex: 1;
        padding-left: 10px;
    }

    #rs {
        width: 80px;
        color: white;
        text-align: right;
        cursor: pointer;
    }

    #body {
        padding: 20px;
    }

    #footer {
        padding-top: 5px;
        border-bottom: 1px solid #ccc;
        text-align: center;
    }

    ul {
        list-style-type: none;
        padding-left: 0;
    }

    .medicine-list {
        margin-top: 10px;

    }

    .medicine-list li {
        margin-bottom: 5px;
    }

    @media print {
        body * {
            visibility: hidden;
        }
        #presc, #presc * {
            visibility: visible;
        }
        #presc {
            position: absolute;
            left: 0;
            top: 0;
        }
        #medicineForm, #doctorSelect, #patientSelect {
            display: none;
            font-family: "BalooBhaina", arial, sans-serif;
            color: cornflowerblue;
        }
        #rs {
            display: none;
        }
    }
</style>

@section('content')
    <div id="presc">
        <div id="header">
            <span id="ls"><img src="{{ asset('assets/images/logo.svg') }}" height="60" width="100" alt=""></span>

            <div id="ml">
                <select class="form-control" name="doctor_id" id="doctorSelect">
                    <!-- Filter doctors based on the selected patient's department -->
                    @foreach ($doctors as $doctor)
                        @foreach ($patients as $patient)
                            @if ($doctor->department_id == $patient->department_id)
                                <option value="{{ $doctor->id }}">{{ $doctor->firstname }} {{ $doctor->lastname }}</option>
                            @endif
                        @endforeach
                    @endforeach
                </select><br>

                <select name="patient_id" class="form-control" id="patientSelect" onchange="filterDoctors()">
                    @foreach ($patients as $patient)
                        <option value="{{ $patient->id }}" data-department-id="{{ $patient->department_id }}">
                            {{ $patient->name }} (Age: {{ $patient->age }}, Gender: {{ $patient->gender }})
                        </option>
                    @endforeach
                </select><br>

                <span>Date: {{ date('F j, Y') }}</span>
                <br>
            </div>

        </div>

        <div id="body">
            <h3>Rx</h3>
            <ol class="medicine-list" id="medicineList">
                <!-- Medicines will be dynamically added here -->
            </ol>
            <form id="medicineForm" onsubmit="storeAndPrint(event)">
                @csrf
                <input type="hidden" id="medicines" name="medicines">
                <div class="form-group">
                    <label for="medicineName">Medicine Name:</label>
                    <input type="text" class="form-control" id="medicineName" name="medicineName" onkeypress="checkEnter(event)">
                </div>
                <button type="button" class="btn btn-warning" onclick="removeLastMedicine()">Clear</button>
                <button type="submit" class="btn btn-info">Save and Print</button>
            </form>
        </div>

        <div id="footer">
            <span> ----------------------------------------------------------</span>
            <address><i class="bi bi-building-fill-check"></i>  5th District, Kabul, Afghanistan
                <p><i class="bi bi-phone"></i>+93 (0) 7xxxxxxxxx , +93 (0) 7xxxxxxxxx</p>
            </address>
        </div>
    </div>
@endsection

<script>
    function filterDoctors() {
        var patientSelect = document.getElementById('patientSelect');
        var selectedPatient = patientSelect.options[patientSelect.selectedIndex];
        var departmentId = selectedPatient.getAttribute('data-department-id');

        var doctorSelect = document.getElementById('doctorSelect');
        for (var i = 0; i < doctorSelect.options.length; i++) {
            var option = doctorSelect.options[i];
            option.style.display = (option.getAttribute('data-department-id') === departmentId) ? 'block' : 'none';
        }
    }

    function addMedicine() {
        var medicineName = document.getElementById('medicineName').value;
        if (medicineName.trim() !== '') {
            var medicineList = document.getElementById('medicineList');
            var li = document.createElement('li');
            li.textContent = medicineName;
            medicineList.appendChild(li);
            document.getElementById('medicineName').value = '';

            var medicinesInput = document.getElementById('medicines');
            medicinesInput.value += medicineName + ',';
        }
    }

    function removeLastMedicine() {
        // Remove the last medicine from the list
        var medicineList = document.getElementById('medicineList');
        if (medicineList.lastChild) {
            medicineList.removeChild(medicineList.lastChild);
        }

        // Update the hidden input field
        var medicinesInput = document.getElementById('medicines');
        var medicines = medicinesInput.value.split(',');
        medicines.pop(); // Remove the last empty element
        medicines.pop(); // Remove the last medicine
        medicinesInput.value = medicines.join(',');
    }

    function checkEnter(event) {
        if (event.keyCode === 13) {
            event.preventDefault();
            addMedicine();
        }
    }

    function storeAndPrint(event) {
        event.preventDefault();

        // Collect the medicines
        var medicines = [];
        document.querySelectorAll('#medicineList li').forEach(function (li) {
            medicines.push(li.textContent);
        });
        document.getElementById('medicines').value = medicines.join(',');

        const form = event.target;
        const formData = new FormData(form);
        formData.append('doctor_id', document.getElementById('doctorSelect').value);
        formData.append('patient_id', document.getElementById('patientSelect').value);

        fetch('{{ route('prescriptions.store') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    console.log('Prescription saved successfully');
                    // Trigger print after saving
                    window.print();
                } else {
                    alert('An error occurred while saving the prescription.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while saving the prescription.');
            });
    }
</script>
