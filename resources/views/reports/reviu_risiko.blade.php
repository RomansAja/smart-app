<h2>{{ $title }}</h2>

<table border="1" cellspacing="0" cellpadding="5">
    <thead>
        <tr>
            <th>No</th>
            <th>Uraian Pernyataan Risiko</th>
            <th>Unit Pemilik Risiko</th>
            <th>Status Reviu</th>
            <th>Keterangan</th>
        </tr>
    </thead>

    <tbody>
        @foreach($data as $row)
        <tr>
            <td>{{ $row['no'] }}</td>
            <td>{{ $row['risk'] }}</td>
            <td>{{ $row['position'] }}</td>
            <td>{{ $row['status'] }}</td>
            <!-- <td>
                @if($row['status'] == 'Disetujui')
                    <span style="color:green;">{{ $row['status'] }}</span>
                @elseif($row['status'] == 'Ditolak')
                    <span style="color:red;">{{ $row['status'] }}</span>
                @else
                    {{ $row['status'] }}
                @endif
            </td> -->
            <td>{{ $row['description'] }}</td>
        </tr>
        @endforeach
    </tbody>
</table>