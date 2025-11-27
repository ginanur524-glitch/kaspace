<!DOCTYPE html>
<html>
<head>
    <title>Data Pengeluaran</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #f8a39dff; /* merah biar beda dari pemasukan */
            color: white;
        }
    </style>
</head>
<body>
    <h3 style="text-align:center;">Data Pengeluaran</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pengeluaran</th>
                <th>Jumlah</th>
                <th>Tanggal</th>
                <th>Bukti</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pengeluaran as $i => $item)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $item->nama_pengeluaran }}</td>
                <td>Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</td>
                <td>
                    @if($item->bukti)
                        <a href="{{ public_path('uploads/bukti/' . $item->bukti) }}" target="_blank">
                            {{ $item->bukti }}
                        </a>
                    @else
                        Tidak ada
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
