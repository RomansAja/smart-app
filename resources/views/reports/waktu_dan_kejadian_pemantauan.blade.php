<h2>{{ $title }}</h2>

<table border="1" cellspacing="0" cellpadding="5">
    <thead>
        <tr>
            <th>No</th>
            <th>Sasaran</th>
            <th>Pernyataan Risiko</th>
            <th>Waktu Kejadian</th>
            <th>Tempat Kejadian</th>
            <th>Skor Dampak</th>
            <th>Pemicu Kejadian</th>
        </tr>
    </thead>

    <tbody>
        @foreach($data as $row)
        <tr>
            <td>{{ $row['no'] }}</td>
            <td>{{ $row['objective'] }}</td>
            <td>{{ $row['risk'] }}</td>
            <td>{{ $row['date'] }}</td>
            <td>{{ $row['location'] }}</td>
            <td>{{ $row['impact_score'] }}</td>
            <td>{{ $row['trigger'] }}</td>
        </tr>
        @endforeach
    </tbody>
</table>