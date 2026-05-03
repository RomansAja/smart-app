<h2>{{ $title }}</h2>

<table border="1" cellspacing="0" cellpadding="5">
    <thead>
        <tr>
            <th rowspan="2">No</th>
            <th rowspan="2">Pernyataan Risiko</th>

            <th colspan="3">Risiko Saat Ini</th>
            <th colspan="2">Perlakuan Risiko</th>
        </tr>
        <tr>
            <th>Skor Kemungkinan</th>
            <th>Skor Dampak</th>
            <th>Nilai Risiko</th>

            <th>Status</th>
            <th>Level</th>
        </tr>
    </thead>

    <tbody>
        @foreach($data as $row)
        <tr>
            <td>{{ $row['no'] }}</td>
            <td>{{ $row['risk'] }}</td>

            <td>{{ $row['likelihood'] }}</td>
            <td>{{ $row['impact'] }}</td>
            <td>{{ $row['score'] }}</td>

            <td>{{ $row['action'] }}</td>
            <td>{{ $row['level'] }}</td>
        </tr>
        @endforeach
    </tbody>
</table>