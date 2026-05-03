<h2>{{ $title }}</h2>

<table border="1" cellspacing="0" cellpadding="5">
    <thead>
        <tr>
            <th>No</th>
            <th>Pernyataan Risiko</th>
            <th>Kegiatan Pengendalian</th>
            <th>Penanggung Jawab</th>
            <th>Target Waktu</th>
            <th>Realisasi Waktu</th>
            <th>Hambatan</th>
        </tr>
    </thead>

    <tbody>
        @foreach($data as $row)
        <tr>
            <td>{{ $row['no'] }}</td>
            <td>{{ $row['risk'] }}</td>
            <td>{{ $row['control'] }}</td>
            <td>{{ $row['owner'] }}</td>
            <td>{{ $row['due_date'] }}</td>
            <td>{{ $row['realization_date'] }}</td>
            <td>{{ $row['obstacle'] }}</td>
        </tr>
        @endforeach
    </tbody>
</table>