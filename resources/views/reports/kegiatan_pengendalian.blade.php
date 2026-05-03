<h2>{{ $title }}</h2>

<table border="1" cellspacing="0" cellpadding="5">
    <thead>
        <tr>
            <th>No</th>
            <th>Rencana Kegiatan Pengendalian</th>
            <th>Target Waktu</th>
            <th>Pernyataan Risiko</th>
            <th>Penanggung Jawab</th>
            <th>Keterangan</th>
        </tr>
    </thead>

    <tbody>
        @foreach($data as $row)
        <tr>
            <td>{{ $row['no'] }}</td>
            <td>{{ $row['control'] }}</td>
            <td>{{ $row['due_date'] }}</td>
            <td>{{ $row['risk'] }}</td>
            <td>{{ $row['owner'] }}</td>
            <td>{{ $row['description'] }}</td>
        </tr>
        @endforeach
    </tbody>
</table>