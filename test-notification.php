<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\Election;
use App\Notifications\VotingOpenedNotification;
use Illuminate\Support\Facades\Notification;

echo "🧪 Testing Notification System...\n\n";

// 1. Cek election
$election = Election::first();
if (!$election) {
    echo "❌ Tidak ada election. Jalankan: php artisan migrate:fresh --seed\n";
    exit(1);
}
echo "✅ Election: {$election->title}\n";
echo "   Status: {$election->status}\n\n";

// 2. Cek siswa
$students = User::where('role_id', 3)->get();
echo "✅ Total siswa: {$students->count()}\n\n";

// 3. Kirim notifikasi
echo "📤 Mengirim notifikasi...\n";
Notification::send($students, new VotingOpenedNotification($election));
echo "✅ Notifikasi terkirim ke {$students->count()} siswa!\n\n";

// 4. Cek hasil
$siswa = User::find(3);
echo "👤 Cek siswa pertama: {$siswa->name}\n";
echo "   Email: {$siswa->email}\n";
echo "   Total notifikasi: {$siswa->notifications->count()}\n";
echo "   Belum dibaca: {$siswa->unreadNotifications->count()}\n\n";

// 5. Tampilkan notifikasi terakhir
if ($siswa->notifications->count() > 0) {
    $notif = $siswa->notifications->first();
    echo "📬 Notifikasi terakhir:\n";
    echo "   Judul: {$notif->data['title']}\n";
    echo "   Pesan: {$notif->data['message']}\n";
    echo "   Waktu: {$notif->created_at->diffForHumans()}\n";
    echo "   Status: " . ($notif->read_at ? "Sudah dibaca" : "Belum dibaca") . "\n\n";
}

echo "✅ Test selesai!\n\n";
echo "🎯 Langkah selanjutnya:\n";
echo "1. Jalankan: php artisan serve\n";
echo "2. Buka: http://127.0.0.1:8000/voting\n";
echo "3. Login: siswa1@osis.sch.id / password\n";
echo "4. Lihat bell icon 🔔 dengan badge merah\n";
echo "5. Klik bell untuk lihat notifikasi\n";
