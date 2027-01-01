@csrf

@if ($errors->any())
    <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
        <ul class="text-sm list-disc list-inside">
            @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
@endif

<div class="bg-white rounded-xl p-6 border border-slate-200 space-y-4 max-w-2xl">
    <div class="grid grid-cols-2 gap-3">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Tipe <span class="text-red-500">*</span></label>
            <select name="type" required class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                @foreach ($types as $value => $label)
                    <option value="{{ $value }}" @selected(old('type', $row->type ?? 'fans') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Kategori <span class="text-red-500">*</span></label>
            <input type="text" name="category" list="app-categories" required
                   value="{{ old('category', $row->category ?? '') }}"
                   placeholder="Android App / Web App / Portal / Game / Bot Telegram"
                   class="w-full px-3 py-2 border border-slate-300 rounded-lg">
            <datalist id="app-categories">
                @foreach ($categories as $cat)<option value="{{ $cat }}">@endforeach
            </datalist>
        </div>
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Nama Aplikasi <span class="text-red-500">*</span></label>
        <input type="text" name="name" value="{{ old('name', $row->name ?? '') }}" required
               class="w-full px-3 py-2 border border-slate-300 rounded-lg">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Pengembang</label>
        <input type="text" name="developer" value="{{ old('developer', $row->developer ?? '') }}"
               placeholder="Kosongkan bila tidak diketahui"
               class="w-full px-3 py-2 border border-slate-300 rounded-lg">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">URL <span class="text-red-500">*</span></label>
        <input type="url" name="url" value="{{ old('url', $row->url ?? '') }}" required
               placeholder="https://..." class="w-full px-3 py-2 border border-slate-300 rounded-lg">
    </div>
    <div class="grid grid-cols-3 gap-3">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Status Pengembangan <span class="text-red-500">*</span></label>
            <select name="status" required class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $row->status ?? 'active') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Terakhir Update</label>
            <input type="date" name="last_updated"
                   value="{{ old('last_updated', optional($row->last_updated ?? null)->format('Y-m-d')) }}"
                   class="w-full px-3 py-2 border border-slate-300 rounded-lg">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Urutan</label>
            <input type="number" name="position" value="{{ old('position', $row->position ?? 0) }}" min="0"
                   class="w-full px-3 py-2 border border-slate-300 rounded-lg">
        </div>
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Catatan</label>
        <textarea name="notes" rows="2" placeholder="mis. Archived, Last updated May 2023"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg">{{ old('notes', $row->notes ?? '') }}</textarea>
    </div>
</div>

<div class="mt-6 flex gap-3">
    <button type="submit" class="bg-brand text-white px-6 py-2 rounded-lg font-medium hover:bg-red-700">Simpan</button>
    <a href="{{ route('admin.applications.index') }}" class="px-6 py-2 text-slate-600 hover:text-slate-900">Batal</a>
</div>
