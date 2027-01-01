{{-- Admin table empty row.
     Vars: $colspan (int), $title (string), $subtitle (string|null), $icon (raw svg inner|null) --}}
<tr>
    <td colspan="{{ $colspan }}" class="px-4 py-14 text-center">
        <div class="flex flex-col items-center gap-2">
            <div class="flex items-center justify-center"
                 style="width:48px;height:48px;border-radius:9999px;background:var(--jkt-bg);">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--jkt-muted)"
                     stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                    {!! $icon ?? '<path d="M4 6h16M4 12h16M4 18h10"/>' !!}
                </svg>
            </div>
            <div class="text-sm font-bold" style="color:var(--jkt-text);">{{ $title }}</div>
            @isset($subtitle)
                <div class="text-xs" style="color:var(--jkt-muted);max-width:26rem;">{{ $subtitle }}</div>
            @endisset
        </div>
    </td>
</tr>
