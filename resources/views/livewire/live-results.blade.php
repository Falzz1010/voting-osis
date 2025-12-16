<div class="min-h-screen bg-gray-50 py-8 px-4" wire:poll.5s="refreshResults">
    <div class="max-w-7xl mx-auto">
        
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center gap-2 mb-3">
                <div class="w-2 h-2 bg-red-500 rounded-full animate-pulse"></div>
                <span class="text-sm font-medium text-gray-600">LIVE</span>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">
                Hasil Pemilihan
            </h1>
            @if($election)
                <p class="text-gray-600">{{ $election->title }}</p>
                <p class="text-sm text-gray-500 mt-1">
                    {{ $election->start_date->format('d M Y') }} - {{ $election->end_date->format('d M Y') }}
                </p>
            @endif
        </div>

        @if(!$election)
            <!-- No Election -->
            <div class="text-center py-20">
                <div class="text-6xl mb-4">🗳️</div>
                <h2 class="text-2xl font-semibold text-gray-700 mb-2">Tidak Ada Pemilihan Aktif</h2>
                <p class="text-gray-500">Hasil pemilihan akan ditampilkan di sini saat pemilihan berlangsung</p>
            </div>
        @else
            <!-- Stats Cards - Simple -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                <div class="bg-white rounded-lg shadow p-4">
                    <p class="text-sm text-gray-600 mb-1">Total Suara</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($totalVotes) }}</p>
                </div>
                <div class="bg-white rounded-lg shadow p-4">
                    <p class="text-sm text-gray-600 mb-1">Total Pemilih</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($totalVoters) }}</p>
                </div>
                <div class="bg-white rounded-lg shadow p-4">
                    <p class="text-sm text-gray-600 mb-1">Partisipasi</p>
                    <p class="text-2xl font-bold text-indigo-600">{{ $participationRate }}%</p>
                </div>
            </div>

            <!-- Candidates Results - Simple -->
            <div class="space-y-4">
                @foreach($candidates as $index => $candidate)
                    <div class="bg-white rounded-lg shadow p-5">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center gap-3">
                                <!-- Ranking -->
                                <div class="text-2xl">
                                    @if($index === 0) 🥇
                                    @elseif($index === 1) 🥈
                                    @elseif($index === 2) 🥉
                                    @else <span class="text-gray-400">{{ $index + 1 }}</span>
                                    @endif
                                </div>
                                <!-- Info -->
                                <div>
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="bg-indigo-600 text-white text-xs font-bold px-2 py-1 rounded">
                                            No. {{ $candidate->nomor_urut }}
                                        </span>
                                        @if($index === 0 && $totalVotes > 0)
                                            <span class="bg-green-100 text-green-700 text-xs font-semibold px-2 py-1 rounded">
                                                LEADING
                                            </span>
                                        @endif
                                    </div>
                                    <h3 class="text-lg font-bold text-gray-900">{{ $candidate->nama_ketua }}</h3>
                                    <p class="text-sm text-gray-600">& {{ $candidate->nama_wakil }}</p>
                                </div>
                            </div>
                            <!-- Votes -->
                            <div class="text-right">
                                <p class="text-2xl font-bold text-indigo-600">{{ number_format($candidate->votes_count) }}</p>
                                <p class="text-xs text-gray-500">suara</p>
                            </div>
                        </div>
                        
                        <!-- Progress Bar -->
                        <div class="flex items-center gap-3">
                            <div class="flex-1 bg-gray-200 rounded-full h-2">
                                <div class="bg-indigo-600 h-2 rounded-full transition-all duration-500"
                                    style="width: {{ $candidate->percentage }}%">
                                </div>
                            </div>
                            <span class="text-sm font-semibold text-gray-700 min-w-[50px] text-right">{{ $candidate->percentage }}%</span>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Footer -->
            <div class="mt-8 text-center">
                <div class="inline-flex items-center gap-2 text-sm text-gray-500">
                    <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                    <span>Update otomatis setiap 5 detik</span>
                </div>
                <p class="text-xs text-gray-400 mt-3">© 2025 OSIS Voting System</p>
            </div>
        @endif
    </div>
</div>
