<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Running SK Officials List</title>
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

    <h1>Running SK Officials List</h1>

    <h2>SK Chairperson Candidates</h2>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Position</th>
            </tr>
        </thead>
        <tbody>
            @forelse($chairpersons as $chairperson)
            <tr>
                <td>{{ $chairperson->fname }} {{ $chairperson->middle_initial ? $chairperson->middle_initial . ' ' : '' }}{{ $chairperson->lname }}</td>
                <td>{{ $chairperson->position }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="2">No SK Chairperson Candidates Available</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <h2>SK Kagawad Candidates</h2>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Position</th>
            </tr>
        </thead>
        <tbody>
            @forelse($members as $member)
            <tr>
                <td>{{ $member->fname }} {{ $member->middle_initial ? $member->middle_initial . ' ' : '' }}{{ $member->lname }}</td>
                <td>{{ $member->position }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="2">No SK Kagawad Candidates Available</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
