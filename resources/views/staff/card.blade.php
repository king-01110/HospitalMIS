<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor ID Card</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f0f0f0; /* light background for the page */
        }
        .card {
            width: 350px;
            height: 200px;
            background: darkcyan;
            color: white;
            border: 1px solid #000;
            padding: 10px;
            margin: 20px auto;
            position: relative;
            border-radius: 8px;
        }
        .card-header {
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .card-body {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        .card-body img {
            width: 60px;
            height: 60px;
            border-radius: 8px;
        }
        .card-body .info {
            flex: 1;
            margin-left: 10px;
        }
        .card-body .info p {
            margin: 5px 0;
        }
        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: absolute;
            bottom: 10px;
            width: 100%;
            font-size: 12px;
        }
        .barcode {
            width: 100px;
            height: 40px;
        }
        .hospital-logo {
            width: 60px;
            height: 40px;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
<div class="card">
    <div class="card-header">
        Doctor ID Card
    </div>
    <div class="card-body">
        <img src="{{ asset('storage/' . $staff->image) }}" alt="Doctor Photo">
        <div class="info">
            <p><strong>Name:</strong> {{ $staff->firstname }} {{ $staff->lastname }}</p>
            <p><strong>Email:</strong> {{ $staff->email }}</p>
            <p><strong>Phone:</strong> {{ $staff->phone }}</p>
            <p><strong>Valid Until:</strong> {{ now()->addYear()->format('d/m/Y') }}</p>
        </div>
    </div>
    <div class="card-footer">
        <img src="data:image/png;base64,{{ DNS1D::getBarcodePNG($staff->id, 'C39') }}" alt="barcode" class="barcode">
        <div><strong>ID:</strong> {{ $staff->id }}</div>
        <img src="{{ asset('path/to/hospital/logo.png') }}" alt="Hospital Logo" class="hospital-logo">
    </div>
</div>
<button class="no-print" onclick="window.print()">Print</button>
</body>
</html>
