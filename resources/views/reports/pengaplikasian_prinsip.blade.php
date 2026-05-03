<h2>{{ $title }}</h2>

<!-- =========================
     TABEL 1: PRINSIP BERKELANJUTAN
========================= -->
<h3>Prinsip Berkelanjutan</h3>

<table border="1" cellspacing="0" cellpadding="5">
    <thead>
        <tr>
            <th>No</th>
            <th>SNI ISO 31000</th>
            <th>Praktik Pengaplikasian</th>
            <th>Catatan</th>
        </tr>
    </thead>

    <tbody>
        @foreach($data['prinsip'] as $row)
        <tr>
            <td>{{ $row['no'] }}</td>
            <td>{{ $row['iso'] }}</td>
            <td>{{ $row['praktik'] }}</td>
            <td>{{ $row['catatan'] }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<br>

<!-- =========================
     TABEL 2: RENCANA KERJA
========================= -->
<h3>Rencana Kerja</h3>

<table border="1" cellspacing="0" cellpadding="5">
    <thead>
        <tr>
            <th>No</th>
            <th>Aktivitas</th>
            <th>Tujuan</th>
            <th>PiC</th>
            <th>Waktu</th>
        </tr>
    </thead>

    <tbody>
        @foreach($data['rencana'] as $row)
        <tr>
            <td>{{ $row['no'] }}</td>
            <td>{{ $row['aktivitas'] }}</td>
            <td>{{ $row['tujuan'] }}</td>
            <td>{{ $row['pic'] }}</td>
            <td>{{ $row['waktu'] }}</td>
        </tr>
        @endforeach
    </tbody>
</table>