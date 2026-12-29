@props(['label', 'name', 'type' => 'text'])

<label class="block">
    <span class="mb-1.5 block font-semibold">{{ $label }}</span>
    <input required name="{{ $name }}" type="{{ $type }}" @if ($type !== 'password') value="{{ old($name) }}" @endif {{ $attributes->class('input input-lg w-full border-muted') }}>
</label>
