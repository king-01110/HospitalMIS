<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Turn Card</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f0f0f0; /* Light background color */
        }
        .card {
            width: 300px;
            height: 200px;
            background-color: #fff;
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Card shadow */
            position: relative; /* Ensure relative positioning for absolute elements */
        }
        .turn-number {
            font-size: 24px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 10px;
        }
        .label {
            font-weight: bold;
            display: inline-block;
            width: 80px; /* Adjust width as needed */
        }
        .value {
            display: inline-block;
            margin-left: 10px; /* Space between label and value */
        }
        .footer {
            margin-top: 20px;
            border-top: 1px dashed #ccc;
            padding-top: 10px;
            text-align: center;
            font-style: italic;
        }
        .print-btn {
            background-color: #ccc; /* Gray background */
            color: #333; /* Dark text color */
            border: none;
            padding: 8px 16px;
            cursor: pointer;
            border-radius: 4px;
            margin-top: 10px;
            width: 100%; /* Full width for print button */
        }
        .print-btn:hover {
            background-color: #bbb; /* Darker gray on hover */
        }

        /* Print Styles */
        @media print {
            body * {
                visibility: hidden;
            }
            .card, .card * {
                visibility: visible;
            }
            .card {
                position: absolute;
                left: 0;
                top: 0;
            }
        }
    </style>
</head>
<body>
<div class="card">
    <div class="turn-number">- {{ $patient->turn_number }} -</div>
    <div class="label">Name:</div>
    <div class="value">{{ $patient->name }}</div><br>
    <div class="label">Gender:</div>
    <div class="value">{{ $patient->gender }}</div><br>
    <div class="label">Age:</div>
    <div class="value">{{ $patient->age }}</div><br>
    <div class="label">Date:</div>
    <div class="value">{{ \Carbon\Carbon::now()->toFormattedDateString() }}</div><br>
    <div class="label">Doctor to Visit:</div>
    <div class="value">{{ $patient->appointments->first()->doctor->firstname ?? 'N/A' }} {{ $patient->appointments->first()->doctor->lastname ?? '' }}</div><br>
    <div class="footer">-----</div>
</div>
<button class="print-btn" onclick="window.print()">Print</button>
</body>
</html>
