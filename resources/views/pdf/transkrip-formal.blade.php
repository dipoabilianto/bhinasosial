<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transkrip Nilai - {{ $student->nama_lengkap }}</title>
    <style>
        @page { margin: 2cm 2.5cm; }
        body { font-family: 'Times New Roman', Times, serif; font-size: 12pt; color: #1a1a1a; line-height: 1.5; }
        .kop { text-align: center; margin-bottom: 24pt; border-bottom: 2pt solid #000; padding-bottom: 12pt; }
        .kop img { max-height: 70px; margin-bottom: 6pt; }
        .kop h1 { font-size: 16pt; margin: 0; text-transform: uppercase; letter-spacing: 1pt; }
        .kop p { margin: 2pt 0; font-size: 11pt; }
        .kop .alamat { font-size: 10pt; }
        .title { text-align: center; font-size: 14pt; font-weight: bold; text-decoration: underline; margin: 18pt 0 6pt; }
        .sub-title { text-align: center; font-size: 11pt; margin-bottom: 18pt; }
        .info-table { width: 100%; margin-bottom: 18pt; font-size: 11pt; }
        .info-table td { padding: 2pt 6pt; vertical-align: top; }
        .info-table td:first-child { width: 120pt; font-weight: bold; }
        table.nilai { width: 100%; border-collapse: collapse; font-size: 10pt; margin-bottom: 18pt; }
        table.nilai th { background: #e5e7eb; border: 1pt solid #000; padding: 5pt 4pt; text-align: center; font-weight: bold; }
        table.nilai td { border: 1pt solid #000; padding: 4pt; text-align: center; }
        table.nilai td:first-child, table.nilai td:nth-child(2) { text-align: left; }
        .summary { margin-bottom: 18pt; font-size: 11pt; }
        .summary p { margin: 3pt 0; }
        .ttd { width: 100%; margin-top: 36pt; font-size: 11pt; }
        .ttd td { width: 33%; text-align: center; vertical-align: top; padding: 0 12pt; }
        .ttd .jabatan { margin-bottom: 60pt; }
        .catatan { margin-top: 12pt; font-size: 10pt; font-style: italic; border-top: 1pt solid #ccc; padding-top: 6pt; }
        .page-break { page-break-before: always; }
    </style>
</head>
<body>
    <div class="kop">
        @if ($config['show_logo'] ?? true)
            @if ($school->logo)
                <img src="{{ storage_path('app/public/' . $school->logo) }}" alt="Logo">
            @endif
        @endif
        <h1>{{ $school->nama_sekolah }}</h1>
        <p>NPSN: {{ $school->npsn }} | NSS: {{ $school->nss ?? '-' }}</p>
        <p class="alamat">{{ $school->alamat }}, {{ $school->kelurahan }}, {{ $school->kecamatan }}, {{ $school->kota }}, {{ $school->provinsi }} {{ $school->kode_pos }}</p>
        <p>{{ $school->email ? 'Email: ' . $school->email : '' }}{{ $school->telepon ? ' | Telp: ' . $school->telepon : '' }}</p>
    </div>

    <div class="title">TRANSKRIP NILAI</div>
    <div class="sub-title">Nomor: {{ $transcript->nomor_transkrip }}</div>

    <table class="info-table">
        <tr><td>Nama Siswa</td><td>: {{ $student->nama_lengkap }}</td></tr>
        <tr><td>NIS / NISN</td><td>: {{ $student->nis }}@if($student->nisn) / {{ $student->nisn }}@endif</td></tr>
        <tr><td>Tempat / Tgl Lahir</td><td>: {{ $student->tempat_lahir ?? '-' }}@if($student->tanggal_lahir), {{ $student->tanggal_lahir->isoFormat('D MMMM Y') }}@endif</td></tr>
        <tr><td>Alamat</td><td>: {{ $student->alamat ?? '-' }}</td></tr>
    </table>

    @foreach ($scoresBySemester as $semesterName => $scores)
        <table class="nilai">
            <caption style="font-weight:bold; font-size:11pt; text-align:left; margin-bottom:4pt;">{{ $semesterName }}</caption>
            <thead>
                <tr>
                    <th style="width:24pt">No</th>
                    <th>Mata Pelajaran</th>
                    @if (in_array('tugas', $config['columns'] ?? []))<th>Tugas</th>@endif
                    @if (in_array('uts', $config['columns'] ?? []))<th>UTS</th>@endif
                    @if (in_array('uas', $config['columns'] ?? []))<th>UAS</th>@endif
                    @if (in_array('praktik', $config['columns'] ?? []))<th>Praktik</th>@endif
                    @if (in_array('na', $config['columns'] ?? []))<th>NA</th>@endif
                    @if (in_array('predikat', $config['columns'] ?? []))<th>Predikat</th>@endif
                    @if (in_array('tuntas', $config['columns'] ?? []))<th>Ket</th>@endif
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
                        <td>{{ $s->tuntas ? 'Tuntas' : '-' }}</td>
                    @endif
                </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach

    <div class="summary">
        @if ($config['show_kkm'] ?? true)
            <p><strong>KKM:</strong> {{ $kkm }}</p>
        @endif
        @if ($config['show_average'] ?? true)
            <p><strong>Rata-rata Nilai Akhir:</strong> {{ number_format($overallAverage, 2) }}</p>
        @endif
        @if ($config['show_rank'] ?? false)
            <p><strong>Peringkat:</strong> {{ $rank ?? '-' }}</p>
        @endif
    </div>

    @if ($config['show_attendance_summary'] ?? true)
        <div class="summary">
            <p><strong>Ringkasan Kehadiran:</strong></p>
            <p>Sakit: {{ $attendanceSummary['sakit'] ?? 0 }} | Izin: {{ $attendanceSummary['izin'] ?? 0 }} | Alpha: {{ $attendanceSummary['alpha'] ?? 0 }}</p>
        </div>
    @endif

    @if ($config['footer_notes'] ?? '')
        <div class="catatan">{{ $config['footer_notes'] }}</div>
    @endif

    <table class="ttd">
        <tr>
            @foreach ($config['signatures'] ?? [['label' => 'Kepala Sekolah', 'field' => 'kepala_sekolah'], ['label' => 'Wali Kelas', 'field' => 'wali_kelas'], ['label' => 'Siswa', 'field' => 'siswa']] as $signature)
            <td>
                <div class="jabatan">{{ $signature['label'] }}</div>
                <br><br><br>
                <u>{{ $signature['field'] === 'kepala_sekolah' ? ($school->kepala_sekolah ?? '__________________') : ($signature['field'] === 'wali_kelas' ? ($waliKelas ?? '__________________') : ($student->nama_lengkap)) }}</u>
            </td>
            @endforeach
        </tr>
    </table>
</body>
</html>
