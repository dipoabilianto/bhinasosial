<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transkrip Nilai - {{ $student->nama_lengkap }}</title>
    <style>
        @page { margin: 1.8cm; }
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 11pt; color: #2d2d2d; line-height: 1.5; }
        .header-bar { background: #2563eb; color: #fff; padding: 14pt 20pt; margin: -1.8cm -1.8cm 0; display: flex; align-items: center; gap: 16pt; }
        .header-bar img { max-height: 50px; background: #fff; border-radius: 4pt; padding: 4pt; }
        .header-bar h1 { font-size: 14pt; margin: 0; letter-spacing: 0.5pt; }
        .header-bar p { font-size: 9pt; margin: 1pt 0; opacity: 0.9; }
        .title-section { text-align: center; margin: 24pt 0 16pt; }
        .title-section h2 { font-size: 13pt; color: #2563eb; margin: 0; text-transform: uppercase; letter-spacing: 2pt; }
        .title-section .no { font-size: 9pt; color: #666; }
        .info-grid { display: flex; flex-wrap: wrap; gap: 4pt 20pt; margin-bottom: 20pt; font-size: 10pt; padding: 10pt 14pt; background: #f8fafc; border-radius: 6pt; }
        .info-grid .item { flex: 1 0 40%; }
        .info-grid .label { color: #64748b; }
        .semester-block { margin-bottom: 20pt; }
        .semester-title { font-size: 11pt; font-weight: bold; color: #2563eb; border-bottom: 2pt solid #2563eb; padding-bottom: 3pt; margin-bottom: 6pt; }
        table.nilai { width: 100%; border-collapse: separate; border-spacing: 0; font-size: 9.5pt; border-radius: 6pt; overflow: hidden; }
        table.nilai th { background: #2563eb; color: #fff; padding: 5pt 6pt; text-align: center; font-weight: 600; }
        table.nilai td { padding: 4pt 6pt; text-align: center; border-bottom: 0.5pt solid #e2e8f0; }
        table.nilai td:first-child { text-align: left; }
        table.nilai tr:last-child td { border-bottom: none; }
        table.nilai tr:nth-child(even) td { background: #f8fafc; }
        .summary-bar { display: flex; gap: 16pt; justify-content: center; margin: 16pt 0; text-align: center; }
        .summary-bar .stat { background: #f0f9ff; border-radius: 6pt; padding: 6pt 16pt; }
        .summary-bar .stat .val { font-size: 14pt; font-weight: bold; color: #2563eb; }
        .summary-bar .stat .lbl { font-size: 8pt; color: #64748b; }
        .ttd { width: 100%; margin-top: 28pt; }
        .ttd td { width: 33%; text-align: center; font-size: 10pt; vertical-align: top; padding: 0 8pt; }
        .ttd .line { height: 50pt; }
        .ttd u { color: #2563eb; }
        @media print { .header-bar { -webkit-print-color-adjust: exact; print-color-adjust: exact; } table.nilai th { -webkit-print-color-adjust: exact; print-color-adjust: exact; } .summary-bar .stat { -webkit-print-color-adjust: exact; print-color-adjust: exact; } }
    </style>
</head>
<body>
    <div class="header-bar">
        @if ($school->logo)
            <img src="{{ storage_path('app/public/' . $school->logo) }}" alt="Logo">
        @endif
        <div>
            <h1>{{ $school->nama_sekolah }}</h1>
            <p>{{ $school->alamat }}, {{ $school->kota }} {{ $school->kode_pos }}</p>
            <p>NPSN: {{ $school->npsn }} | Telp: {{ $school->telepon ?? '-' }}</p>
        </div>
    </div>

    <div class="title-section">
        <h2>Transkrip Nilai</h2>
        <div class="no">Nomor: {{ $transcript->nomor_transkrip }}</div>
    </div>

    <div class="info-grid">
        <div class="item"><span class="label">Nama Siswa</span><br>{{ $student->nama_lengkap }}</div>
        <div class="item"><span class="label">NIS / NISN</span><br>{{ $student->nis }} / {{ $student->nisn ?? '-' }}</div>
        <div class="item"><span class="label">Tempat/Tgl Lahir</span><br>{{ $student->tempat_lahir ?? '-' }}{{ $student->tanggal_lahir ? ', ' . $student->tanggal_lahir->isoFormat('D MMMM Y') : '' }}</div>
        <div class="item"><span class="label">Alamat</span><br>{{ $student->alamat ?? '-' }}</div>
    </div>

    @foreach ($scoresBySemester as $semesterName => $scores)
        <div class="semester-block">
            <div class="semester-title">{{ $semesterName }}</div>
            <table class="nilai">
                <thead>
                    <tr>
                        <th style="width:28pt">No</th>
                        <th>Mata Pelajaran</th>
                        @if (in_array('tugas', $config['columns'] ?? []))<th>Tugas</th>@endif
                        @if (in_array('uts', $config['columns'] ?? []))<th>UTS</th>@endif
                        @if (in_array('uas', $config['columns'] ?? []))<th>UAS</th>@endif
                        @if (in_array('praktik', $config['columns'] ?? []))<th>Praktik</th>@endif
                        @if (in_array('na', $config['columns'] ?? []))<th>NA</th>@endif
                        @if (in_array('predikat', $config['columns'] ?? []))<th>Pred</th>@endif
                        @if (in_array('tuntas', $config['columns'] ?? []))<th>Status</th>@endif
                    </tr>
                </thead>
                <tbody>
                    @foreach ($scores as $i => $s)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $s->subject->nama }}</td>
                        @if (in_array('tugas', $config['columns'] ?? []))<td>{{ $s->rata_rata_tugas ?? '-' }}</td>@endif
                        @if (in_array('uts', $config['columns'] ?? []))<td>{{ $s->nilai_uts ?? '-' }}</td>@endif
                        @if (in_array('uas', $config['columns'] ?? []))<td>{{ $s->nilai_uas ?? '-' }}</td>@endif
                        @if (in_array('praktik', $config['columns'] ?? []))<td>{{ $s->nilai_praktik ?? '-' }}</td>@endif
                        @if (in_array('na', $config['columns'] ?? []))<td>{{ $s->nilai_akhir ?? '-' }}</td>@endif
                        @if (in_array('predikat', $config['columns'] ?? []))<td>{{ $s->predikat ?? '-' }}</td>@endif
                        @if (in_array('tuntas', $config['columns'] ?? []))
                            <td>{{ $s->tuntas ? 'Tuntas' : 'Blm' }}</td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endforeach

    <div class="summary-bar">
        <div class="stat"><div class="val">{{ $overallAverage > 0 ? number_format($overallAverage, 2) : '-' }}</div><div class="lbl">Rata-rata</div></div>
        <div class="stat"><div class="val">{{ $kkm }}</div><div class="lbl">KKM</div></div>
    </div>

    @if ($config['footer_notes'] ?? '')
        <div style="font-size:9pt; color:#666; font-style:italic; margin-top:8pt;">{{ $config['footer_notes'] }}</div>
    @endif

    <table class="ttd">
        <tr>
            <td>Kepala Sekolah<br><div class="line"></div><u>{{ $school->kepala_sekolah ?? '__________________' }}</u></td>
            <td>Wali Kelas<br><div class="line"></div><u>{{ $waliKelas ?? '__________________' }}</u></td>
            <td>Siswa<br><div class="line"></div><u>{{ $student->nama_lengkap }}</u></td>
        </tr>
    </table>
</body>
</html>
