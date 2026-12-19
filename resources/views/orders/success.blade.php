
@extends('layouts.app')

@push('styles')
    @vite(['resources/css/order/order.css'])
@endpush

@section('title', 'Pemesanan Berhasil — KAMASAN ART')

@section('content')


<div class="ka-success-page">

    <section class="ka-success-container">

        <div class="ka-success-icon">
            <span>✓</span>
        </div>

        <span class="ka-eyebrow">KAMASAN ART / ORDER CONFIRMATION</span>

        <h1>Pemesanan <em>Berhasil!</em></h1>

        <p class="ka-success-description">
            Terima kasih telah memilih karya seni Kamasan.
            Pesanan Anda telah kami terima dan akan segera diproses.
        </p>

        <div class="ka-tracking-box">
            <span>KODE PELACAKAN PESANAN</span>

            <strong class="ka-tracking-code">{{ $trackingCode }}</strong>

            <p>Simpan kode ini untuk memantau perkembangan pesanan Anda.</p>
        </div>

        <div class="ka-success-detail">

            <div class="ka-success-heading">
                <span class="ka-eyebrow">ORDER DETAILS</span>
                <h2>Ringkasan Pesanan</h2>
            </div>

            <div class="ka-detail-row">
                <span>Nama Pelanggan</span>
                <strong>{{ $buyerName }}</strong>
            </div>

            <div class="ka-detail-row">
                <span>Produk</span>
                <strong>{{ $productName }}</strong>
            </div>

            <div class="ka-detail-row">
                <span>Jumlah</span>
                <strong>{{ $quantity }} item</strong>
            </div>

            <div class="ka-detail-row">
                <span>Metode Pengiriman</span>
                <strong>{{ $deliveryLabel }}</strong>
            </div>

            <div class="ka-detail-row">
                <span>Area Pengiriman</span>
                <strong>{{ $deliveryArea }}</strong>
            </div>

            <div class="ka-detail-row">
                <span>Status Pesanan</span>
                <strong class="ka-status-text">{{ $orderStatus }}</strong>
            </div>

            @if (!is_null($totalPrice))
                <div class="ka-success-total">
                    <span>Total Pesanan</span>
                    <strong>
                        Rp{{ number_format((float) $totalPrice, 0, ',', '.') }}
                    </strong>
                </div>
            @else
                <div class="ka-success-total">
                    <span>Total Pesanan</span>
                    <strong>Menunggu Konfirmasi</strong>
                </div>
            @endif

        </div>

        @if (!empty($steps))
            <div class="ka-progress-section">
                <span class="ka-eyebrow">ORDER PROGRESS</span>
                <h2>Proses Pemesanan</h2>

                <div class="ka-progress-list">
                    @foreach ($steps as $step)
                        <div class="ka-progress-item">
                            <span class="ka-progress-dot"></span>

                            <div>
                                <h3>{{ $step['title'] ?? 'Tahap Pesanan' }}</h3>

                                @if (!empty($step['description']))
                                    <p>{{ $step['description'] }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="ka-success-message">
            <span>✦</span>
            <p>
                Tim KAMASAN ART akan menghubungi Anda untuk konfirmasi
                lebih lanjut mengenai pesanan dan pembayaran.
            </p>
        </div>

            @php
                $whatsappNumber = preg_replace(
                    '/\D/',
                    '',
                    $site['contact']['whatsapp'] ?? ''
                );

                $whatsappMessage = implode("\n", [
                    'Halo KAMASAN ART, saya ingin mengonfirmasi pesanan saya.',
                    '',
                    'Kode Pesanan: ' . $trackingCode,
                    'Nama: ' . $buyerName,
                    'Produk: ' . $productName,
                    'Jumlah: ' . $quantity . ' item',
                    'Metode Penyerahan: ' . $deliveryLabel,
                    'Area Pengiriman: ' . $deliveryArea,
                    '',
                    !is_null($totalPrice)
                        ? 'Total Pesanan: Rp' . number_format((float) $totalPrice, 0, ',', '.')
                        : 'Jenis Pesanan: Pre-Order',
                    '',
                    !is_null($totalPrice)
                        ? 'Mohon konfirmasi pesanan dan informasikan langkah pembayaran selanjutnya.'
                        : 'Mohon informasikan harga final, estimasi pengerjaan, dan ketentuan DP 50%.',
                    '',
                    'Terima kasih.'
                ]);
            @endphp

            <div class="ka-success-actions">

                @if ($whatsappNumber)
                    <a
                        href="https://wa.me/{{ $whatsappNumber }}?text={{ rawurlencode($whatsappMessage) }}"
                        class="ka-success-primary"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        Konfirmasi via WhatsApp <span>↗</span>
                    </a>
                @endif

                <a href="{{ url('/tracking') }}" class="ka-success-primary">
                    Lacak Pesanan <span>→</span>
                </a>

                <a href="{{ url('/') }}" class="ka-success-secondary">
                    Kembali ke Beranda
                </a>

            </div>

        <p class="ka-success-footer">
            Thank you for preserving the heritage of Kamasan Painting.
        </p>

    </section>

</div>

@endsection
