
@extends('layouts.app')

@push('styles')
    @vite(['resources/css/order/order.css'])
@endpush

@section('title', 'Form Pemesanan — KAMASAN ART')

@section('content')

@php
    $productName = $product['name'] ?? 'Karya Kamasan';
    $productImage = $product['image'] ?? null;
    $productCategory = $product['category'] ?? 'Karya Seni Kamasan';
    $productSize = $product['size'] ?? '-';

    $orderType = strtolower(str_replace(
        [' ', '-'],
        '_',
        $product['order_type'] ?? 'ready_stock'
    ));

    $isPreOrder = $orderType === 'pre_order';
    $unitPrice = $isPreOrder ? 0 : (float) ($product['price'] ?? 0);
@endphp

<div class="ka-order-page">

    
<section class="ka-order-hero">
    <div class="ka-order-hero-content">
        <span class="ka-eyebrow">ORDER FORM</span>

        <h1>Formulir Pemesanan</h1>

        <p>
            Silakan isi informasi berikut dengan benar.
        </p>
    </div>
</section>


    <section class="ka-order-container">

      

        <form
                action="{{ route('orders.store', ['slug' => $product['slug']]) }}"
                method="POST"
                id="orderForm"
                data-unit-price="{{ $unitPrice }}"
                data-is-pre-order="{{ $isPreOrder ? '1' : '0' }}">
            @csrf

            <div class="ka-order-grid">

                {{-- KOLOM FORM --}}
                <div class="ka-form-column">

                    <div class="ka-form-section">
                        <div class="ka-section-title">
                            <span class="ka-section-number">01</span>
                            <div>
                                <h3>Informasi Pelanggan</h3>
                                <p>Informasi untuk menghubungi Anda.</p>
                            </div>
                        </div>

                        <div class="ka-form-group">
                            <label for="buyer_name">Nama Lengkap <span>*</span></label>
                            <input
                                type="text"
                                id="buyer_name"
                                name="buyer_name"
                                value="{{ old('buyer_name') }}"
                                placeholder="Masukkan nama lengkap"
                                required
                            >
                            @error('buyer_name')
                                <small class="ka-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="ka-form-group">
                            <label for="buyer_whatsapp">Nomor WhatsApp <span>*</span></label>
                            <input
                                type="tel"
                                id="buyer_whatsapp"
                                name="buyer_whatsapp"
                                value="{{ old('buyer_whatsapp') }}"
                                placeholder="Contoh: 081234567890"
                                required
                            >
                            @error('buyer_whatsapp')
                                <small class="ka-error">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="ka-form-section">
                        <div class="ka-section-title">
                            <span class="ka-section-number">02</span>
                            <div>
                                <h3>Detail Pemesanan</h3>
                                <p>Tentukan jumlah dan metode pengiriman.</p>
                            </div>
                        </div>

                        <div class="ka-form-group">
                            <label for="quantity">Jumlah Pesanan <span>*</span></label>
                            <input
                                type="number"
                                id="quantity"
                                name="quantity"
                                value="{{ old('quantity', 1) }}"
                                min="1"
                                required
                            >
                            @error('quantity')
                                <small class="ka-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="ka-form-group">
                            <label for="preferred_delivery_method">
                                Metode Pengiriman <span>*</span>
                            </label>

                            <select
                                id="preferred_delivery_method"
                                name="preferred_delivery_method"
                                required
                            >
                                <option value="pickup"
                                    {{ old('preferred_delivery_method', 'pickup') === 'pickup' ? 'selected' : '' }}>
                                    Ambil di Studio
                                </option>

                                <option value="courier"
                                    {{ old('preferred_delivery_method') === 'courier' ? 'selected' : '' }}>
                                    Kurir
                                </option>

                                <option value="studio_delivery"
                                    {{ old('preferred_delivery_method') === 'studio_delivery' ? 'selected' : '' }}>
                                    Pengantaran langsung oleh Studio
                                </option>
                            </select>

                            @error('preferred_delivery_method')
                                <small class="ka-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="ka-form-group">
    <label for="province">Provinsi <span>*</span></label>
    <select id="province" name="province" required>
        <option value="">Memuat provinsi...</option>
    </select>
    <input type="hidden" name="province_name" id="province_name">
</div>

<div class="ka-form-group">
    <label for="regency">Kabupaten / Kota <span>*</span></label>
    <select id="regency" name="regency" disabled required>
        <option value="">Pilih provinsi terlebih dahulu</option>
    </select>
    <input type="hidden" name="regency_name" id="regency_name">
</div>

                    <div class="ka-form-group">
                        <label for="district">Kecamatan <span>*</span></label>
                        <select id="district" name="district" disabled required>
                            <option value="">Pilih kabupaten terlebih dahulu</option>
                        </select>
                        <input type="hidden" name="district_name" id="district_name">
                    </div>

                    <div class="ka-form-group">
                        <label for="village">Desa / Kelurahan <span>*</span></label>
                        <select id="village" name="village" disabled required>
                            <option value="">Pilih kecamatan terlebih dahulu</option>
                        </select>
                        <input type="hidden" name="village_name" id="village_name">
                    </div>

                        <div class="ka-form-group" id="addressGroup">
                            <label for="address">Alamat Lengkap</label>
                            <textarea
                                id="address"
                                name="address"
                                rows="4"
                                placeholder="Masukkan alamat lengkap pengiriman"
                            >{{ old('address') }}</textarea>

                            @error('address')
                                <small class="ka-error">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="ka-form-section">
                        <div class="ka-section-title">
                            <span class="ka-section-number">03</span>
                            <div>
                                <h3>Informasi Tambahan</h3>
                                <p>Tambahkan catatan jika diperlukan.</p>
                            </div>
                        </div>

                        <div class="ka-form-group">
                            <label for="notes">Catatan Pemesanan</label>
                            <textarea
                                id="notes"
                                name="notes"
                                rows="4"
                                placeholder="Tuliskan catatan tambahan (opsional)"
                            >{{ old('notes') }}</textarea>
                        </div>
                    </div>

                   <a href="{{ route('products.show', ['slug' => $product['slug']]) }}"
                    class="ka-back-product-button">
                        <span>←</span>
                        <span>Kembali ke Detail Produk</span>
                    </a>

                    <button type="submit" class="ka-submit-button">
                        <span>Kirim Pemesanan</span>
                       
                    </button>

                    <p class="ka-form-disclaimer">
                        Dengan mengirim formulir ini, Anda menyatakan bahwa
                        informasi yang diberikan sudah benar.
                    </p>

                </div>

                {{-- KOLOM RINGKASAN --}}
                <aside class="ka-summary-column">

                    <div class="ka-summary-card">

                        <span class="ka-eyebrow">YOUR SELECTION</span>
                        <h3>Ringkasan Pesanan</h3>

                        @if ($productImage)
                            <div class="ka-product-image">
                                <img
                                    src="{{ asset($productImage) }}"
                                    alt="{{ $productName }}"
                                >
                            </div>
                        @endif

                        <span class="ka-product-category">
                            {{ $productCategory }}
                        </span>

                        <h4>{{ $productName }}</h4>

                        <div class="ka-product-detail">
                            <span>Ukuran</span>
                            <span>{{ $productSize }}</span>
                        </div>

                        <div class="ka-product-detail">
                            <span>Jenis Pesanan</span>
                            <span>{{ $isPreOrder ? 'Pre-Order' : 'Ready Stock' }}</span>
                        </div>

                        <div class="ka-summary-divider"></div>

                        @if ($isPreOrder)
                            <div class="ka-price-label">Estimasi Harga</div>
                            <p class="ka-preorder-price">
                                Dikonfirmasi melalui WhatsApp
                            </p>
                        @else
                            <div class="ka-price-row">
                                <span>Harga Satuan</span>
                                <strong>
                                    Rp{{ number_format($unitPrice, 0, ',', '.') }}
                                </strong>
                            </div>

                            <div class="ka-price-row">
                                <span>Jumlah</span>
                                <strong id="summaryQuantity">1</strong>
                            </div>

                            <div class="ka-summary-total">
                                <span>Total Pesanan</span>
                                <strong id="summaryTotal">
                                    Rp{{ number_format($unitPrice, 0, ',', '.') }}
                                </strong>
                            </div>
                        @endif

                        <div class="ka-summary-note">
                            <span class="ka-note-icon">✦</span>
                            <p>
                                {{ $isPreOrder
                                    ? 'Harga akhir dan detail pengerjaan akan dikonfirmasi melalui WhatsApp.'
                                    : 'Detail pembayaran akan diinformasikan setelah pesanan dikonfirmasi.' }}
                            </p>
                        </div>

                    </div>

                    <div class="ka-contact-card">
                        <span class="ka-contact-icon">✦</span>
                        <div>
                            <h4>Butuh Bantuan?</h4>
                            <p>Hubungi studio untuk informasi lebih lanjut mengenai pesanan Anda.</p>
                        </div>
                    </div>

                </aside>

            </div>
        </form>
    </section>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const quantityInput = document.getElementById('quantity');
    const deliverySelect = document.getElementById('preferred_delivery_method');
    const addressInput = document.getElementById('address');

    const summaryQuantity = document.getElementById('summaryQuantity');
    const summaryTotal = document.getElementById('summaryTotal');

    const form = document.getElementById('orderForm');

    const unitPrice = Number(form.dataset.unitPrice);
    const isPreOrder = form.dataset.isPreOrder === '1';

    function updateSummary() {
        if (!quantityInput) return;

        let quantity = parseInt(quantityInput.value) || 1;

        if (quantity < 1) {
            quantity = 1;
            quantityInput.value = 1;
        }

        if (!isPreOrder) {
            if (summaryQuantity) {
                summaryQuantity.textContent = quantity;
            }

            if (summaryTotal) {
                const total = unitPrice * quantity;

                summaryTotal.textContent = 'Rp' + new Intl.NumberFormat('id-ID')
                    .format(total);
            }
        }
    }

    function updateAddressRequirement() {
        if (!deliverySelect || !addressInput) return;

        const needsAddress = deliverySelect.value !== 'pickup';

        addressInput.required = needsAddress;
    }

    if (quantityInput) {
        quantityInput.addEventListener('input', updateSummary);
        updateSummary();
    }

    if (deliverySelect) {
        deliverySelect.addEventListener('change', updateAddressRequirement);
        updateAddressRequirement();
    }
});
</script>
@endpush


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
   const baseUrl = '/api/wilayah';

    const province = document.getElementById('province');
    const regency = document.getElementById('regency');
    const district = document.getElementById('district');
    const village = document.getElementById('village');

    const deliverySelect = document.getElementById('preferred_delivery_method');

    const fields = [
        { select: province, hidden: 'province_name' },
        { select: regency, hidden: 'regency_name' },
        { select: district, hidden: 'district_name' },
        { select: village, hidden: 'village_name' }
    ];

    async function loadRegions(url, select, placeholder) {
        select.disabled = true;
        select.innerHTML = `<option value="">Memuat data...</option>`;

        try {
            const response = await fetch(`${url}?limit=1000&page=1`);

            if (!response.ok) {
                throw new Error('Gagal mengambil data wilayah');
            }

            const result = await response.json();

            if (result.status !== 'success' || !Array.isArray(result.data)) {
                throw new Error('Format data wilayah tidak sesuai');
            }

            select.innerHTML = `<option value="">${placeholder}</option>`;

            result.data.forEach(function (item) {
                const option = document.createElement('option');
                option.value = item.code;
                option.textContent = item.name;
                select.appendChild(option);
            });

            select.disabled = false;

        } catch (error) {
            select.innerHTML = '<option value="">Gagal memuat data. Coba lagi.</option>';
            console.error(error);
        }
    }

    function resetSelect(select, message) {
        select.innerHTML = `<option value="">${message}</option>`;
        select.disabled = true;
    }

    function updateHidden(selectId, hiddenId) {
        const select = document.getElementById(selectId);
        const hidden = document.getElementById(hiddenId);

        hidden.value = select.selectedOptions[0]?.textContent || '';
    }

    province.addEventListener('change', async function () {
        updateHidden('province', 'province_name');

        resetSelect(regency, 'Pilih kabupaten terlebih dahulu');
        resetSelect(district, 'Pilih kecamatan terlebih dahulu');
        resetSelect(village, 'Pilih desa terlebih dahulu');

        document.getElementById('regency_name').value = '';
        document.getElementById('district_name').value = '';
        document.getElementById('village_name').value = '';

        if (this.value) {
            await loadRegions(
                `${baseUrl}/regencies/${this.value}`,
                regency,
                'Pilih Kabupaten / Kota'
            );
        }
    });

    regency.addEventListener('change', async function () {
        updateHidden('regency', 'regency_name');

        resetSelect(district, 'Pilih kecamatan terlebih dahulu');
        resetSelect(village, 'Pilih desa terlebih dahulu');

        document.getElementById('district_name').value = '';
        document.getElementById('village_name').value = '';

        if (this.value) {
            await loadRegions(
                `${baseUrl}/districts/${this.value}`,
                district,
                'Pilih Kecamatan'
            );
        }
    });

    district.addEventListener('change', async function () {
        updateHidden('district', 'district_name');

        resetSelect(village, 'Pilih desa terlebih dahulu');
        document.getElementById('village_name').value = '';

        if (this.value) {
            await loadRegions(
                `${baseUrl}/villages/${this.value}`,
                village,
                'Pilih Desa / Kelurahan'
            );
        }
    });

    village.addEventListener('change', function () {
        updateHidden('village', 'village_name');
    });

    function updateLocationRequirement() {
        const required = deliverySelect.value !== 'pickup';

        fields.forEach(function (field) {
            field.select.required = required;
        });
    }

    deliverySelect.addEventListener('change', updateLocationRequirement);
    updateLocationRequirement();

    loadRegions(
        `${baseUrl}/provinces`,
        province,
        'Pilih Provinsi'
    );
});
</script>
@endpush
