<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Hasil Pemilihan</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .header { text-align: center; margin-bottom: 30px; }
        .header h1 { margin: 5px 0; }
        .info { margin: 20px 0; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #4F46E5; color: white; }
        .footer { margin-top: 50px; text-align: right; }
        .stats { background: #f3f4f6; padding: 15px; margin: 20px 0; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>BERITA ACARA PEMILIHAN</h1>
        <h2>{{ $election->title }}</h2>
        <p>{{ $election->description }}</p>
        <p>Periode: {{ $election->start_date->format('d M Y') }} - {{ $election->end_date->format('d M Y') }}</p>
    </div>

    <div class="stats">
        <strong>Statistik Pemilihan:</strong><br>
        Total Pemilih Terdaftar: {{ $totalVoters }} siswa<br>
        Total Suara Masuk: {{ $totalVotes }} suara<br>
        Partisipasi: {{ $totalVoters > 0 ? round(($totalVotes / $totalVoters) * 100, 2) : 0 }}%
    </div>

    <h3>Hasil Perolehan Suara:</h3>
    <table>
        <thead>
            <tr>
                <th>Ranking</th>
                <th>No. Urut</th>
                <th>Nama Ketua</th>
                <th>Nama Wakil</th>
                <th>Kelas</th>
                <th>Jumlah Suara</th>
                <th>Persentase</th>
            </tr>
        </thead>
        <tbody>
            @foreach($candidates as $index => $candidate)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $candidate->nomor_urut }}</td>
                <td>{{ $candidate->nama_ketua }}</td>
                <td>{{ $candidate->nama_wakil }}</td>
                <td>{{ $candidate->kelas_ketua }} / {{ $candidate->kelas_wakil }}</td>
                <td>{{ $candidate->votes_count }}</td>
                <td>{{ $totalVotes > 0 ? round(($candidate->votes_count / $totalVotes) * 100, 2) : 0 }}%</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @if($candidates->isNotEmpty() && $candidates->first()->votes_count > 0)
    <div style="background: #10B981; color: white; padding: 15px; margin: 20px 0; border-radius: 5px;">
        <strong>PEMENANG:</strong><br>
        Kandidat No. {{ $candidates->first()->nomor_urut }}<br>
        {{ $candidates->first()->nama_ketua }} & {{ $candidates->first()->nama_wakil }}<br>
        Dengan perolehan {{ $candidates->first()->votes_count }} suara ({{ $totalVotes > 0 ? round(($candidates->first()->votes_count / $totalVotes) * 100, 2) : 0 }}%)
    </div>
    @endif

    <div class="footer">
        <p>Dicetak pada: {{ now()->format('d M Y H:i') }}</p>
        <br><br>
        <p>_______________________</p>
        <p>Ketua Panitia Pemilihan</p>
    </div>
</body>
</html>
