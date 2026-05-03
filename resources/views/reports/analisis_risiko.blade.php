<h2>{{ $title }}</h2>

<table border="1" cellspacing="0" cellpadding="5">
    <thead>
        <tr>
            <th rowspan="2">No</th>
            <th rowspan="2">Pernyataan Risiko</th>

            <th colspan="3">Inherent Risk</th>
            <th colspan="3">Existing Control</th>
            <th colspan="3">Risiko Saat Ini</th>
        </tr>
        <tr>
            <th>Skor Kemungkinan</th>
            <th>Skor Dampak</th>
            <th>Nilai Risiko</th>

            <th>Ada / Belum ada</th>
            <th>Uraian</th>
            <th>Memadai / Tidak memadai</th>

            <th>Skor Kemungkinan</th>
            <th>Skor Dampak</th>
            <th>Nilai Risiko</th>
        </tr>
    </thead>

    <tbody>
        @foreach($data as $row)
        <tr>
            <td>{{ $row['no'] }}</td>
            <td>{{ $row['risk'] }}</td>

            <td>{{ $row['inherent_likelihood'] }}</td>
            <td>{{ $row['inherent_impact'] }}</td>
            <td>{{ $row['inherent_score'] }}</td>

            <td>{{ $row['control_exist'] }}</td>
            <td>{{ $row['control_desc'] }}</td>

            <td class="col-center">
                <!-- {{ $row['control_adequate'] ? '✓' : '✗' }} -->
                {{ $row['control_adequate'] ? 'Memadai' : 'Tidak Memadai' }}
            </td>

            <td>{{ $row['residual_likelihood'] }}</td>
            <td>{{ $row['residual_impact'] }}</td>
            <td>{{ $row['residual_score'] }}</td>
        </tr>
        @endforeach
    </tbody>
</table>