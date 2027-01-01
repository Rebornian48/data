@extends('layouts.admin')
@section('title', 'Aplikasi')
@section('page_title', 'Kelola Aplikasi')

@section('content')
<form method="GET" class="mb-4 flex flex-wrap gap-2 items-center">
    <select name="type" class="px-3 py-2 border border-slate-300 rounded-lg text-sm">
        <option value="">Semua Tipe</option>
        @foreach ($types as $value => $label)
            <option value="{{ $value }}" @selected(request('type') === $value)>{{ $label }}</option>
        @endforeach
    </select>
    <select name="category" class="px-3 py-2 border border-slate-300 rounded-lg text-sm">
        <option value="">Semua Kategori</option>
        @foreach ($categories as $cat)
            <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
        @endforeach
    </select>
    <select name="status" class="px-3 py-2 border border-slate-300 rounded-lg text-sm">
        <option value="">Semua Status</option>
        @foreach ($statuses as $value => $label)
            <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
        @endforeach
    </select>
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama / pengembang..."
           class="px-3 py-2 border border-slate-300 rounded-lg text-sm">
    <button class="admin-filter-btn px-4 py-2 text-sm">Filter</button>
</form>

<div class="bg-white rounded-xl border border-slate-200">
    <div class="p-4 border-b border-slate-200 flex justify-between items-center">
        <div class="text-sm text-slate-500">{{ $rows->total() }} aplikasi.</div>
        <a href="{{ route('admin.applications.create') }}" class="bg-brand text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-red-700">+ Tambah Aplikasi</a>
    </div>
    <table class="w-full text-sm sortable">
        <thead class="text-xs uppercase">
            <tr>
                <th class="px-3 py-2 text-left">Tipe</th>
                <th class="px-3 py-2 text-left">Kategori</th>
                <th class="px-3 py-2 text-left">Nama</th>
                <th class="px-3 py-2 text-left">Pengembang</th>
                <th class="px-3 py-2 text-left">Status</th>
                <th class="px-3 py-2 text-left">Update</th>
                <th class="px-3 py-2 text-left">URL</th>
                <th class="px-3 py-2 text-right" data-nosort>Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($rows as $row)
                <tr class="hover:bg-slate-50">
                    <td class="px-3 py-2">
                        <span class="text-xs font-bold px-2 py-0.5 rounded-full {{ $row->type === 'official' ? 'bg-amber-500 text-white' : 'bg-brand text-white' }}">
                            {{ $row->type === 'official' ? 'Resmi' : 'Fans' }}
                        </span>
                    </td>
                    <td class="px-3 py-2 text-slate-500">{{ $row->category }}</td>
                    <td class="px-3 py-2 font-medium">
                        {{ $row->name }}
                        @if ($row->notes)
                            <span class="block text-xs text-slate-400 font-normal">{{ $row->notes }}</span>
                        @endif
                    </td>
                    <td class="px-3 py-2 text-slate-500">{{ $row->developer ?? '—' }}</td>
                    <td class="px-3 py-2">
                        @php
                            $statusStyle = [
                                'active' => 'bg-green-100 text-green-700',
                                'maintenance' => 'bg-blue-100 text-blue-700',
                                'archived' => 'bg-slate-200 text-slate-600',
                                'discontinued' => 'bg-red-100 text-red-700',
                            ][$row->status] ?? 'bg-slate-100 text-slate-600';
                        @endphp
                        <span class="text-xs font-semibold px-2 py-0.5 rounded-full {{ $statusStyle }}">{{ $row->status_label }}</span>
                    </td>
                    <td class="px-3 py-2 text-xs text-slate-500" data-sort="{{ optional($row->last_updated)->format('Y-m-d') }}">
                        {{ optional($row->last_updated)->translatedFormat('d M Y') ?? '—' }}
                    </td>
                    <td class="px-3 py-2">
                        <a href="{{ $row->url }}" target="_blank" rel="noopener noreferrer"
                           class="text-xs text-blue-600 hover:underline break-all">{{ $row->url }}</a>
                    </td>
                    <td class="px-3 py-2 text-right">
                        <div class="flex justify-end gap-1">
                            <a href="{{ route('admin.applications.edit', $row) }}" class="px-3 py-1 text-xs bg-slate-100 rounded hover:bg-slate-200">Edit</a>
                            <form method="POST" action="{{ route('admin.applications.destroy', $row) }}" onsubmit="return confirm('Hapus aplikasi?')">
                                @csrf @method('DELETE')
                                <button class="px-3 py-1 text-xs bg-red-100 text-red-700 rounded hover:bg-red-200">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                @include('admin.partials.empty-row', ['colspan' => 8, 'title' => 'Belum ada aplikasi', 'subtitle' => 'Tambahkan aplikasi buatan fans atau aplikasi resmi JKT48.'])
            @endforelse
        </tbody>
    </table>
    <div class="p-4 border-t border-slate-200">{{ $rows->links() }}</div>
</div>
@endsection
