@extends('layouts.app')

@section('title', 'Pengajuan sewa')

@section('content')
    <section aria-labelledby="page-title">
        <h1 id="page-title">Pengajuan sewa</h1>
        <p class="intro">Pengajuan yang Anda terima sebagai pemilik, dan yang Anda kirim sebagai penyewa.</p>
    </section>

    <section class="booking-panel" aria-labelledby="incoming-title">
        <h2 id="incoming-title">Masuk sebagai pemilik</h2>

        @if ($incoming->isEmpty())
            <p class="field-hint">Belum ada pengajuan untuk barang Anda.</p>
        @else
            <ul class="booking-list">
                @foreach ($incoming as $booking)
                    <li class="booking-card">
                        <div class="booking-main">
                            <p class="item-meta">
                                {{ $booking->item?->title }}
                                @include('partials.status-badge', ['status' => $booking->status])
                            </p>
                            <p class="item-detail">
                                Penyewa: {{ $booking->renter?->full_name }}
                                @if ($booking->renter?->maskedNim())
                                    · NIM {{ $booking->renter->maskedNim() }}
                                @endif
                            </p>
                            <p class="item-detail">
                                {{ $booking->start_date->format('d-m-Y') }} sampai {{ $booking->end_date->format('d-m-Y') }}
                            </p>
                            @php($days = $booking->start_date->diffInDays($booking->end_date) + 1)
                            @php($rent = (float) $booking->total_amount - (float) $booking->deposit_snapshot)
                            <dl class="price-breakdown">
                                <div><dt>Sewa {{ $days }} hari</dt><dd>Rp{{ number_format($rent, 0, ',', '.') }}</dd></div>
                                <div><dt>Deposit</dt><dd>Rp{{ number_format((float) $booking->deposit_snapshot, 0, ',', '.') }}</dd></div>
                                <div class="is-total"><dt>Total</dt><dd>Rp{{ number_format((float) $booking->total_amount, 0, ',', '.') }}</dd></div>
                            </dl>
                            <p class="next-action">
                                {{ match ($booking->status) {
                                    'PENDING' => 'Menunggu keputusan Anda.',
                                    'APPROVED' => 'Catat serah terima, atau tunggu penyewa mencatat lebih dulu.',
                                    'HANDED_OVER' => 'Catat pengembalian setelah barang kembali.',
                                    'RETURNED' => 'Selesaikan transaksi.',
                                    'COMPLETED' => 'Transaksi selesai.',
                                    default => 'Tidak ada tindakan.',
                                } }}
                            </p>
                            @if ($booking->renter_note)
                                <p class="item-detail">Catatan: {{ $booking->renter_note }}</p>
                            @endif
                        </div>

                        @if (in_array($booking->status, ['APPROVED', 'HANDED_OVER', 'RETURNED'], true))
                            <a class="secondary-action" href="{{ route('bookings.handover', $booking) }}">Serah terima</a>
                        @endif

                        @if ($booking->status === 'COMPLETED' && ! $booking->reviews->contains('reviewer_role', 'OWNER'))
                            <a class="secondary-action" href="{{ route('bookings.reviews.create', $booking) }}">Beri rating</a>
                        @endif

                        @if ($booking->status === 'PENDING')
                            <div class="booking-actions">
                                <form method="POST" action="{{ route('bookings.approve', $booking) }}">
                                    @csrf
                                    <button class="primary-action" type="submit">Setujui</button>
                                </form>

                                <form method="POST" action="{{ route('bookings.reject', $booking) }}" class="reject-form">
                                    @csrf
                                    <label class="visually-hidden" for="reason-{{ $booking->id }}">Alasan penolakan</label>
                                    <input id="reason-{{ $booking->id }}" name="reason" type="text" maxlength="500"
                                           placeholder="Alasan penolakan" required>
                                    <button class="secondary-action" type="submit">Tolak</button>
                                </form>
                            </div>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    <section class="booking-panel" aria-labelledby="outgoing-title">
        <h2 id="outgoing-title">Pengajuan saya</h2>

        @if ($outgoing->isEmpty())
            <p class="field-hint">Anda belum mengajukan sewa. Buka barang di katalog untuk mengajukan.</p>
        @else
            <ul class="booking-list">
                @foreach ($outgoing as $booking)
                    <li class="booking-card">
                        <div class="booking-main">
                            <p class="item-meta">
                                {{ $booking->item?->title }}
                                @include('partials.status-badge', ['status' => $booking->status])
                            </p>
                            <p class="item-detail">
                                Pemilik: {{ $booking->owner?->full_name }}
                                @if ($booking->owner?->maskedNim())
                                    · NIM {{ $booking->owner->maskedNim() }}
                                @endif
                            </p>
                            <p class="item-detail">
                                {{ $booking->start_date->format('d-m-Y') }} sampai {{ $booking->end_date->format('d-m-Y') }}
                            </p>
                            @php($days = $booking->start_date->diffInDays($booking->end_date) + 1)
                            @php($rent = (float) $booking->total_amount - (float) $booking->deposit_snapshot)
                            <dl class="price-breakdown">
                                <div><dt>Sewa {{ $days }} hari</dt><dd>Rp{{ number_format($rent, 0, ',', '.') }}</dd></div>
                                <div><dt>Deposit</dt><dd>Rp{{ number_format((float) $booking->deposit_snapshot, 0, ',', '.') }}</dd></div>
                                <div class="is-total"><dt>Total</dt><dd>Rp{{ number_format((float) $booking->total_amount, 0, ',', '.') }}</dd></div>
                            </dl>
                            @if ($booking->status === 'REJECTED')
                                @php($rejection = $booking->statusHistory()->where('to_status', 'REJECTED')->latest('id')->first())
                                @if ($rejection?->reason)
                                    <p class="rejection-reason">Alasan penolakan: {{ $rejection->reason }}</p>
                                @endif
                            @endif
                            <p class="next-action">
                                {{ match ($booking->status) {
                                    'PENDING' => 'Menunggu keputusan pemilik.',
                                    'APPROVED' => 'Tunggu pemilik mencatat serah terima, lalu konfirmasi.',
                                    'HANDED_OVER' => 'Kembalikan barang dan catat pengembalian.',
                                    'RETURNED' => 'Menunggu transaksi diselesaikan.',
                                    'COMPLETED' => 'Beri rating jika belum.',
                                    default => 'Tidak ada tindakan.',
                                } }}
                            </p>
                        </div>

                        @if (in_array($booking->status, ['APPROVED', 'HANDED_OVER', 'RETURNED'], true))
                            <a class="secondary-action" href="{{ route('bookings.handover', $booking) }}">Serah terima</a>
                        @endif

                        @if ($booking->status === 'COMPLETED' && ! $booking->reviews->contains('reviewer_role', 'RENTER'))
                            <a class="secondary-action" href="{{ route('bookings.reviews.create', $booking) }}">Beri rating</a>
                        @endif

                        @if ($booking->status === 'PENDING')
                            <form method="POST" action="{{ route('bookings.cancel', $booking) }}">
                                @csrf
                                <button class="secondary-action" type="submit">Batalkan</button>
                            </form>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
@endsection
