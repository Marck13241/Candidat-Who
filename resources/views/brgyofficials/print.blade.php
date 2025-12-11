<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barangay Officials List</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            text-align: center;
        }
        h1, h2 {
            color: #14b8a6;
        }
        table {
            width: 600px;
            border-collapse: collapse;
            margin-bottom: 20px;
            margin-left: auto;
            margin-right: auto;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .print-button {
            background-color: #14b8a6;
            color: white;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            position: fixed;
            bottom: 20px;
            right: 20px;
        }
        .print-button:hover {
            background-color: #0f766e;
        }
        @media print {
            .print-button, .back-button {
                display: none;
            }
        }
    </style>
</head>
<body>
    <button class="print-button" onclick="window.print()">Print</button>

    <h1>Barangay Officials List</h1>

    <h2>Barangay Captain</h2>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Position</th>
            </tr>
        </thead>
        <tbody>
            @if($captain)
            <tr>
                <td>{{ $captain->fname }} {{ $captain->middle_initial ? $captain->middle_initial . ' ' : '' }}{{ $captain->lname }}</td>
                <td>{{ $captain->position }}</td>
            </tr>
            @else
            <tr>
                <td colspan="2">No Barangay Captain Available</td>
            </tr>
            @endif
        </tbody>
    </table>

    <h2>Barangay Kagawads</h2>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Position</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kagawads as $kagawad)
            <tr>
                <td>{{ $kagawad->fname }} {{ $kagawad->middle_initial ? $kagawad->middle_initial . ' ' : '' }}{{ $kagawad->lname }}</td>
                <td>{{ $kagawad->position }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="2">No Barangay Kagawads Available</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
