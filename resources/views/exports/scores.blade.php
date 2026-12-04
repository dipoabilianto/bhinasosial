<table>
    <thead>
        <tr>
            <th>No</th>
            <th>NIS</th>
            <th>Nama Siswa</th>
            @foreach ($subjects as $subject)
                <th>{{ $subject->nama }}</th>
            @endforeach
            <th>Rata-rata</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($students as $index => $student)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $student->nis }}</td>
                <td>{{ $student->nama_lengkap }}</td>
                @php
                    $total = 0;
                    $count = 0;
                @endphp
                @foreach ($subjects as $subject)
                    @php
                        $key = "{$student->id}_{$subject->id}";
                        $fs = $finalScores->get($key);
                        $nilai = $fs?->nilai_akhir ?? '-';
                        $total += $fs?->nilai_akhir ?? 0;
                        $count++;
                    @endphp
                    <td>{{ $nilai }}</td>
                @endforeach
                <td>{{ $count > 0 ? round($total / $count, 1) : '-' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
