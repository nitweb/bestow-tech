@props(['user', 'size' => 'size-14 text-lg'])
<span {{ $attributes->class(['avatar', $size]) }}>@if ($user->avatarUrl())<img src="{{ $user->avatarUrl() }}" alt="Profile photo">@else<span aria-hidden="true">{{ $user->initials() }}</span>@endif</span>
