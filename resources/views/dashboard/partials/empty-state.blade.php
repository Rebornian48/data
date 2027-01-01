{{-- Reusable editorial empty state.
     Vars: $title (string), $subtitle (string|null), $icon (raw svg inner|null), $action (raw html|null) --}}
<div class="flex flex-col items-center justify-center text-center rounded-xl px-6 py-16"
     style="background:var(--jkt-white);box-shadow:var(--jkt-shadow);">
    <div class="flex items-center justify-center mb-4"
         style="width:56px;height:56px;border-radius:9999px;background:var(--jkt-bg);">
        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="var(--jkt-muted)"
             stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
            {!! $icon ?? '<circle cx="11" cy="11" r="7"/><path d="M21 21l-4.35-4.35"/>' !!}
        </svg>
    </div>
    <div class="text-base font-bold" style="color:var(--jkt-text);">{{ $title }}</div>
    @isset($subtitle)
        <p class="text-sm mt-1" style="color:var(--jkt-muted);max-width:24rem;">{{ $subtitle }}</p>
    @endisset
    @isset($action)
        <div class="mt-5">{!! $action !!}</div>
    @endisset
</div>
