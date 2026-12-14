@extends('layouts.app')

@section('title', $mine ? 'Barang saya' : 'Katalog')

@section('content')
    <section aria-labelledby="page-title">
        <div class="page-heading">
            <div class="page-heading-copy">
                <p class="eyebrow">{{ $mine ? 'Listing saya' : 'Katalog kampus' }}</p>
                <h1 id="page-title">{{ $mine ? 'Barang saya' : 'Katalog barang' }}</h1>
                <p class="intro">
                    {{ $mine
                        ? 'Semua listing milik Anda, termasuk draf dan yang dijeda.'
                        : 'Barang yang sedang tersedia untuk disewa di kampus.' }}
                </p>
            </div>
            <p class="catalog-count" data-catalog-count>{{ $items->total() }} barang</p>
        </div>

        @php
            $filterQuery = array_filter([
                'mine' => $mine ? 1 : null,
                'q' => $search !== '' ? $search : null,
                'sort' => $sort !== 'default' ? $sort : null,
            ], fn ($value) => $value !== null);
            $hasFilters = $search !== '' || ($category !== '' && $category !== 'all');
        @endphp

        <form class="catalog-toolbar" method="GET" action="{{ route('items.index') }}" role="search" data-catalog-form>
            @if ($mine)
                <input type="hidden" name="mine" value="1">
            @endif
            <div class="field search-field">
                <label class="visually-hidden" for="catalog-search">Cari barang</label>
                <div class="search-control">
                    <input id="catalog-search" type="search" name="q" value="{{ $search }}"
                           placeholder="Cari barang, kategori, atau lokasi"
                           data-catalog-search autocomplete="off" enterkeyhint="search">
                    <button class="secondary-action" type="submit">Cari</button>
                </div>
            </div>
            <div class="field sort-field">
                <label class="visually-hidden" for="catalog-sort">Urutkan</label>
                <select id="catalog-sort" name="sort" data-catalog-sort>
                    <option value="default" @selected($sort === 'default')>Urutan katalog</option>
                    <option value="price-asc" @selected($sort === 'price-asc')>Harga terendah</option>
                    <option value="price-desc" @selected($sort === 'price-desc')>Harga tertinggi</option>
                    <option value="title" @selected($sort === 'title')>Nama A–Z</option>
                </select>
            </div>
        </form>

        @if ($categories->isNotEmpty())
            <div class="filter-tabs" role="group" aria-label="Saring kategori">
                <a class="{{ $hasFilters && $category !== '' && $category !== 'all' ? '' : 'is-current' }}"
                   href="{{ route('items.index', $filterQuery) }}"
                   @if ($category === '' || $category === 'all') aria-current="true" @endif>Semua</a>
                @foreach ($categories as $name)
                    <a class="{{ $category === $name ? 'is-current' : '' }}"
                       href="{{ route('items.index', $filterQuery + ['category' => $name]) }}"
                       @if ($category === $name) aria-current="true" @endif>
                        {{ $name }}
                    </a>
                @endforeach
            </div>
        @endif

        @if ($items->isEmpty())
            <div class="empty-state">
                @if ($hasFilters)
                    <p>Tidak ada barang yang cocok dengan pencarian atau kategori itu.</p>
                    <a class="secondary-action" href="{{ route('items.index', array_filter(['mine' => $mine ? 1 : null])) }}">Hapus pencarian</a>
                @else
                    <p>{{ $mine ? 'Belum ada listing milik Anda.' : 'Belum ada barang yang aktif di katalog.' }}</p>
                    <a class="primary-action" href="{{ route('items.create') }}">Tambah barang pertama</a>
                @endif
            </div>
        @else
            <ul class="item-grid">
                @foreach ($items as $item)
                    @php($primary = $item->primaryPhoto)
                    <li class="item-card">
                        <div class="item-photo-wrap">
                            <a class="item-photo" href="{{ route('items.show', $item) }}" tabindex="-1" aria-hidden="true">
                                @if ($primary && \Illuminate\Support\Facades\Storage::disk('local')->exists($primary->file_path))
                                    <img src="{{ route('items.photos.show', [$item, $primary]) }}"
                                         alt="" width="640" height="360" loading="lazy">
                                @else
                                    <span class="photo-placeholder">Belum ada foto</span>
                                @endif
                            </a>
                            @if ($item->status === 'ACTIVE')
                                <span class="status-badge status-active">Tersedia</span>
                            @else
                                <span class="status-badge status-paused">Tidak tersedia</span>
                            @endif
                        </div>

                        <div class="item-body">
                            <p class="item-meta">
                                <span>{{ $item->category?->name ?? 'Tanpa kategori' }}</span>
                                @if ($mine)
                                    @include('partials.status-badge', ['status' => $item->status])
                                @endif
                            </p>

                            <h2 class="item-title">
                                <a href="{{ route('items.show', $item) }}">{{ $item->title }}</a>
                            </h2>

                            @if ((int) $item->review_count > 0)
                                <p class="item-rating">
                                    <span class="stars" aria-hidden="true">{{ str_repeat('★', (int) round((float) $item->average_rating)) }}{{ str_repeat('☆', 5 - (int) round((float) $item->average_rating)) }}</span>
                                    {{ number_format((float) $item->average_rating, 1, ',', '.') }} ({{ $item->review_count }})
                                    · {{ $item->owner?->full_name ?? 'Tanpa pemilik' }}
                                </p>
                            @else
                                <p class="item-rating">Belum ada ulasan · {{ $item->owner?->full_name ?? 'Tanpa pemilik' }}</p>
                            @endif

                            <p class="item-description">{{ \Illuminate\Support\Str::limit($item->description, 96) }}</p>

                            <div class="item-price-row">
                                <p class="item-price">Rp{{ number_format((float) $item->daily_rate, 0, ',', '.') }} <span class="unit">/ hari</span></p>
                                <p class="item-deposit">Deposit Rp{{ number_format((float) $item->deposit_amount, 0, ',', '.') }}</p>
                            </div>

                            <ul class="item-facts">
                                <li>Kondisi: {{ \App\Models\Item::CONDITION_LABELS[$item->condition] ?? 'tidak diketahui' }}</li>
                                <li>{{ $item->pickup_point }}</li>
                            </ul>

                            @if ($mine)
                                <a class="secondary-action" href="{{ route('items.edit', $item) }}">Kelola listing</a>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>

            {{ $items->links('items.pagination') }}
        @endif
    </section>
@endsection
