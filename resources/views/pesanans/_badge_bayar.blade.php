@php
    $kelas = match ($status) {
        'lunas'    => 'bg-green-100 text-green-800',
        'sebagian' => 'bg-amber-100 text-amber-800',
        default    => 'bg-gray-100 text-gray-700',
    };
    $label = \App\Models\Pesanan::STATUS_BAYAR[$status] ?? $status;
@endphp
<span class="inline-block whitespace-nowrap px-2.5 py-1 rounded-full text-xs font-semibold {{ $kelas }}">{{ $label }}</span>
