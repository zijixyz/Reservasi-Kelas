<!DOCTYPE html>
<html>
<head>
    <title>Bukti Peminjaman</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 14px; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 20px; }
        .header p { margin: 5px 0 0; font-size: 12px; color: #666; }
        .content { margin-bottom: 30px; }
        .content table { width: 100%; border-collapse: collapse; }
        .content td { padding: 8px; vertical-align: top; }
        .content td:first-child { font-weight: bold; width: 150px; }
        .footer { margin-top: 50px; text-align: right; font-size: 12px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>SIRKEL - Sistem Informasi Peminjaman Kelas</h1>
        <p>Universitas Jember | Fakultas Ilmu Komputer</p>
    </div>

    <div class="content">
        <h3 style="text-align: center; margin-bottom: 20px;">BUKTI PEMINJAMAN RUANGAN</h3>
        <table>
            <tr>
                <td>ID Peminjaman</td>
                <td>: {{ $peminjaman->id_peminjaman }}</td>
            </tr>
            <tr>
                <td>Nama Peminjam</td>
                <td>: {{ $peminjaman->nama_peminjam }}</td>
            </tr>
            <tr>
                <td>NIM</td>
                <td>: {{ $peminjaman->nim }}</td>
            </tr>
            <tr>
                <td>Organisasi</td>
                <td>: {{ $peminjaman->user->organisasi ?? '-' }}</td>
            </tr>
            <tr>
                <td>Ruangan</td>
                <td>: {{ $peminjaman->kelas->nama_kelas }}</td>
            </tr>
            <tr>
                <td>Tanggal Peminjaman</td>
                <td>: {{ \Carbon\Carbon::parse($peminjaman->tanggal)->format('d F Y') }}</td>
            </tr>
            <tr>
                <td>Waktu</td>
                <td>: {{ $peminjaman->jam_mulai }} - {{ $peminjaman->jam_selesai }}</td>
            </tr>
            <tr>
                <td>Tujuan/Keperluan</td>
                <td>: {{ $peminjaman->keperluan }}</td>
            </tr>
            <tr>
                <td>Status</td>
                <td>: {{ ucfirst($peminjaman->status) }}</td>
            </tr>
        </table>
    </div>

    <div class="footer">
        Dicetak pada: {{ \Carbon\Carbon::now()->format('d F Y H:i') }} <br>
        Tanda Tangan Pengelola
        <br><br><br><br>
        ( .................................. )
    </div>
</body>
</html>
