<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Hasil SAW</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #0d6efd;
            color: #fff;
            padding: 15px;
            text-align: center;
        }

        footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background-color: #0d6efd;
            color: white;
            text-align: center;
            font-size: 11px;
            padding: 8px 0;
        }

        h3 {
            text-align: center;
            margin: 20px 0 10px 0;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin: 10px auto;
        }

        table, th, td {
            border: 1px solid #444;
        }

        th, td {
            padding: 8px;
            text-align: center;
        }

        .container {
            padding: 0 20px 80px 20px; /* bottom padding to avoid footer overlapping */
        }
    </style>
</head>
<body>
    <header>
        <h2>Admin Panel Beasiswa</h2>
    </header>

    <div class="container">
        <h3>Laporan Hasil Perhitungan SAW</h3>
        <table>
            <thead>
                <tr>
                    <th>Peringkat</th>
                    <th>Nama</th>
                    <th>Jalur</th>
                    <th>Nilai</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($ranking as $row)
                    <tr>
                        <td>{{ $row['peringkat'] }}</td>
                        <td>{{ $row['nama'] }}</td>
                        <td>{{ $row['jalur'] }}</td>
                        <td>{{ number_format($row['nilai'], 4) }}</td>
                        <td>{{ $row['status'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <footer>
        © {{ date('Y') }} Sistem Pendukung Keputusan Beasiswa | Universitas Logistik dan Bisnis Internasional
    </footer>
</body>
</html>
