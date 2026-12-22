@props(['eyebrow' => null, 'title', 'description' => null, 'dark' => false])
<div {{ $attributes->class(['max-w-3xl']) }}>
    @if ($eyebrow)
        <p class="text-xs font-bold uppercase tracking-[0.16em] {{ $dark ? 'text-gold' : 'text-secondary' }}">{{ $eyebrow }}</p>
    @endif
    <h2 class="mt-2 font-display text-2xl font-bold leading-tight tracking-tight {{ $dark ? 'text-white' : 'text-primary' }} sm:text-3xl">{{ $title }}</h2>
    @if ($description)
        <p class="mt-3 text-base leading-7 {{ $dark ? 'text-on-primary-container' : 'text-muted' }}">{{ $description }}</p>
    @endif
</div>
