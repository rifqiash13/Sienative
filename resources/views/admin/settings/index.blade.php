@extends('admin.layouts.app')

@section('title', 'Pengaturan')
@section('page-title', 'Pengaturan Website')

@section('content')
    <div class="">
        <p class="text-sm text-slate-500 mb-6">Kelola informasi perusahaan, kontak, dan media sosial yang ditampilkan di website.</p>


        <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
            @csrf @method('PUT')

            @foreach($groups as $groupKey => $group)
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm mb-6 overflow-hidden">
                    {{-- Group Header --}}
                    <div class="px-3 sm:px-6 py-4 border-b border-slate-100 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-primary-50 border border-primary-100 flex items-center justify-center text-primary-600">
                            {!! $group['icon'] !!}
                        </div>
                        <h3 class="text-sm font-bold text-slate-800">{{ $group['label'] }}</h3>
                    </div>

                    {{-- Fields --}}
                    <div class="px-6 py-5 space-y-5">
                        @if(isset($settings[$groupKey]))
                            @foreach($settings[$groupKey] as $setting)
                                <div>
                                    <label for="{{ $setting->key }}" class="block text-sm font-medium text-slate-700 mb-1.5">{{ $setting->label }}</label>

                                    @if($setting->type === 'textarea')
                                        <textarea id="{{ $setting->key }}" name="{{ $setting->key }}" rows="3"
                                            class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition resize-none">{{ $setting->value }}</textarea>
                                    @elseif($setting->type === 'image')
                                        <div class="mb-2 {{ $setting->value ? 'block' : 'hidden' }}" id="preview-container-{{ $setting->key }}">
                                            <img id="preview-{{ $setting->key }}" src="{{ $setting->value ? (\Illuminate\Support\Str::startsWith($setting->value, 'uploads/') ? asset($setting->value) : asset('storage/' . $setting->value)) : '' }}" alt="Preview" class="h-16 rounded object-contain border border-slate-200 bg-slate-50 p-1">
                                        </div>
                                        <input type="file" id="{{ $setting->key }}" name="{{ $setting->key }}" accept="image/*"
                                            onchange="previewImage(this, '{{ $setting->key }}')"
                                            class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100 transition">
                                    @else
                                        <input type="{{ $setting->type === 'tel' ? 'text' : $setting->type }}"
                                            id="{{ $setting->key }}" name="{{ $setting->key }}" value="{{ $setting->value }}"
                                            class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition"
                                            placeholder="{{ $setting->label }}">
                                    @endif

                                    @if($setting->key === 'contact_whatsapp')
                                        <p class="text-[10px] text-slate-400 mt-1">Format: 6281234567890 (tanpa + atau spasi)</p>
                                    @endif
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            @endforeach

            <div class="flex items-center gap-3">
                <button type="submit" class="px-6 py-2.5 bg-primary-600 text-white text-sm font-medium rounded-xl hover:bg-primary-500 transition shadow-sm">
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>
@push('scripts')
<script>
    function previewImage(input, key) {
        const file = input.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const container = document.getElementById('preview-container-' + key);
                const img = document.getElementById('preview-' + key);
                
                img.src = e.target.result;
                container.classList.remove('hidden');
                container.classList.add('block');
            }
            reader.readAsDataURL(file);
        }
    }
</script>
@endpush
@endsection
