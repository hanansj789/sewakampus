@php
    $labels = [
        'ACTIVE' => 'Aktif',
        'PAUSED' => 'Dijeda',
        'DRAFT' => 'Draf',
        'PENDING' => 'Menunggu keputusan',
        'APPROVED' => 'Disetujui',
        'REJECTED' => 'Ditolak',
        'CANCELLED' => 'Dibatalkan',
        'HANDED_OVER' => 'Barang diserahkan',
        'RETURNED' => 'Dikembalikan',
        'COMPLETED' => 'Selesai',
        'DISPUTED' => 'Sengketa',
    ];
    $label = $labels[$status] ?? $status;
@endphp
<span class="status-badge status-{{ strtolower($status) }}">{{ $label }}</span>
