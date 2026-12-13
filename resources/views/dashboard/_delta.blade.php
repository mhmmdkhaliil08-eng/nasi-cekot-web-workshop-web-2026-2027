@if ($persen === null)
    <span class="text-xs text-[#a08a6e]">belum ada pembanding</span>
@else
    @php
        $naik  = $persen > 0.049;
        $turun = $persen < -0.049;
        $bagus = ($naik && $naikBagus) || ($turun && ! $naikBagus);
        $kelas = (! $naik && ! $turun)
            ? 'bg-gray-100 text-gray-600'
            : ($bagus ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800');
    @endphp
    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold {{ $kelas }}">
        @if ($naik) &#9650; @elseif ($turun) &#9660; @else &#8226; @endif
        {{ number_format(abs($persen), 1, ',', '.') }}%
    </span>
@endif
