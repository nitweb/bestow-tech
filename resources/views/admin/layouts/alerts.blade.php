@foreach (['success' => 'border-emerald-200 bg-emerald-50 text-emerald-800', 'error' => 'border-red-200 bg-red-50 text-red-800', 'status' => 'border-line bg-sand text-ink'] as $key => $style)
    @if (session($key))
        <div class="mb-4 rounded-xl border px-4 py-3 {{ $style }}" role="status">{{ session($key) }}</div>
    @endif
@endforeach
