<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transkrip Nilai - {{ $student->nama_lengkap }}</title>
    <style>
        @page { margin: 1.5cm; }
        body { font-family: 'Arial', sans-serif; font-size: 10pt; color: #333; line-height: 1.4; }
        .header { display: flex; align-items: center; gap: 12pt; margin-bottom: 16pt; border-bottom: 1pt solid #999; padding-bottom: 8pt; }
        .header img { max-height: 50px; }
        .header .info h2 { font-size: 13pt; margin: 0; }
        .header .info p { margin: 1pt 0; font-size: 9pt; color: #555; }
        .title { font-size: 12pt; font-weight: bold; text-align: center; margin: 10pt 0 4pt; }
        .no-trans { text-align: center; font-size: 9pt; color: #666; margin-bottom: 12pt; }
        .identitas { width: 100%; font-size: 9pt; margin-bottom: 12pt; }
        .identitas td { padding: 1pt 4pt; }
        .identitas td:first-child { width: 100pt; color: #555; }
        table.nilai { width: 100%; border-collapse: collapse; font-size: 9pt; margin-bottom: 12pt; }
        table.nilai th { background: #f3f4f6; border: 0.5pt solid #999; padding: 4pt 3pt; text-align: center; font-size: 8pt; }
        table.nilai td { border: 0.5pt solid #999; padding: 3pt; text-align: center; }
        table.nilai td:first-child { text-align: left; }
        .nilai-akhir { text-align: right; font-size: 9pt; margin-bottom: 12pt; }
        .ttd { width: 100%; margin-top: 24pt; }
        .ttd td { width: 33%; text-align: center; font-size: 9pt; vertical-align: top; }
        .ttd .space { height: 40pt; }
    </style>
</head>
<body>
    <div class="header">
        @if ($school->logo)
            <img src="{{ storage_path('app/public/' . $school->logo) }}" alt="Logo">
        @endif
        <div class="info">
            <h2>{{ $school->nama_sekolah }}</h2>
            <p>{{ $school->alamat }}, {{ $school->kota }} {{ $school->kode_pos }}</p>
            <p>Telp: {{ $school->telepon ?? '-' }} | Email: {{ $school->email ?? '-' }}</p>
        </div>
    </div>

    <div class="title">TRANSKRIP NILAI</div>
    <div class="no-trans">No: {{ $transcript->nomor_transkrip }}</div>

    <table class="identitas">
        <tr><td>Nama</td><td>: {{ $student->nama_lengkap }}</td></tr>
        <tr><td>NIS / NISN</td><td>: {{ $student->nis }} / {{ $student->nisn ?? '-' }}</td></tr>
    </table>

    @foreach ($scoresBySemester as $semesterName => $scores)
        <div style="font-weight:bold; font-size:10pt; margin-bottom:4pt;">{{ $semesterName }}</div>
        <table class="nilai">
            <thead>
                <tr>
                    <th>Mata Pelajaran</th>
                    @if (in_array('na', $config['columns'] ?? []))<th>NA</th>@endif
                    @if (in_array('predikat', $config['columns'] ?? []))<th>Pred</th>@endif
                    @if (in_array('tuntas', $config['columns'] ?? []))<th>Ket</th>@endif
                </tr>
            </thead>
            <tbody>
                @foreach ($scores as $s)
                <tr>
                    <td>{{ $s->subject->nama }}</td>
                    @if (in_array('na', $config['columns'] ?? []))<td>{{ $s->nilai_akhir ?? '-' }}</td>@endif
                    @if (in_array('predikat', $config['columns'] ?? []))<td>{{ $s->predikat ?? '-' }}</td>@endif
                    @if (in_array('tuntas', $config['columns'] ?? []))<td>{{ $s->tuntas ? 'T' : '-' }}</td>@endif
                </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach

    <div class="nilai-akhir">
        <strong>Rata-rata:</strong> {{ number_format($overallAverage, 2) }}
    </div>

    <table class="ttd">
        <tr>
            <td>Kepala Sekolah<br><div class="space"></div><u>{{ $school->kepala_sekolah ?? '__________________' }}</u></td>
            <td>Wali Kelas<br><div class="space"></div><u>{{ $waliKelas ?? '__________________' }}</u></td>
            <td>Siswa<br><div class="space"></div><u>{{ $student->nama_lengkap }}</u></td>
        </tr>
    </table>
</body>
</html>
