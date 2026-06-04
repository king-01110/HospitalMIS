<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patient Prescription</title>
    <style>
        /* Define your CSS styles for the PDF here */
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        /* Add more styles as needed */
    </style>
</head>
<body>
<div id="prescription">
    <!-- Display patient information here -->
    <h2>Patient Prescription</h2>
    <p>Name: {{ $patient->name }}</p>
    <p>Age: {{ $patient->age }}</p>
    <p>Gender: {{ $patient->gender }}</p>

    <!-- Display prescription -->
    <h3>Prescription</h3>
    <pre>{{ $patient->prescription }}</pre>
</div>


<a href="{{ route('patients.prescription.pdf', ['patient' => $patient->id]) }}" target="_blank">Download Prescription PDF</a>

</body>
</html>
