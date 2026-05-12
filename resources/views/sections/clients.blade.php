{{-- Clients / Partners Section --}}
<section id="clients" class="relative py-20 overflow-hidden bg-white border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14" data-animate>
            <p class="text-sm font-semibold text-slate-400 uppercase tracking-widest mb-2">Dipercaya oleh Berbagai Perusahaan</p>
            <h3 class="text-xl font-bold text-slate-700">Klien & Partner Kami</h3>
        </div>

        {{-- Logo Grid --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-8 items-center" data-animate>
            @forelse ($clients as $client)
                <div class="flex flex-col items-center justify-center py-4 px-6 rounded-xl hover:bg-slate-50 transition-colors duration-300 group">
                    @if($client->logo_path)
                        <div class="w-16 h-16 rounded-2xl bg-slate-50 group-hover:bg-primary-50 border border-slate-200 group-hover:border-primary-200 flex items-center justify-center mb-2 transition-all duration-300 overflow-hidden p-2">
                            <img src="{{ \Illuminate\Support\Str::startsWith($client->logo_path, 'uploads/') ? asset($client->logo_path) : asset('storage/' . $client->logo_path) }}" alt="{{ $client->name }}" class="max-w-full max-h-full object-contain">
                        </div>
                    @else
                        <div class="w-16 h-16 rounded-2xl bg-slate-100 group-hover:bg-primary-50 border border-slate-200 group-hover:border-primary-200 flex items-center justify-center mb-2 transition-all duration-300">
                            <span class="text-xl font-bold text-slate-400 group-hover:text-primary-600 transition-colors">{{ strtoupper(substr($client->name, 0, 2)) }}</span>
                        </div>
                    @endif
                    <span class="text-xs text-slate-400 font-medium">{{ $client->name }}</span>
                </div>
            @empty
                @php
                    $placeholders = [
                        ['name' => 'TechCorp', 'initials' => 'TC'],
                        ['name' => 'RetailPro', 'initials' => 'RP'],
                        ['name' => 'LogisTech', 'initials' => 'LT'],
                        ['name' => 'FinanceHub', 'initials' => 'FH'],
                        ['name' => 'MediCare', 'initials' => 'MC'],
                        ['name' => 'EduSmart', 'initials' => 'ES'],
                    ];
                @endphp
                @foreach ($placeholders as $placeholder)
                    <div class="flex flex-col items-center justify-center py-4 px-6 rounded-xl hover:bg-slate-50 transition-colors duration-300 group">
                        <div class="w-16 h-16 rounded-2xl bg-slate-100 group-hover:bg-primary-50 border border-slate-200 group-hover:border-primary-200 flex items-center justify-center mb-2 transition-all duration-300">
                            <span class="text-xl font-bold text-slate-400 group-hover:text-primary-600 transition-colors">{{ $placeholder['initials'] }}</span>
                        </div>
                        <span class="text-xs text-slate-400 font-medium">{{ $placeholder['name'] }}</span>
                    </div>
                @endforeach
            @endforelse
        </div>
    </div>
</section>
