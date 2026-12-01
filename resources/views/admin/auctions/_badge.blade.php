@php
    $cls = match ($status) {
        'aktif' => 'bg-emerald-100 text-emerald-700',
        'terjadwal' => 'bg-amber-100 text-amber-700',
        'selesai' => 'bg-gray-200 text-gray-700',
        default => 'bg-red-100 text-red-700',
    };
@endphp
<span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium whitespace-nowrap {{ $cls }}">{{ ucfirst($status) }}</span>
