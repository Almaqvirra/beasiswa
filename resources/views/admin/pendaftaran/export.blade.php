<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Daftar Pendaftaran</title>
    <style>
        body { font-family: DejaVu Sans, Arial, Helvetica, sans-serif; font-size:12px; }
        h2 { text-align: center; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 6px; }
        th { background: #f2f2f2; }
    </style>
    </head>
<body>
    <h2>Daftar Pendaftaran Beasiswa</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Beasiswa</th>
                <th>Status</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
        @foreach($pendaftarans as $index => $p)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $p->user->name ?? ($p->nama_lengkap ?? 'N/A') }}</td>
                <td>{{ $p->user->email ?? ($p->email ?? 'N/A') }}</td>
                <td>{{ $p->beasiswa->nama ?? 'N/A' }}</td>
                <td>{{ ucfirst($p->status) }}</td>
                <td>{{ optional($p->created_at)->format('d M Y H:i') }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</body>
</html>
