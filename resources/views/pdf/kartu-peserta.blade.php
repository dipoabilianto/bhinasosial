<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Kartu Peserta PPDB</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; }
        .card { border: 2px solid #2563eb; border-radius: 12px; padding: 24px; max-width: 400px; margin: 0 auto; }
        .header { text-align: center; border-bottom: 1px dashed #ccc; padding-bottom: 16px; margin-bottom: 16px; }
        .header h1 { font-size: 18px; margin: 0 0 4px; color: #2563eb; }
        .header h2 { font-size: 14px; margin: 0; color: #666; font-weight: normal; }
        .field { margin-bottom: 8px; font-size: 13px; }
        .field .label { color: #666; display: inline-block; width: 120px; }
        .field .value { font-weight: bold; }
        .footer { text-align: center; margin-top: 16px; padding-top: 16px; border-top: 1px dashed #ccc; font-size: 11px; color: #999; }
    </style>
</head>
<body>
    <div class="card">
        <div class="header">
            <h1>{{ $school?->nama_sekolah ?? 'PPDB' }}</h1>
            <h2>Kartu Peserta PPDB {{ now()->format('Y') }}</h2>
        </div>

        <div class="field">
            <span class="label">No. Pendaftaran</span>
            <span class="value">{{ $registration->nomor_pendaftaran }}</span>
        </div>
        <div class="field">
            <span class="label">No. Ujian</span>
            <span class="value">{{ $registration->nomor_ujian ?? '-' }}</span>
        </div>
        <div class="field">
            <span class="label">Nama Lengkap</span>
            <span class="value">{{ $registration->nama_lengkap }}</span>
        </div>
        <div class="field">
            <span class="label">Tempat, Tgl Lahir</span>
            <span class="value">{{ $registration->tempat_lahir }}, {{ $registration->tanggal_lahir?->format('d/m/Y') }}</span>
        </div>
        <div class="field">
            <span class="label">Jenis Kelamin</span>
            <span class="value">{{ $registration->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
        </div>
        <div class="field">
            <span class="label">Asal Sekolah</span>
            <span class="value">{{ $registration->asal_sekolah ?? '-' }}</span>
        </div>
        <div class="field">
            <span class="label">Jalur</span>
            <span class="value">{{ $registration->jalur_pendaftaran }}</span>
        </div>

        <div class="footer">
            Kartu ini adalah bukti peserta PPDB. Simpan dengan baik.
        </div>
    </div>
</body>
</html>
