<h2>{{ $title }}</h2>

<table border="1" cellspacing="0" cellpadding="5">
    <thead>
        <tr>
            <th rowspan="2">No</th>
            <th rowspan="2">Pernyataan Risiko</th>
            <th rowspan="2">Kejadian Risiko 1 Tahun</th>

            <th colspan="3">Risiko yang Direspon</th>
            <th colspan="3">Risiko Aktual</th>

            <th rowspan="2">Deviasi</th>
            <th rowspan="2">Rekomendasi</th>
        </tr>
        <tr>
            <th>Kemungkinan</th>
            <th>Dampak</th>
            <th>Nilai</th>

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
            <td>{{ $row['event_one_year'] }}</td>

            {{-- INHERENT --}}
            <td>{{ $row['inherent_likelihood'] }}</td>
            <td>{{ $row['inherent_impact'] }}</td>
            <td>{{ $row['inherent_score'] }}</td>

            {{-- RESIDUAL --}}
            <td>{{ $row['residual_likelihood'] }}</td>
            <td>{{ $row['residual_impact'] }}</td>
            <td>{{ $row['residual_score'] }}</td>

            {{-- DEVIATION --}}
            <td>
                @if(is_numeric($row['deviation']))
                    {{ $row['deviation'] }}
                @else
                    -
                @endif
            </td>

            {{-- RECOMMENDATION --}}
            <td>{{ $row['recommendation'] }}</td>
        </tr>
        @endforeach
    </tbody>
</table>