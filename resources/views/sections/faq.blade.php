{{-- FAQ Section --}}
<section id="faq" class="relative py-24 lg:py-32 overflow-hidden bg-slate-50">
    <div class="absolute top-0 left-0 w-96 h-96 bg-primary-100/20 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-accent-100/20 rounded-full blur-3xl translate-x-1/2 translate-y-1/2"></div>

    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-20" data-animate>
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary-50 text-xs font-bold text-primary-600 mb-6 border border-primary-100 uppercase tracking-widest">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                FAQ
            </div>
            <h2 class="text-3xl sm:text-5xl font-extrabold text-slate-900 mb-6">Pertanyaan yang <span class="gradient-text-blue">Sering Ditanyakan</span></h2>
            <div class="section-line mx-auto mb-8"></div>
            <p class="text-lg text-slate-600 leading-relaxed">Kami percaya transparansi adalah fondasi kepercayaan. Berikut jawaban atas pertanyaan yang paling sering kami terima.</p>
        </div>

        <div class="space-y-4" data-animate>
            @php
                $faqs = [
                    [
                        'q' => 'Apakah Sienative cocok untuk bisnis kecil atau hanya untuk perusahaan besar?',
                        'a' => 'Kami melayani bisnis dari berbagai skala — dari UMKM dengan 5 karyawan hingga korporasi dengan ratusan staf. Layanan kami bersifat modular, artinya Anda bisa memulai dari paket paling sederhana dan menambah cakupan seiring pertumbuhan bisnis. Yang penting bukan seberapa besar bisnis Anda hari ini, tapi seberapa serius Anda menjaga infrastruktur IT sebagai aset bisnis.'
                    ],
                    [
                        'q' => 'Apa perbedaan antara kontrak proyek dan kontrak retainer?',
                        'a' => 'Kontrak proyek adalah untuk pekerjaan satu kali dengan scope dan deliverable yang terdefenisi — misalnya membangun jaringan baru atau mengembangkan aplikasi. Kontrak retainer adalah layanan berkelanjutan di mana kami menjadi tim IT eksternal Anda: memantau, merawat, merespons insiden, dan mengirimkan laporan rutin setiap bulan. Sebagian besar klien kami memulai dengan proyek, kemudian melanjutkan dengan retainer untuk menjaga kualitas sistem jangka panjang.'
                    ],
                    [
                        'q' => 'Bagaimana jika ada masalah darurat di luar jam kerja?',
                        'a' => 'Untuk klien retainer Growth dan Enterprise, kami menyediakan jalur eskalasi insiden kritis yang aktif di luar jam kerja. Setiap insiden dikategorikan berdasarkan tingkat kegawatan (P1/P2/P3), dengan SLA response time yang tertulis jelas dalam kontrak. Anda tidak akan pernah menunggu berjam-jam ketika sistem kritis sedang down.'
                    ],
                    [
                        'q' => 'Apakah saya perlu memahami IT untuk bekerja sama dengan Sienative?',
                        'a' => 'Sama sekali tidak. Justru itulah kami ada. Tugas kami adalah menerjemahkan kompleksitas teknis menjadi keputusan bisnis yang Anda pahami. Laporan kami ditulis dengan bahasa bisnis — bukan jargon teknis. Setiap rekomendasi kami sertakan dengan konteks dampak bisnis dan estimasi biayanya.'
                    ],
                    [
                        'q' => 'Berapa lama waktu yang dibutuhkan untuk memulai?',
                        'a' => 'Setelah kontrak ditandatangani dan DP diterima, kami melakukan kick-off dalam 48 jam kerja. Untuk proyek infrastruktur, timeline implementasi bervariasi tergantung scope — biasanya 1–4 minggu untuk proyek standar. Untuk retainer, layanan monitoring dapat aktif dalam hari yang sama setelah kick-off.'
                    ],
                    [
                        'q' => 'Apakah ada biaya tersembunyi atau biaya tambahan yang tidak terduga?',
                        'a' => 'Tidak. Proposal kami mencakup semua biaya yang relevan — termasuk asumsi scope, batasan layanan, dan kondisi di luar scope yang akan dikenakan biaya tambahan. Transparansi bukan hanya nilai kami, melainkan cara kami melindungi kepercayaan Anda dalam jangka panjang.'
                    ],
                    [
                        'q' => 'Layanan apa yang bisa dilakukan secara remote dan mana yang memerlukan onsite?',
                        'a' => 'Mayoritas layanan kami dapat dilakukan secara remote: monitoring, cloud management, software deployment, DevOps, helpdesk, dan troubleshooting. Pekerjaan yang memerlukan kehadiran fisik meliputi: pemasangan jaringan dan hardware baru, onsite audit, dan kunjungan maintenance terjadwal. Kami selalu mendiskusikan mode delivery terbaik bersama Anda sebelum memulai.'
                    ],
                    [
                        'q' => 'Apakah data dan sistem kami aman jika dikelola oleh pihak eksternal?',
                        'a' => 'Keamanan adalah prioritas utama dalam setiap engagement kami. Kami menandatangani NDA sebelum akses apapun diberikan. Semua akses dikelola menggunakan prinsip least privilege — hanya hak akses yang benar-benar diperlukan. Kami juga mendokumentasikan seluruh kredensial dalam password manager terenkripsi yang hanya bisa diakses oleh tim yang berwenang.'
                    ]
                ];
            @endphp

            @foreach ($faqs as $index => $faq)
                <div class="group border border-slate-200 rounded-2xl bg-white overflow-hidden hover:border-primary-300 transition-all duration-300 shadow-sm hover:shadow-md">
                    <details class="w-full" {{ $index === 0 ? 'open' : '' }}>
                        <summary class="flex items-center justify-between cursor-pointer px-8 py-6 text-left list-none">
                            <span class="text-base sm:text-lg font-bold text-slate-800 pr-4 leading-tight group-hover:text-primary-600 transition-colors">{{ $faq['q'] }}</span>
                            <div class="w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center shrink-0 group-hover:bg-primary-50 transition-colors">
                                <svg class="w-5 h-5 text-slate-400 group-hover:text-primary-500 transition-transform duration-300 group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </div>
                        </summary>
                        <div class="px-8 pb-6 -mt-1">
                            <div class="h-px bg-slate-100 mb-5"></div>
                            <p class="text-slate-600 leading-relaxed">{{ $faq['a'] }}</p>
                        </div>
                    </details>
                </div>
            @endforeach
        </div>

        {{-- FAQ CTA --}}
        <div class="mt-16 text-center" data-animate>
            <a href="{{ route('contact') }}" class="inline-flex items-center gap-3 text-primary-600 font-bold hover:text-primary-700 transition group py-3 px-6 rounded-2xl hover:bg-primary-50">
                <span>Ada Pertanyaan Lain? Hubungi Kami Langsung</span>
                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4 4H3"/></svg>
            </a>
        </div>
    </div>
</section>

