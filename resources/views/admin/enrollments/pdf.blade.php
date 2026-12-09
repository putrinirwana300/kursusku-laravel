<!DOCTYPE html>
<html>
<head>
    <title>Laporan Enrollment</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2>Laporan Enrollment KursusKu</h2>
    <table>
        <thead>
            <tr>
                <th>Nama Peserta</th>
                <th>Email</th>
                <th>Course</th>
                <th>Tanggal Daftar</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($enrollments as $row)
            <tr>
                <td>{{ $row->participant->name ?? '-' }}</td>
                <td>{{ $row->participant->email ?? '-' }}</td>
                <td>{{ $row->course->name ?? '-' }}</td>
                <td>{{ $row->created_at->format('d-m-Y H:i') }}</td>
                <td>{{ $row->status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>