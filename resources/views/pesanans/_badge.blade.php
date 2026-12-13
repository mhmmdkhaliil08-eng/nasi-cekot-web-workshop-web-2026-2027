@php
    $kelas = match ($status) {
        'menunggu_konfirmasi' => 'bg-amber-100 text-amber-800',
        'dikonfirmasi'        => 'bg-blue-100 text-blue-800',
        'diproses'            => 'bg-indigo-100 text-indigo-800',
        'diantar'             => 'bg-purple-100 text-purple-800',
        'selesai'             => 'bg-green-100 text-green-800',
        'dibatalkan'          => 'bg-red-100 text-red-800',
        default               => 'bg-gray-100 text-gray-700',
    };
    $label = \App\Models\Pesanan::STATUS[$status] ?? $status;
@endphp
<span class="inline-block whitespace-nowrap px-2.5 py-1 rounded-full text-xs font-semibold {{ $kelas }}">{{ $label }}</span>
