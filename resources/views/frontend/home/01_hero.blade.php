@php($slides = \App\Models\Banner::shown('hero'))
@php($tiles = \App\Models\Banner::shown('tile'))
@if ($slides->isNotEmpty() || $tiles->isNotEmpty())
<div @class(['wrap grid gap-4 pt-4 sm:pt-6', 'lg:grid-cols-[2.2fr_1fr]' => $slides->isNotEmpty() && $tiles->isNotEmpty()])>
@if ($slides->isNotEmpty())
<div data-hero class="card relative overflow-hidden" aria-roledescription="carousel"><div class="h-[470px] sm:h-[440px]">
@foreach ($slides as $slide)
<div data-slide @if (! $loop->first) hidden @endif class="grid h-full items-center gap-2 p-6 sm:grid-cols-[1.1fr_1fr] sm:p-12 {{ $slide->toneClass() }}"><div class="order-2 sm:order-1">@if ($slide->eyebrow)<p class="eyebrow">{{ $slide->eyebrow }}</p>@endif<{{ $loop->first ? 'h1' : 'h2' }} class="mt-2 text-3xl sm:text-5xl font-bold">{!! nl2br(e($slide->title), false) !!}</{{ $loop->first ? 'h1' : 'h2' }}>@if ($slide->text)<p class="mt-3 max-w-md">{{ $slide->text }}</p>@endif<a class="btn btn-primary mt-5" href="{{ $slide->link }}">{{ $slide->button_label ?: 'Shop now' }}</a></div><img class="order-1 mx-auto aspect-square w-40 object-contain sm:order-2 sm:w-full sm:max-w-sm" src="{{ $slide->image }}" alt="" width="600" height="600" @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif></div>
@endforeach
</div><div class="absolute bottom-3 right-4 flex">
@foreach ($slides as $slide)
<button type="button" class="group grid size-8 place-items-center" data-action="slide" data-n="{{ $loop->index }}" aria-label="Slide {{ $loop->iteration }}"><span class="h-1.5 w-4 rounded-full bg-ink/20 group-aria-[current=true]:bg-brand-600"></span></button>
@endforeach
</div></div>
@endif
@if ($tiles->isNotEmpty())
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-1">
@foreach ($tiles as $tile)
<a href="{{ $tile->link }}" class="group flex items-center justify-between gap-2 overflow-hidden rounded-xl2 border border-line p-5 {{ $tile->toneClass() }}"><span>@if ($tile->eyebrow)<span class="eyebrow block">{{ $tile->eyebrow }}</span>@endif<span class="mt-1 block font-display text-lg font-semibold leading-snug text-ink">{{ $tile->title }}</span><span class="link mt-2 block text-sm">{{ $tile->button_label ?: 'Shop now' }} →</span></span><img src="{{ $tile->image }}" alt="" width="130" height="130" loading="lazy" class="w-28 object-contain transition duration-500 group-hover:scale-110"></a>
@endforeach
</div>
@endif
</div>
@endif
