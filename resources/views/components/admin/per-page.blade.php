{{-- Rows-per-page select; pass wire:model.live="perPage". --}}
<label class="flex items-center gap-2 text-sm text-muted">
    <span class="whitespace-nowrap">Rows</span>
    <select {{ $attributes->merge(['class' => 'field field-sm w-20']) }}>
        @foreach ([10, 25, 50, 100] as $n)
            <option value="{{ $n }}">{{ $n }}</option>
        @endforeach
    </select>
</label>
