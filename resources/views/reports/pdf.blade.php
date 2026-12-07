<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Laporan Pengaduan</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        .header { text-align: center; margin-bottom: 16px; border-bottom: 2px solid #0d6efd; padding-bottom: 8px; }
        .header h2 { margin: 0; font-size: 16px; }
        .header p { margin: 3px 0 0; font-size: 10px; color: #555; }
        .meta { margin-bottom: 12px; font-size: 10px; }
        .summary { margin-bottom: 12px; }
        .summary span { display: inline-block; margin-right: 14px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 6px; text-align: left; }
        th { background-color: #f0f4f8; font-weight: bold; }
        .text-center { text-align: center; }
        .footer { margin-top: 20px; text-align: right; font-size: 10px; color: #555; }
    </style>
</head>
<body>
    <div class="header">
        <h2>REKAPITULASI LAPORAN PENGADUAN MASYARAKAT &amp; MAHASISWA (SIPEMAS)</h2>
        <p>Dicetak pada: {{ now()->format('d/m/Y H:i') }} WIB</p>
    </div>

    <div class="meta">
        <strong>Filter:</strong>
        Periode: {{ $filters['start_date'] ?: 'Awal' }} s/d {{ $filters['end_date'] ?: 'Sekarang' }} |
        Status: {{ $filters['status'] ? ucfirst($filters['status']) : 'Semua' }}
    </div>

    <div class="summary">
        <span>Total: {{ $summary['total'] }}</span>
        <span>Menunggu: {{ $summary['menunggu'] }}</span>
        <span>Diproses: {{ $summary['diproses'] }}</span>
        <span>Selesai: {{ $summary['selesai'] }}</span>
        <span>Ditolak: {{ $summary['ditolak'] }}</span>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" width="4%">No</th>
                <th width="16%">No. Tiket</th>
                <th width="13%">Tanggal</th>
                <th width="16%">Pelapor</th>
                <th width="16%">Kategori</th>
                <th width="25%">Judul Aduan</th>
                <th width="10%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($complaints as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $item->ticket_code }}</td>
                    <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $item->user->name }}</td>
                    <td>{{ $item->category->name }}</td>
                    <td>{{ $item->title }}</td>
                    <td>{{ $item->statusLabel() }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data aduan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        SIPEMAS &copy; {{ date('Y') }}
    </div>
</body>
</html>
