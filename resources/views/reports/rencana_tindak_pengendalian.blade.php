<h2>{{ $title }}</h2>

<table border="1" cellspacing="0" cellpadding="5">
    <thead>
        <tr>
            <th rowspan="2">No</th>
            <th rowspan="2">Pernyataan Risiko</th>
            <th rowspan="2">Perlakuan Risiko</th>
            <th rowspan="2">Akar Penyebab</th>
            <th rowspan="2">Kegiatan Pengendalian</th>
            <th rowspan="2">Penanggung Jawab</th>
            <th rowspan="2">Target Waktu</th>

            <th colspan="3">Risiko yang Direspon</th>
        </tr>
        <tr>
            <th>Kemungkinan</th>
            <th>Dampak</th>
            <th>Nilai</th>
        </tr>
    </thead>

    <tbody>
        @foreach($data as $row)
        <tr>
            <td>{{ $row['no'] }}</td>
            <td>{{ $row['risk'] }}</td>
            <td>{{ $row['treatment'] }}</td>
            <td>{{ $row['root_cause'] }}</td>
            <td>{{ $row['control'] }}</td>
            <td>{{ $row['owner'] }}</td>
            <td>{{ $row['due_date'] }}</td>

            <td>{{ $row['likelihood'] }}</td>
            <td>{{ $row['impact'] }}</td>
            <td>{{ $row['score'] }}</td>
        </tr>
        @endforeach
    </tbody>
</table>