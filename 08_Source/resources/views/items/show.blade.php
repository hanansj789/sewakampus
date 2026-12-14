@extends('layouts.app')

@section('title', $item->title)

@section('content')
    <p class="back-link"><a href="{{ route('items.index') }}">← Kembali ke katalog</a></p>

    @php($visiblePhotos = $item->photos->filter(fn ($photo) => \Illuminate\Support\Facades\Storage::disk('local')->exists($photo->file_path)))
    @php($rating = (float) $item->average_rating)
    @php($reviewCount = (int) $item->review_count)

    <div class="detail-layout">
        <aside class="detail-aside">
            <div class="booking-summary">
                <p class="eyebrow">{{ $item->category?->name ?? 'Tanpa kategori' }}</p>
                <h1>{{ $item->title }}</h1>

                <p class="rating-line" aria-label="Rata-rata {{ number_format($rating, 1, ',', '.') }} dari 5, {{ $reviewCount }} ulasan">
                    <span aria-hidden="true">{{ str_repeat('★', (int) round($rating)) }}{{ str_repeat('☆', 5 - (int) round($rating)) }}</span>
                    <span>{{ $reviewCount > 0 ? number_format($rating, 1, ',', '.') . ' (' . $reviewCount . ')' : 'Belum ada ulasan' }}</span>
                </p>

                <p class="price-large">Rp{{ number_format((float) $item->daily_rate, 0, ',', '.') }} <span>/ hari</span></p>
                <p class="item-deposit">Deposit Rp{{ number_format((float) $item->deposit_amount, 0, ',', '.') }}</p>

                <ul class="summary-list">
                    <li><span>Kondisi</span><strong aria-label="Kondisi: {{ \App\Models\Item::CONDITION_LABELS[$item->condition] ?? 'Tidak diketahui' }}">{{ \App\Models\Item::CONDITION_LABELS[$item->condition] ?? 'Tidak diketahui' }}</strong></li>
                    <li><span>Pemilik</span><strong>{{ $item->owner?->full_name ?? 'Tidak diketahui' }}</strong></li>
                    <li><span>Serah terima</span><strong>{{ $item->pickup_point }}</strong></li>
                    <li><span>Status</span>@include('partials.status-badge', ['status' => $item->status])</li>
                </ul>

                @if ($isOwner)
                    <a class="secondary-action" href="{{ route('items.edit', $item) }}">Kelola listing</a>
                @elseif ($item->status === 'ACTIVE')
                    <a class="primary-action" href="#booking">Ajukan sewa</a>
                @else
                    <p class="field-hint">Listing ini sedang tidak aktif, jadi belum bisa diajukan.</p>
                @endif

                <p class="field-hint">Deposit dikembalikan setelah transaksi selesai dan barang kembali sesuai kondisi.</p>
            </div>
        </aside>

        <div class="detail-main">
            <section class="gallery-panel" aria-label="Foto barang">
                @if ($visiblePhotos->isNotEmpty())
                    @php($hero = $visiblePhotos->first())
                    <img id="gallery-hero" class="gallery-hero"
                         src="{{ route('items.photos.show', [$item, $hero]) }}"
                         alt="Foto {{ $item->title }}" width="960" height="720">

                    @if ($visiblePhotos->count() > 1)
                        <ul class="gallery-thumbs" aria-label="Foto lainnya">
                            @foreach ($visiblePhotos as $photo)
                                <li>
                                    <button type="button"
                                            @class(['gallery-thumb', 'is-current' => $loop->first])
                                            data-gallery-src="{{ route('items.photos.show', [$item, $photo]) }}"
                                            data-gallery-alt="Foto {{ $item->title }} {{ $loop->iteration }}"
                                            aria-label="Tampilkan foto {{ $loop->iteration }} dari {{ $visiblePhotos->count() }}"
                                            aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                                        <img src="{{ route('items.photos.show', [$item, $photo]) }}"
                                             alt="" width="160" height="160" loading="lazy">
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                @else
                    <div class="gallery-empty">
                        <p class="photo-placeholder">Foto belum tersedia untuk listing ini.</p>
                    </div>
                @endif
            </section>

            <section class="calendar-panel" aria-labelledby="calendar-title">
                <div class="section-head">
                    <h2 id="calendar-title">Ketersediaan</h2>
                    <nav class="calendar-nav" aria-label="Pindah bulan">
                        <a class="secondary-action" href="{{ route('items.show', ['item' => $item, 'month' => $previousMonth]) }}">Bulan sebelumnya</a>
                        <span class="calendar-month">{{ $month->locale('id')->translatedFormat('F Y') }}</span>
                        <a class="secondary-action" href="{{ route('items.show', ['item' => $item, 'month' => $nextMonth]) }}">Bulan berikutnya</a>
                    </nav>
                </div>

                <ol class="calendar-weekdays" aria-hidden="true">
                    @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $dayName)
                        <li>{{ $dayName }}</li>
                    @endforeach
                </ol>

                <ol class="calendar-grid" data-calendar>
                    @foreach ($weeks as $week)
                        @foreach ($week as $day)
                            @if ($day === null)
                                <li class="calendar-day is-empty" aria-hidden="true"></li>
                            @else
                                <li>
                                    <button type="button"
                                            @class([
                                                'calendar-day',
                                                'is-unavailable' => $day['unavailable'],
                                                'is-free' => ! $day['unavailable'],
                                                'is-today' => $day['today'],
                                            ])
                                            data-date="{{ $day['date'] }}"@if ($day['unavailable']) data-unavailable="1"@endif
                                            aria-pressed="false"
                                            @if ($day['unavailable']) disabled aria-disabled="true" @endif
                                            aria-label="{{ $day['date'] }} {{ $day['unavailable'] ? 'tidak tersedia' : 'tersedia' }}">
                                        <span>{{ $day['day'] }}</span>
                                    </button>
                                </li>
                            @endif
                        @endforeach
                    @endforeach
                </ol>

                <p class="date-summary" data-date-summary aria-live="polite">Belum ada tanggal dipilih.</p>
                <p class="field-hint" id="date-help">Klik tanggal mulai, lalu tanggal selesai. Format tanggal dd/mm/yyyy.</p>

                <ul class="calendar-legend">
                    <li><span class="legend-swatch is-free"></span> Tersedia</li>
                    <li><span class="legend-swatch is-unavailable"></span> Terisi atau diblokir</li>
                    <li><span class="legend-swatch is-today"></span> Hari ini</li>
                </ul>
                <p class="field-hint">Tanggal terisi berasal dari booking yang masih berjalan dan blokir pemilik.</p>
            </section>

            @if (! $isOwner && $item->status === 'ACTIVE')
                <section class="booking-panel" id="booking" aria-labelledby="booking-title">
                    <div class="section-head">
                        <h2 id="booking-title">Ajukan sewa</h2>
                        <span class="item-detail">Diteruskan ke pemilik</span>
                    </div>
                    <p class="field-hint">Pilih rentang tanggal dari kalender, lalu kirim pengajuan.</p>

                    <form method="POST" action="{{ route('bookings.store', $item) }}" class="item-form">
                        @csrf

                        <div class="field-row">
                            <div class="field">
                                <label for="start_date">Tanggal mulai</label>
                                <input id="start_date" name="start_date" type="date" required
                                       min="{{ now()->toDateString() }}"
                                       data-date-start
                                       value="{{ old('start_date') }}"
                                       aria-describedby="date-help"
                                       @error('start_date') aria-invalid="true" aria-describedby="start-error" @enderror>
                                @error('start_date')<p class="field-error" role="alert" id="start-error">{{ $message }}</p>@enderror
                            </div>

                            <div class="field">
                                <label for="end_date">Tanggal selesai</label>
                                <input id="end_date" name="end_date" type="date" required
                                       min="{{ now()->toDateString() }}"
                                       data-date-end
                                       value="{{ old('end_date') }}"
                                       aria-describedby="date-help"
                                       @error('end_date') aria-invalid="true" aria-describedby="end-error" @enderror>
                                @error('end_date')<p class="field-error" role="alert" id="end-error">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div class="field">
                            <label for="renter_note">Catatan untuk pemilik (opsional)</label>
                            <textarea id="renter_note" name="renter_note" rows="2" maxlength="500"
                                      @error('renter_note') aria-invalid="true" aria-describedby="note-error" @enderror>{{ old('renter_note') }}</textarea>
                            @error('renter_note')<p class="field-error" role="alert" id="note-error">{{ $message }}</p>@enderror
                        </div>

                        <button class="primary-action" type="submit">Kirim pengajuan</button>
                    </form>
                </section>
            @endif

            <section class="content-panel" aria-labelledby="detail-title">
                <h2 id="detail-title">Detail barang</h2>
                <p class="detail-description">{{ $item->description }}</p>

                <dl class="meta-grid">
                    <div><dt>Kategori</dt><dd>{{ $item->category?->name ?? 'Tanpa kategori' }}</dd></div>
                    <div><dt>Kondisi</dt><dd>{{ \App\Models\Item::CONDITION_LABELS[$item->condition] ?? 'Tidak diketahui' }}</dd></div>
                    <div><dt>Titik serah terima</dt><dd>{{ $item->pickup_point }}</dd></div>
                    <div><dt>Pemilik</dt><dd>{{ $item->owner?->full_name ?? 'Tidak diketahui' }}</dd></div>
                </dl>
            </section>

            <section class="content-panel" aria-labelledby="reviews-title">
                <div class="section-head">
                    <h2 id="reviews-title">Ulasan</h2>
                    <span class="item-detail">{{ $reviewCount }} ulasan</span>
                </div>

                @if ($reviewCount === 0)
                    <p class="field-hint">Belum ada ulasan untuk barang ini.</p>
                @else
                    <p class="field-hint">Rata-rata {{ number_format($rating, 1, ',', '.') }} dari 5.</p>
                    <ul class="review-list">
                        @foreach ($item->reviews as $review)
                            <li class="review-card">
                                <p class="item-meta">
                                    <span aria-label="{{ $review->rating }} dari 5 bintang">
                                        {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                                    </span>
                                    <span>{{ $review->reviewer?->full_name ?? 'Pengguna' }}</span>
                                </p>
                                @if ($review->comment)
                                    <p>{{ $review->comment }}</p>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>
    </div>
@endsection
