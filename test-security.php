<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Vote;
use App\Models\User;
use Illuminate\Support\Facades\DB;

echo "🔒 Testing Security Features...\n\n";

// 1. Check Token Unik
echo "1️⃣ Token Voting Unik\n";
$votes = Vote::all();
$tokens = $votes->pluck('voting_token')->unique();
echo "   Total votes: {$votes->count()}\n";
echo "   Unique tokens: {$tokens->count()}\n";
if ($votes->count() === $tokens->count()) {
    echo "   ✅ Semua token unik!\n\n";
} else {
    echo "   ❌ Ada token duplicate!\n\n";
}

// 2. Check IP Tracking
echo "2️⃣ IP Address Tracking\n";
$votesWithIP = Vote::whereNotNull('ip_address')->count();
echo "   Votes with IP: {$votesWithIP} / {$votes->count()}\n";
if ($votesWithIP === $votes->count()) {
    echo "   ✅ Semua vote punya IP address!\n\n";
} else {
    echo "   ⚠️  Ada vote tanpa IP address\n\n";
}

// 3. Check Device Tracking
echo "3️⃣ Device Tracking (User Agent)\n";
$votesWithUA = Vote::whereNotNull('user_agent')->count();
echo "   Votes with User Agent: {$votesWithUA} / {$votes->count()}\n";
if ($votesWithUA === $votes->count()) {
    echo "   ✅ Semua vote punya user agent!\n\n";
} else {
    echo "   ⚠️  Ada vote tanpa user agent\n\n";
}

// 4. Check Duplicate Votes
echo "4️⃣ Database Constraint (Anti Duplicate)\n";
$duplicates = DB::table('votes')
    ->select('user_id', DB::raw('COUNT(*) as count'))
    ->groupBy('user_id')
    ->having('count', '>', 1)
    ->get();
echo "   Duplicate votes: {$duplicates->count()}\n";
if ($duplicates->count() === 0) {
    echo "   ✅ Tidak ada duplicate vote!\n\n";
} else {
    echo "   ❌ Ada user yang vote lebih dari 1x!\n\n";
}

// 5. Check Timestamps
echo "5️⃣ Log Aktivitas (Timestamps)\n";
$votesWithTime = Vote::whereNotNull('created_at')->count();
echo "   Votes with timestamp: {$votesWithTime} / {$votes->count()}\n";
if ($votesWithTime === $votes->count()) {
    echo "   ✅ Semua vote punya timestamp!\n\n";
} else {
    echo "   ❌ Ada vote tanpa timestamp!\n\n";
}

// 6. Voting Timeline
echo "6️⃣ Voting Timeline\n";
if ($votes->count() > 0) {
    $firstVote = Vote::orderBy('created_at')->first();
    $lastVote = Vote::orderBy('created_at', 'desc')->first();
    echo "   First vote: {$firstVote->created_at->format('d M Y H:i:s')}\n";
    echo "   Last vote: {$lastVote->created_at->format('d M Y H:i:s')}\n";
    echo "   Duration: {$firstVote->created_at->diffForHumans($lastVote->created_at, true)}\n\n";
}

// 7. IP Distribution
echo "7️⃣ IP Address Distribution\n";
$ipStats = DB::table('votes')
    ->select('ip_address', DB::raw('COUNT(*) as count'))
    ->groupBy('ip_address')
    ->orderBy('count', 'desc')
    ->limit(5)
    ->get();
foreach ($ipStats as $stat) {
    echo "   {$stat->ip_address}: {$stat->count} vote(s)\n";
}
echo "\n";

// 8. Security Score
echo "🎯 Security Score\n";
$score = 0;
$maxScore = 5;

if ($votes->count() === $tokens->count()) $score++;
if ($votesWithIP === $votes->count()) $score++;
if ($votesWithUA === $votes->count()) $score++;
if ($duplicates->count() === 0) $score++;
if ($votesWithTime === $votes->count()) $score++;

$percentage = ($score / $maxScore) * 100;
echo "   Score: {$score}/{$maxScore} ({$percentage}%)\n";

if ($percentage === 100) {
    echo "   ✅ PERFECT! Sistem 100% aman!\n\n";
} elseif ($percentage >= 80) {
    echo "   ✅ GOOD! Sistem cukup aman\n\n";
} else {
    echo "   ⚠️  WARNING! Ada masalah security\n\n";
}

// Summary
echo "📊 Summary\n";
echo "   Total votes: {$votes->count()}\n";
echo "   Unique voters: " . Vote::distinct('user_id')->count() . "\n";
echo "   Unique tokens: {$tokens->count()}\n";
echo "   Votes with IP: {$votesWithIP}\n";
echo "   Votes with UA: {$votesWithUA}\n";
echo "   Duplicate votes: {$duplicates->count()}\n";
echo "   Security score: {$percentage}%\n\n";

echo "✅ Security test selesai!\n";
