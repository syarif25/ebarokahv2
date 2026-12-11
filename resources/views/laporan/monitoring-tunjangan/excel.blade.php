<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Monitoring Tunjangan Umana</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; font-size: 10pt; color: #000; }
        .header-title { text-align: center; font-size: 14pt; font-weight: bold; }
        .header-sub { text-align: center; font-size: 11pt; font-weight: bold; }
        .data-table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        .data-table th, .data-table td { border: 1px solid #000; padding: 5px 8px; font-size: 10pt; vertical-align: middle; }
        .data-table th { background-color: #d1fae5; font-weight: bold; text-align: center; }
        .text-center { text-align: center; }
        .text-format { mso-number-format: "\@"; }
    </style>
</head>
<body>
    <table>
        <tr><td colspan="10" class="header-title">PONDOK PESANTREN SALAFIYAH SYAFI'IYAH SUKOREJO</td></tr>
        <tr><td colspan="10" class="header-sub">MONITORING DATA TUNJANGAN UMANA'</td></tr>
        <tr><td colspan="10"></td></tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th>No</th>
                <th>NIK</th>
                <th>Nama Lengkap</th>
                <th>Kategori</th>
                <th>Lembaga</th>
                <th>Jabatan / IK</th>
                <th>Sertifikasi</th>
                <th>Status Menikah</th>
                <th>Tunkel</th>
                <th>Tunj Anak</th>
                <th>Tunj MP</th>
                <th>Kehormatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($list as $i => $row)
                @php
                    $nama = trim(($row->gelar_depan ? $row->gelar_depan . ' ' : '') . $row->nama_lengkap . ($row->gelar_belakang ? ', ' . $row->gelar_belakang : ''));
                @endphp
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td class="text-format">{{ $row->nik }}</td>
                    <td>{{ $nama }}</td>
                    <td class="text-center">{{ $row->kategori }}</td>
                    <td>{{ $row->nama_lembaga }}</td>
                    <td class="text-center">{{ $row->jabatan_ik }}</td>
                    <td class="text-center">{{ $row->status_sertifikasi ?: 'Belum' }}</td>
                    <td class="text-center">{{ $row->status_nikah ?: '-' }}</td>
                    <td class="text-center">{{ $row->tunj_kel ?: 'Tidak' }}</td>
                    <td class="text-center">{{ $row->tunj_anak ?: 'Tidak' }}</td>
                    <td class="text-center">{{ $row->tunj_mp ?: '-' }}</td>
                    <td class="text-center">{{ $row->kehormatan ?: 'Tidak' }}</td>
                </tr>
            @empty
                <tr><td colspan="11" class="text-center">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
