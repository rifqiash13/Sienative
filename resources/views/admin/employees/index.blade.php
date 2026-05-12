@extends('admin.layouts.app')

@section('title', 'Karyawan')
@section('page-title', 'Karyawan (HR)')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <p class="text-sm text-slate-500">Kelola data tim/karyawan yang ditampilkan di website.</p>
        <a href="{{ route('admin.employees.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-primary-600 text-white text-sm font-medium rounded-xl hover:bg-primary-500 transition shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Karyawan
        </a>
    </div>

    <div class="mb-6">
        <form method="GET" action="{{ route('admin.employees.index') }}" class="flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau jabatan..."
                class="flex-1 px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition">
            <button type="submit" class="px-4 py-2.5 bg-primary-600 text-white text-sm font-medium rounded-xl hover:bg-primary-500 transition">Cari</button>
        </form>
    </div>

    @if($employees->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm px-6 py-16 text-center">
            <svg class="w-16 h-16 text-slate-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            <p class="text-sm text-slate-500 font-medium">Belum ada data karyawan.</p>
            <p class="text-xs text-slate-400 mt-1">Tambahkan data tim perusahaan Anda.</p>
        </div>
    @else
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
            @foreach($employees as $employee)
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden text-center group">
                    <div class="pt-6 pb-4 px-4">
                        <div class="w-20 h-20 mx-auto mb-3 rounded-full overflow-hidden bg-slate-100 border-2 border-slate-200">
                            @if($employee->photo_path)
                                <img src="{{ \Illuminate\Support\Str::startsWith($employee->photo_path, 'uploads/') ? asset($employee->photo_path) : asset('storage/' . $employee->photo_path) }}" alt="{{ $employee->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <span class="text-xl font-bold text-slate-300">{{ strtoupper(substr($employee->name, 0, 2)) }}</span>
                                </div>
                            @endif
                        </div>
                        <h3 class="text-sm font-semibold text-slate-800">{{ $employee->name }}</h3>
                        <p class="text-xs text-primary-600 font-medium">{{ $employee->position }}</p>
                        @if($employee->email)
                            <p class="text-[10px] text-slate-400 mt-1">{{ $employee->email }}</p>
                        @endif
                    </div>
                    <div class="px-4 pb-4">
                        <div class="flex items-center justify-center gap-2 mb-3">
                            <form method="POST" action="{{ route('admin.employees.toggle', $employee) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="px-2 py-0.5 text-[9px] font-bold rounded-full {{ $employee->is_active ? 'bg-accent-50 text-accent-700 border border-accent-200' : 'bg-slate-50 text-slate-400 border border-slate-200' }}">
                                    {{ $employee->is_active ? 'Aktif' : 'Off' }}
                                </button>
                            </form>
                        </div>
                        <div class="flex items-center gap-1 pt-3 border-t border-slate-50">
                            <a href="{{ route('admin.employees.edit', $employee) }}" class="flex-1 py-1.5 text-xs font-medium text-center text-slate-500 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition">Edit</a>
                            <form method="POST" action="{{ route('admin.employees.destroy', $employee) }}" class="flex-1" onsubmit="return confirm('Yakin ingin menghapus karyawan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-full py-1.5 text-xs font-medium text-slate-500 hover:text-red-500 hover:bg-red-50 rounded-lg transition">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($employees->hasPages())
            <div class="mt-6">{{ $employees->links() }}</div>
        @endif
    @endif
@endsection
