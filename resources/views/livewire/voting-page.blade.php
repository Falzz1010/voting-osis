<div class="min-h-screen bg-gray-50 py-6 px-4" wire:poll.5s="refreshNotifications">
    <div class="max-w-6xl mx-auto">
        <!-- Simple Header -->
        <div class="bg-white rounded-lg shadow p-4 mb-6 flex justify-between items-center">
            <div>
                <p class="font-semibold text-gray-900">{{ Auth::user()->name }}</p>
                @if(Auth::user()->nis)
                    <p class="text-sm text-gray-500">NIS: {{ Auth::user()->nis }} • {{ Auth::user()->kelas }}</p>
                @endif
            </div>
            <div class="flex items-center gap-4">
                <!-- Notification Bell -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="relative p-2 text-gray-600 hover:text-indigo-600 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                        @if($unreadCount > 0)
                            <span class="absolute top-0 right-0 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">{{ $unreadCount }}</span>
                        @endif
                    </button>
                    
                    <!-- Notification Dropdown -->
                    <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-xl border z-50" style="display: none;">
                        <div class="p-3 border-b flex justify-between items-center">
                            <h3 class="font-semibold text-gray-900">Notifikasi</h3>
                            @if($unreadCount > 0)
                                <button wire:click="markAllAsRead" class="text-xs text-indigo-600 hover:text-indigo-700">Tandai Semua Dibaca</button>
                            @endif
                        </div>
                        <div class="max-h-96 overflow-y-auto">
                            @forelse($notifications as $notification)
                                <div class="p-3 border-b hover:bg-gray-50 {{ $notification->read_at ? 'bg-white' : 'bg-indigo-50' }}">
                                    <div class="flex justify-between items-start mb-1">
                                        <p class="font-semibold text-sm text-gray-900">{{ $notification->data['title'] ?? 'Notifikasi' }}</p>
                                        @if(!$notification->read_at)
                                            <button wire:click="markAsRead('{{ $notification->id }}')" class="text-xs text-indigo-600">✓</button>
                                        @endif
                                    </div>
                                    <p class="text-sm text-gray-600">{{ $notification->data['message'] ?? '' }}</p>
                                    <p class="text-xs text-gray-400 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                                </div>
                            @empty
                                <div class="p-6 text-center text-gray-500">
                                    <svg class="w-12 h-12 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                                    </svg>
                                    <p class="text-sm">Tidak ada notifikasi</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
                
                <form method="POST" action="/logout">
                    @csrf
                    <button type="submit" class="text-sm text-red-600 hover:text-red-700 font-medium">
                        Keluar
                    </button>
                </form>
            </div>
        </div>

        <!-- Simple Title -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Pemilihan Ketua OSIS</h1>
            @if($election)
                <p class="text-gray-600">{{ $election->title }}</p>
                <p class="text-sm text-gray-500 mt-1">
                    Berakhir: {{ $election->end_date->format('d M Y H:i') }}
                </p>
                
                <!-- Simple Countdown -->
                @if($timeRemaining && !$isExpired)
                    <div class="mt-6 inline-block bg-white rounded-lg shadow p-4" x-data="countdown()" x-init="startCountdown()">
                        <p class="text-xs text-gray-600 mb-2 font-medium">Waktu Tersisa</p>
                        <div class="flex gap-3">
                            <div class="text-center">
                                <div class="bg-indigo-600 text-white rounded px-3 py-2 min-w-[60px]">
                                    <div class="text-2xl font-bold" x-text="days">{{ $timeRemaining['days'] }}</div>
                                </div>
                                <div class="text-xs text-gray-600 mt-1">Hari</div>
                            </div>
                            <div class="text-center">
                                <div class="bg-indigo-600 text-white rounded px-3 py-2 min-w-[60px]">
                                    <div class="text-2xl font-bold" x-text="hours">{{ $timeRemaining['hours'] }}</div>
                                </div>
                                <div class="text-xs text-gray-600 mt-1">Jam</div>
                            </div>
                            <div class="text-center">
                                <div class="bg-indigo-600 text-white rounded px-3 py-2 min-w-[60px]">
                                    <div class="text-2xl font-bold" x-text="minutes">{{ $timeRemaining['minutes'] }}</div>
                                </div>
                                <div class="text-xs text-gray-600 mt-1">Menit</div>
                            </div>
                            <div class="text-center">
                                <div class="bg-indigo-600 text-white rounded px-3 py-2 min-w-[60px]">
                                    <div class="text-2xl font-bold" x-text="seconds">{{ $timeRemaining['seconds'] }}</div>
                                </div>
                                <div class="text-xs text-gray-600 mt-1">Detik</div>
                            </div>
                        </div>
                    </div>
                @elseif($isExpired)
                    <div class="mt-6 inline-block bg-red-50 border border-red-200 text-red-700 rounded-lg px-6 py-3">
                        <span class="font-medium">Waktu pemilihan telah berakhir</span>
                    </div>
                @endif
            @endif
        </div>
        
        <script>
            function countdown() {
                return {
                    days: {{ $timeRemaining['days'] ?? 0 }},
                    hours: {{ $timeRemaining['hours'] ?? 0 }},
                    minutes: {{ $timeRemaining['minutes'] ?? 0 }},
                    seconds: {{ $timeRemaining['seconds'] ?? 0 }},
                    interval: null,
                    
                    startCountdown() {
                        this.interval = setInterval(() => {
                            if (this.seconds > 0) {
                                this.seconds--;
                            } else if (this.minutes > 0) {
                                this.minutes--;
                                this.seconds = 59;
                            } else if (this.hours > 0) {
                                this.hours--;
                                this.minutes = 59;
                                this.seconds = 59;
                            } else if (this.days > 0) {
                                this.days--;
                                this.hours = 23;
                                this.minutes = 59;
                                this.seconds = 59;
                            } else {
                                clearInterval(this.interval);
                                window.location.reload();
                            }
                        }, 1000);
                    }
                }
            }
        </script>

        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
                {{ session('error') }}
            </div>
        @endif

        @if(!$election)
            <div class="text-center py-12 bg-white rounded-lg shadow">
                <div class="text-6xl mb-4">🗳️</div>
                <h2 class="text-2xl font-semibold text-gray-700">Tidak Ada Pemilihan Aktif</h2>
                <p class="text-gray-500 mt-2">Silakan tunggu pengumuman dari panitia.</p>
            </div>
        @elseif($hasVoted)
            <div class="text-center py-12 bg-white rounded-lg shadow">
                <div class="text-6xl mb-4">✅</div>
                <h2 class="text-2xl font-semibold text-green-600 mb-2">Terima Kasih Sudah Memilih!</h2>
                <p class="text-gray-600 mb-6">Suara Anda telah berhasil tersimpan</p>
                @if($votedCandidate)
                    <div class="inline-block bg-indigo-50 border border-indigo-200 rounded-lg p-6">
                        <div class="text-4xl font-bold text-indigo-600 mb-2">No. {{ $votedCandidate->nomor_urut }}</div>
                        <div class="text-xl font-semibold text-gray-900">{{ $votedCandidate->nama_ketua }}</div>
                        <div class="text-gray-600">& {{ $votedCandidate->nama_wakil }}</div>
                    </div>
                @endif
            </div>
        @else
            <!-- Simple Candidates Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($candidates as $candidate)
                    <div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden">
                        <!-- Nomor Urut -->
                        <div class="bg-indigo-600 text-white text-center py-3">
                            <div class="text-3xl font-bold">{{ $candidate->nomor_urut }}</div>
                            <div class="text-xs">NOMOR URUT</div>
                        </div>

                        <!-- Foto -->
                        @if($candidate->foto)
                            <img src="{{ Storage::url($candidate->foto) }}" alt="{{ $candidate->nama_ketua }}" class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-gray-100 flex items-center justify-center">
                                <span class="text-5xl">👤</span>
                            </div>
                        @endif

                        <!-- Info -->
                        <div class="p-4">
                            <div class="mb-3">
                                <p class="text-xs text-gray-500 mb-1">Ketua</p>
                                <h3 class="text-lg font-bold text-gray-900">{{ $candidate->nama_ketua }}</h3>
                                <p class="text-sm text-indigo-600">{{ $candidate->kelas_ketua }}</p>
                            </div>
                            
                            <div class="mb-3 pb-3 border-b">
                                <p class="text-xs text-gray-500 mb-1">Wakil</p>
                                <h4 class="text-base font-semibold text-gray-800">{{ $candidate->nama_wakil }}</h4>
                                <p class="text-sm text-indigo-600">{{ $candidate->kelas_wakil }}</p>
                            </div>

                            @if($candidate->visi)
                                <div class="mb-3">
                                    <p class="text-xs font-semibold text-gray-700 mb-1">Visi:</p>
                                    <p class="text-sm text-gray-600 line-clamp-2">{{ $candidate->visi }}</p>
                                </div>
                            @endif

                            @if($candidate->video_url)
                                <a href="{{ $candidate->video_url }}" target="_blank" class="text-sm text-indigo-600 hover:text-indigo-700 mb-3 inline-block">
                                    ▶ Lihat Video
                                </a>
                            @endif

                            <!-- Vote Button -->
                            <button 
                                wire:click="selectCandidate({{ $candidate->id }})"
                                class="w-full mt-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 rounded-lg transition">
                                PILIH KANDIDAT INI
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Simple Confirmation Modal -->
        @if($showConfirmation)
            <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
                <div class="bg-white rounded-lg shadow-xl max-w-md w-full p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Konfirmasi Pilihan</h3>
                    <p class="text-gray-700 mb-4">
                        Apakah Anda yakin memilih kandidat nomor urut 
                        <span class="font-bold text-indigo-600 text-2xl">{{ $candidates->find($selectedCandidate)->nomor_urut }}</span>?
                    </p>
                    <div class="bg-red-50 border border-red-200 rounded p-3 mb-6">
                        <p class="text-sm text-red-700">⚠️ Pilihan tidak dapat diubah setelah dikonfirmasi!</p>
                    </div>
                    <div class="flex gap-3">
                        <button 
                            wire:click="cancelVote"
                            class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-3 rounded-lg">
                            Batal
                        </button>
                        <button 
                            wire:click="confirmVote"
                            class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 rounded-lg">
                            Ya, Saya Yakin
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>


<script>
    // Real-time notification debugging
    document.addEventListener('livewire:initialized', () => {
        console.log('🔔 Livewire initialized - Notification polling active');
        
        Livewire.on('notification-refreshed', (event) => {
            console.log('🔄 Notifications refreshed at ' + event.time);
            console.log('📬 Unread count: ' + event.count);
        });
    });
    
    // Visual indicator for polling
    setInterval(() => {
        const badge = document.querySelector('.bg-red-500');
        if (badge) {
            console.log('✅ Badge found with count: ' + badge.textContent);
        }
    }, 5000);
</script>
