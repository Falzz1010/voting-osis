<x-filament-widgets::widget>
    <x-filament::section>
        @php
            $election = $this->getActiveElection();
        @endphp

        <div class="space-y-4">
            <div>
                <h3 class="text-base font-semibold leading-6 text-gray-900 dark:text-white">
                    📄 Cetak Berita Acara Pemilihan
                </h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Download laporan hasil pemilihan dalam format PDF
                </p>
            </div>

            @if($election)
                <div class="overflow-hidden rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800">
                    <div class="px-4 py-5 sm:p-6">
                        <div class="sm:flex sm:items-start sm:justify-between">
                            <div>
                                <h4 class="text-sm font-medium text-gray-900 dark:text-white">
                                    {{ $election->title }}
                                </h4>
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                    Periode: {{ $election->start_date->format('d M Y') }} - {{ $election->end_date->format('d M Y') }}
                                </p>
                            </div>
                        </div>
                        <div class="mt-5">
                            <a href="{{ route('export.election.pdf', $election->id) }}" 
                               target="_blank"
                               class="inline-flex w-full items-center justify-center rounded-md bg-amber-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-amber-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-600">
                                <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                Download Berita Acara (PDF)
                            </a>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center rounded-lg border-2 border-dashed border-gray-300 dark:border-gray-600 p-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <h3 class="mt-2 text-sm font-semibold text-gray-900 dark:text-white">Tidak ada pemilihan aktif</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Berita acara akan tersedia saat ada pemilihan yang sedang berlangsung.</p>
                </div>
            @endif
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
