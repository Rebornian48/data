<a href="{{ route('members.show', $member) }}"
   class="bg-white dark:bg-slate-800 rounded-xl border {{ $isCenter ? 'border-brand ring-2 ring-brand/30' : 'border-slate-200 dark:border-slate-700' }} overflow-hidden hover:shadow-lg hover:-translate-y-0.5 transition">
    <div class="aspect-square flex items-center justify-center overflow-hidden relative" style="background:var(--jkt-bg);">
        @if ($isCenter)
            <span class="absolute top-2 left-2 text-[10px] font-bold text-white px-2 py-0.5 rounded-full uppercase tracking-wide z-10" style="background:var(--jkt-red);">
                Center
            </span>
        @endif
        @if ($member->photo_url)
            <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" class="w-full h-full object-cover" loading="lazy">
        @else
            <div class="w-16 h-16 gradient-brand rounded-full flex items-center justify-center text-white text-xl font-bold">
                {{ strtoupper(substr($member->nickname ?: $member->name, 0, 1)) }}
            </div>
        @endif
    </div>
    <div class="p-3.5">
        <div class="font-semibold text-slate-900 dark:text-slate-100 text-sm truncate leading-tight">{{ $member->name }}</div>
        @if ($member->nickname)
            <div class="text-xs text-slate-500 dark:text-slate-400 truncate mt-0.5">{{ $member->nickname }}</div>
        @endif
        @if ($member->generation)
            <div class="mt-2.5">
                <span class="text-xs font-semibold px-2 py-0.5 rounded-full" style="background:var(--jkt-bg);color:var(--jkt-muted);">
                    {{ $member->generation->code }}
                </span>
            </div>
        @endif
    </div>
</a>
