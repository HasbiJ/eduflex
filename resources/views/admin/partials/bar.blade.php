<div class="mb-3">
    <div class="flex justify-between text-sm mb-1">
        <span>{{ $label }}</span>
        <span class="font-bold">{{ $nilai }}</span>
    </div>
    <div class="h-3 rounded-full bg-gray-100">
        <div class="h-3 rounded-full {{ $warna ?? 'bg-orange-500' }}" style="width: {{ round($nilai / max($maks, 1) * 100) }}%"></div>
    </div>
</div>
