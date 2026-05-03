<h2>{{ $title }}</h2>

<table border="1" cellspacing="0" cellpadding="5">
    <thead>
        <tr>
            <th>No</th>
            <th>Pernyataan Risiko</th>
            <th>Why 1</th>
            <th>Why 2</th>
            <th>Why 3</th>
            <th>Why 4</th>
            <th>Why 5</th>
            <th>Akar Penyebab</th>
            <th>Sumber Penyebab</th>
            <th>Kegiatan Pengendalian</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $row)
        <tr>
            <td>{{ $row['no'] }}</td>
            <td>{{ $row['risk'] }}</td>
            <td>{{ $row['why1'] }}</td>
            <td>{{ $row['why2'] }}</td>
            <td>{{ $row['why3'] }}</td>
            <td>{{ $row['why4'] }}</td>
            <td>{{ $row['why5'] }}</td>
            <td>{{ $row['root_cause'] }}</td>
            <td>{{ $row['source'] }}</td>

            <td style="white-space: pre-line;">
                {{ $row['controls'] }}
            </td>
        </tr>
        @endforeach
    </tbody>
</table>