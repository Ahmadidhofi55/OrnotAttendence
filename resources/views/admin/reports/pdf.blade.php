<!DOCTYPE html>
<html>
<head>
    <title>Report Export</title>
    <style>
        body { font-family: sans-serif; font-size: 10pt; }
        table { width: 100%; border-collapse: collapse; }
        table, th, td { border: 1px solid black; }
        th, td { padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        h2 { text-align: center; margin-bottom: 20px; }
    </style>
</head>
<body>
    <h2>{{ ucfirst($category) }} Report</h2>
    <p>Period: {{ $start }} - {{ $end }}</p>

    <table>
        <thead>
            <tr>
                @if($category == 'attendance')
                    <th>Employee</th><th>Date</th><th>In</th><th>Out</th><th>Status</th>
                @elseif($category == 'payroll')
                    <th>Employee</th><th>Period</th><th>Basic</th><th>Net</th><th>Status</th>
                @else
                    <th>Name</th><th>NIK</th><th>Email</th><th>Role</th><th>Active</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach($data as $row)
            <tr>
                @if($category == 'attendance')
                    <td>{{ $row->user->name ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($row->date)->format('d M Y') }}</td>
                    <td>{{ $row->clock_in_time ? \Carbon\Carbon::parse($row->clock_in_time)->format('H:i') : '-' }}</td>
                    <td>{{ $row->clock_out_time ? \Carbon\Carbon::parse($row->clock_out_time)->format('H:i') : '-' }}</td>
                    <td>{{ $row->status }}</td>
                @elseif($category == 'payroll')
                    <td>{{ $row->user->name ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($row->month)->format('F Y') }}</td>
                    <td>{{ number_format($row->basic_salary) }}</td>
                    <td>{{ number_format($row->net_salary) }}</td>
                    <td>{{ $row->is_paid ? 'PAID' : 'UNPAID' }}</td>
                @else
                    <td>{{ $row->name }}</td>
                    <td>{{ $row->nik }}</td>
                    <td>{{ $row->email }}</td>
                    <td>{{ $row->role }}</td>
                    <td>{{ $row->is_active ? 'Yes' : 'No' }}</td>
                @endif
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
