<h2>{{ $title }}</h2>

<table border="1" cellspacing="0" cellpadding="5">
    <thead>
        <tr>
            <th>No</th>
            <th>Pernyataan Risiko</th>
            <th>Risiko yang Direspon</th>
            <th>Risiko Aktual</th>
            <th>Pemilik Risiko</th>
            <th>Keterangan</th>
        </tr>
    </thead>

    <tbody>
        @foreach($data as $row)
        <tr>
            <td>{{ $row['no'] }}</td>
            <td>{{ $row['risk'] }}</td>

            <td>{{ $row['inherent'] }}</td>
            <td>{{ $row['residual'] }}</td>

            <td>{{ $row['owner'] }}</td>

            <td>
                @if($row['note'] == 'Risiko Mengalami Peningkatan')
                    <span style="color:red;">{{ $row['note'] }}</span>
                @elseif($row['note'] == 'Risiko Mengalami Penurunan')
                    <span style="color:green;">{{ $row['note'] }}</span>
                @else
                    {{ $row['note'] }}
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>