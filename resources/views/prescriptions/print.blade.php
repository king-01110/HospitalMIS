@extends('layouts.master')

@section('style')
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
            padding-left: 20px;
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
            #medicineForm {
                display: none;
            }
            #rs {
                display: none;
            }
        }
    </style>
@endsection

@section('content')
    <div id="presc">
        <div id="header">
            <span id="ls"><img src="{{ asset('assets/images/logo.svg') }}" height="60" width="100" alt=""></span>

            <div id="ml">
                <span>Doctor: {{ $doctor->firstname }} {{ $doctor->lastname }}</span><br>

                <span>Name: {{ $patient->name }}</span>
                <span style="margin-left: 5px;">Age: {{ $patient->age }}</span>
                <span style="margin-left: 5px;">Gender: {{ $patient->gender }}</span>
                <span style="margin-left: 5px;">Date: {{ date('F j, Y') }}</span>
                <br>
            </div>
            <div id="rs">
                <span> Name:{{ $patient->name }}, Age: {{ $patient->age }},Gender: {{ $patient->gender }}, Date {{ date('F j, Y') }}</span></span>
            </div>
        </div>

        <div id="body">
            <h3>Rx</h3>
            <ol class="medicine-list" id="medicineList">
                <!-- Medicines will be dynamically added here -->
            </ol>
            <form id="medicineForm" onsubmit="storeAndPrint(event)">
                @csrf
                <input type="hidden" name="patient_id" value="{{ $patient->id }}">
                <input type="hidden" name="doctor_id" value="{{ $doctor->id }}">
                <input type="hidden" id="medicines" name="medicines">
                <div class="form-group">
                    <label for="medicineName">Medicine Name:</label>
                    <input type="text" class="form-control" id="medicineName" name="medicineName" onkeypress="checkEnter(event)">
                </div>
                <button type="button" class="btn btn-secondary" onclick="clearMedicines()">Clear</button>
                <button type="submit" class="btn btn-success">Save and Print</button>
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

    function clearMedicines() {
        // Clear the medicine list
        var medicineList = document.getElementById('medicineList');
        medicineList.innerHTML = '';

        // Reset the hidden input field
        document.getElementById('medicines').value = '';

        // Clear the input field
        document.getElementById('medicineName').value = '';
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





{{--@extends('layouts.master')

@section('style')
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
            padding-left: 20px;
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
            #medicineForm {
                display: none;
            }
            #rs {
                display: none;
            }
        }
    </style>
@endsection

@section('content')
    <div id="presc">
        <div id="header">
            <span id="ls"><img src="{{ asset('assets/images/logo.svg') }}" height="60" width="100" alt=""></span>

            <div id="ml">
            <span>Doctor: {{ $doctor->firstname }} {{ $doctor->lastname }}</span><br>

                <span>Name: {{ $patient->name }}</span>
                <span style="margin-left: 5px;">Age: {{ $patient->age }}</span>
                <span style="margin-left: 5px;">Gender: {{ $patient->gender }}</span>
                <span style="margin-left: 5px;">Date: {{ date('F j, Y') }}</span>
                <br>
            </div>
            <div id="rs">
                <span> Name:{{ $patient->name }}, Age: {{ $patient->age }},Gender: {{ $patient->gender }}, Date {{ date('F j, Y') }}</span></span>
            </div>
        </div>

        <div id="body">
            <h3>Rx</h3>
            <ol class="medicine-list" id="medicineList">
                <!-- Medicines will be dynamically added here -->
            </ol>
            <form id="medicineForm" onsubmit="storeAndPrint(event)">
                @csrf
                <input type="hidden" name="patient_id" value="{{ $patient->id }}">
                <input type="hidden" name="doctor_id" value="{{ $doctor->id }}">
                <input type="hidden" id="medicines" name="medicines">
                <div class="form-group">
                    <label for="medicineName">Medicine Name:</label>
                    <input type="text" class="form-control" id="medicineName" name="medicineName" onkeypress="checkEnter(event)">
                </div>
                <button type="submit" class="btn btn-success">Save and Print</button>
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
</script>--}}





    {{--<script>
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

            fetch('{{ route('prescriptions.store') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formData
            })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        console.log('Prescription saved successfully');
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
--}}
