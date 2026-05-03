<h2>{{ $title }}</h2>

<table border="1" cellspacing="0" cellpadding="5">
    <thead>
        <tr>
            <th>No</th>
            <th>Level Sasaran</th>
            <th>Sasaran</th>
            <th>Indikator</th>
            <th>Pernyataan Risiko</th>
            <th>Kategori Risiko</th>
            <th>Uraian Dampak</th>
            <th>Kode Risiko</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $row)
        <tr>
            <td>{{ $row['no'] }}</td>
            <td>{{ $row['position'] }}</td>
            <td>{{ $row['objective'] }}</td>
            <td>{{ $row['indicator'] }}</td>
            <td>{{ $row['risk'] }}</td>
            <td>{{ $row['category'] }}</td>
            <td style="white-space: pre-line;">
                {{ $row['impact'] }}
                {{-- <ul style="margin:0; padding-left:15px;">
                    @foreach($row['impact'] as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul> --}}
            </td>
            <td>{{ $row['position_code'] }}</td>
        </tr>
        @endforeach
    </tbody>
</table>