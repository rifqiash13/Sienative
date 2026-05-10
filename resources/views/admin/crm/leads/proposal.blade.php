<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proposal - {{ $lead->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { font-size: 14pt; color: #000; background: #fff; }
            .print-exact { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            @page { margin: 2cm; }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 font-sans tracking-tight min-h-screen">
    
    <!-- Action Bar -->
    <div class="no-print bg-white border-b border-slate-200 px-6 py-4 flex justify-between items-center sticky top-0 shadow-sm z-10">
        <div>
            <span class="text-sm font-bold text-slate-800">Preview Proposal PDF</span>
            <span class="text-xs text-slate-500 ml-2">Gunakan fitur Print browser dan Save as PDF.</span>
        </div>
        <div class="flex gap-3">
            <button onclick="window.close()" class="px-4 py-2 text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg transition">Tutup</button>
            <button onclick="window.print()" class="px-6 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg shadow-md transition flex gap-2 items-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Print / Save PDF
            </button>
        </div>
    </div>

    <!-- Document Wrapper -->
    <div class="max-w-4xl mx-auto my-8 sm:my-12 bg-white shadow-xl min-h-[29.7cm] origin-top">
        <div class="p-12 sm:p-20 print-exact outline-none">
            
            <!-- HEADER -->
            <div class="flex justify-between items-start border-b-2 border-slate-800 pb-8 mb-10">
                <div>
                    <!-- Replace with real logo if exists -->
                    <div class="text-4xl font-extrabold tracking-tighter text-indigo-700 mb-1">SIENATIVE</div>
                    <div class="text-xs font-bold tracking-widest text-slate-400 uppercase">Tech & Digital Agency</div>
                </div>
                <div class="text-right text-sm text-slate-600">
                    <p class="font-bold text-slate-800 text-2xl mb-2">QUOTATION</p>
                    <p class="mb-1">Tanggal: {{ date('d F Y') }}</p>
                    <p>Berlaku S/D: {{ date('d F Y', strtotime('+14 days')) }}</p>
                    <p class="mt-2 text-xs">Reff: {{ strtoupper(substr(md5($lead->id), 0, 8)) }}</p>
                </div>
            </div>

            <!-- CLIENT INFO -->
            <div class="flex justify-between mb-12">
                <div class="w-1/2">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Ditujukan Kepada:</h3>
                    @if($lead->contact)
                        <p class="font-bold text-lg text-slate-800">{{ $lead->contact->first_name }} {{ $lead->contact->last_name }}</p>
                        @if($lead->contact->job_title)<p class="text-sm text-slate-600">{{ $lead->contact->job_title }}</p>@endif
                        @if($lead->contact->company)
                            <p class="font-bold text-slate-700 mt-2">{{ $lead->contact->company->name }}</p>
                            @if($lead->contact->company->address)
                                <p class="text-sm text-slate-500 max-w-xs mt-1">{{ $lead->contact->company->address }}</p>
                            @endif
                        @endif
                    @else
                        <p class="text-slate-500 italic">Data Klien Belum Lengkap</p>
                    @endif
                </div>
                <div class="w-1/3 text-right">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Dari:</h3>
                    <p class="font-bold text-slate-800">PT Sienative Digital Indonesia</p>
                    <p class="text-sm text-slate-500 mt-1 max-w-[200px] ml-auto">Jl. Teknologi No.123, SCBD, Jakarta Selatan, 12190</p>
                    <p class="text-sm text-slate-500 mt-1">hello@sienative.co.id</p>
                </div>
            </div>

            <!-- PROJECT SPECS -->
            <div class="mb-12">
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Nama Proyek:</h3>
                <h2 class="text-2xl font-bold text-slate-800">{{ $lead->title }}</h2>
                <div class="mt-4 p-4 bg-slate-50 border border-slate-100 rounded-lg text-sm text-slate-700 leading-relaxed whitespace-pre-wrap">{{ $lead->description ?? 'Detail proyek akan disesuaikan dengan scoping dan analisa kebutuhan klien secara mendetail.' }}</div>
            </div>

            <!-- PRICING TABLE -->
            <table class="w-full mb-12 text-left border-collapse">
                <thead>
                    <tr class="border-b-2 border-slate-800 text-sm">
                        <th class="py-3 font-bold text-slate-800 uppercase tracking-widest">Deskripsi Layanan / Termin</th>
                        <th class="py-3 font-bold text-slate-800 uppercase tracking-widest text-right">Estimasi Biaya</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-b border-slate-200">
                        <td class="py-4">
                            <p class="font-bold text-slate-800">Paket Pengembangan / Solusi Digital</p>
                            <p class="text-xs text-slate-500 mt-1">Estimasi biaya total pengerjaan proyek sesuai dengan requirement awal yang disepakati.</p>
                        </td>
                        <td class="py-4 text-right font-medium text-slate-800">
                            Rp {{ number_format($lead->value, 0, ',', '.') }}
                        </td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <td class="py-4 text-right font-bold text-slate-800 uppercase tracking-widest">Grand Total</td>
                        <td class="py-4 text-right font-bold text-2xl text-indigo-700">Rp {{ number_format($lead->value, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>

            <!-- T&C -->
            <div class="mb-16">
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Syarat & Ketentuan:</h3>
                <ul class="list-disc list-inside text-xs text-slate-600 space-y-1">
                    <li>Harga di atas merupakan estimasi awal dan dapat berubah jika ada penambahan fitur (Change Request).</li>
                    <li>Sistem pembayaran DP 50% sebelum pengerjaan, dan 50% setelah proyek selesai (UAT).</li>
                    <li>Proyek dikerjakan setelah Quotation ditandatangani dan DP diterima.</li>
                </ul>
            </div>

            <!-- SIGNATURE -->
            <div class="flex justify-between items-end mt-20 pt-8">
                <div class="w-1/3 text-center">
                    <p class="text-sm font-bold text-slate-800 mb-16">Disetujui Oleh (Klien),</p>
                    <div class="border-b border-slate-400 w-full mb-2"></div>
                    <p class="text-xs text-slate-500">{{ $lead->contact ? $lead->contact->first_name . ' ' . $lead->contact->last_name : 'Nama Klien' }}</p>
                </div>
                <div class="w-1/3 text-center">
                    <p class="text-sm font-bold text-slate-800 mb-16">Hormat Kami,</p>
                    <div class="border-b border-slate-400 w-full mb-2"></div>
                    <p class="text-xs text-slate-500">Direktur / Manajemen Sienative</p>
                </div>
            </div>

        </div>
    </div>
</body>
</html>
