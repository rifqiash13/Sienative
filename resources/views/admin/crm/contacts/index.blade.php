@extends('admin.layouts.app')

@section('title', 'CRM - Kontak')
@section('page-title', 'Data Kontak')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <p class="text-sm text-slate-500">Kelola daftar kontak person dari klien Anda.</p>
        <a href="{{ route('admin.crm.contacts.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-primary-600 text-white text-sm font-medium rounded-xl hover:bg-primary-500 transition shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Kontak
        </a>
    </div>

    @if($contacts->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm px-6 py-16 text-center">
            <p class="text-sm text-slate-500 font-medium">Belum ada data kontak.</p>
        </div>
    @else
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="w-full overflow-hidden">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-500 font-medium border-b border-slate-100">
                        <tr>
                            <th class="px-3 sm:px-6 py-4">Nama Lengkap</th>
                            <th class="px-3 sm:px-6 py-4">Perusahaan</th>
                            <th class="px-3 sm:px-6 py-4">Kontak Info</th>
                            <th class="px-3 sm:px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($contacts as $contact)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-3 sm:px-6 py-4">
                                <span class="font-medium text-slate-800">{{ $contact->first_name }} {{ $contact->last_name }}</span>
                                @if($contact->job_title)
                                    <div class="text-xs text-slate-500 mt-0.5">{{ $contact->job_title }}</div>
                                @endif
                            </td>
                            <td class="px-3 sm:px-6 py-4">
                                @if($contact->company)
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-indigo-50 text-indigo-700">{{ $contact->company->name }}</span>
                                @else
                                    <span class="text-slate-400 italic">Tidak ada profil grup</span>
                                @endif
                            </td>
                            <td class="px-3 sm:px-6 py-4">
                                <div class="text-slate-800">{{ $contact->email ?? '-' }}</div>
                                <div class="text-xs text-slate-500 mt-0.5">{{ $contact->phone ?? '-' }}</div>
                            </td>
                            <td class="px-3 sm:px-6 py-4 text-right w-32">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.crm.contacts.edit', $contact) }}" class="text-primary-600 hover:text-primary-800 p-2 bg-primary-50 hover:bg-primary-100 rounded-lg transition">Edit</a>
                                    <form action="{{ route('admin.crm.contacts.destroy', $contact) }}" method="POST" onsubmit="return confirm('Hapus kontak ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 p-2 bg-red-50 hover:bg-red-100 rounded-lg transition">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-4">{{ $contacts->links() }}</div>
    @endif
@endsection
