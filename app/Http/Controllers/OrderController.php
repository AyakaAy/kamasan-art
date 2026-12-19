<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    /**
     * Mengambil produk dari database untuk formulir pemesanan.
     */
    private function findProductBySlug(string $slug): array
    {
        $product = Product::with('category')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $data = $product->toArray();
        $data['category'] = $product->category?->name ?? 'Koleksi';

        return $data;
    }

/**
 * Menampilkan formulir pemesanan.
 */
    public function create(string $slug)
    {
        $site = file_exists(resource_path('data/site.php'))
            ? require resource_path('data/site.php')
            : [];

        $product = $this->findProductBySlug($slug);

        abort_if(
            $product['order_type'] === 'ready_stock'
                && (int) $product['stock'] <= 0,
            404
        );

        // Informasi produk untuk tampilan formulir.
        $productName = $product['name'] ?? 'Karya Kamasan';
        $productImage = $product['image'] ?? null;
        $productCategory = $product['category'] ?? 'Karya Seni Kamasan';
        $productSize = $product['size'] ?? '-';

        // Normalisasi jenis pesanan.
        $orderType = strtolower(str_replace(
            [' ', '-'],
            '_',
            $product['order_type'] ?? 'ready_stock'
        ));

        $isPreOrder = $orderType === 'pre_order';

        // Ready Stock memakai harga database.
        // Pre-Order menunggu kesepakatan harga.
        $unitPrice = $isPreOrder
            ? 0
            : (float) ($product['price'] ?? 0);

        return view('orders.create', compact(
            'product',
            'site',
            'productName',
            'productImage',
            'productCategory',
            'productSize',
            'orderType',
            'isPreOrder',
            'unitPrice'
        ));
    }

    /**
     * Menyimpan pesanan ke database.
     */
    public function store(Request $request, string $slug)
    {
        $needsDeliveryAddress = in_array(
            $request->input('preferred_delivery_method'),
            ['courier', 'studio_delivery'],
            true
        );

        $validated = $request->validate([
            'buyer_name' => ['required', 'string', 'max:120'],
            'buyer_whatsapp' => [
                'required',
                'string',
                'regex:/^[0-9+\-\s()]{8,22}$/',
            ],
            'quantity' => ['required', 'integer', 'min:1'],
            'preferred_delivery_method' => [
                'required',
                Rule::in(['pickup', 'courier', 'studio_delivery']),
            ],

            'province' => [
                Rule::requiredIf($needsDeliveryAddress),
                'nullable',
                'string',
                'max:100',
            ],
            'province_name' => [
                Rule::requiredIf($needsDeliveryAddress),
                'nullable',
                'string',
                'max:100',
            ],
            'regency' => [
                Rule::requiredIf($needsDeliveryAddress),
                'nullable',
                'string',
                'max:100',
            ],
            'regency_name' => [
                Rule::requiredIf($needsDeliveryAddress),
                'nullable',
                'string',
                'max:100',
            ],
            'district' => [
                Rule::requiredIf($needsDeliveryAddress),
                'nullable',
                'string',
                'max:100',
            ],
            'district_name' => [
                Rule::requiredIf($needsDeliveryAddress),
                'nullable',
                'string',
                'max:100',
            ],
            'village' => [
                Rule::requiredIf($needsDeliveryAddress),
                'nullable',
                'string',
                'max:100',
            ],
            'village_name' => [
                Rule::requiredIf($needsDeliveryAddress),
                'nullable',
                'string',
                'max:100',
            ],
            'address' => [
                Rule::requiredIf($needsDeliveryAddress),
                'nullable',
                'string',
                'max:500',
            ],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'buyer_whatsapp.regex' => 'Format nomor WhatsApp tidak valid.',
            'province.required' => 'Provinsi wajib dipilih.',
            'province_name.required' => 'Nama provinsi wajib diisi.',
            'regency.required' => 'Kabupaten/kota wajib dipilih.',
            'regency_name.required' => 'Nama kabupaten/kota wajib diisi.',
            'district.required' => 'Kecamatan wajib dipilih.',
            'district_name.required' => 'Nama kecamatan wajib diisi.',
            'village.required' => 'Desa/kelurahan wajib dipilih.',
            'village_name.required' => 'Nama desa/kelurahan wajib diisi.',
            'address.required' => 'Alamat lengkap wajib diisi.',
        ]);

        $quantity = (int) $validated['quantity'];

        $order = DB::transaction(function () use (
            $slug,
            $validated,
            $quantity,
            $needsDeliveryAddress
        ) {
            $product = Product::where('slug', $slug)
                ->where('is_active', true)
                ->lockForUpdate()
                ->firstOrFail();

            $isReadyStock = $product->order_type === 'ready_stock';

            if ($isReadyStock) {
                abort_if(
                    $product->stock < $quantity,
                    422,
                    'Stok tidak mencukupi. Silakan periksa kembali jumlah pesanan.'
                );
            }

            $unitPrice = $isReadyStock ? $product->price : null;

            $totalAmount = $isReadyStock
                ? $unitPrice * $quantity
                : null;

            do {
                $trackingCode = 'KM-' . now()->format('Ymd')
                    . '-' . Str::upper(Str::random(8));
            } while (Order::where('order_code', $trackingCode)->exists());

            $addressDetail = null;

            if ($needsDeliveryAddress) {
                $addressDetail = implode(', ', array_filter([
                    $validated['village_name'] ?? null,
                    $validated['address'] ?? null,
                ]));
            }

            $order = Order::create([
                'product_id' => $product->id,
                'order_code' => $trackingCode,
                'product_name' => $product->name,
                'customer_name' => $validated['buyer_name'],
                'whatsapp' => $validated['buyer_whatsapp'],

                'province_code' => $needsDeliveryAddress
                    ? $validated['province']
                    : null,
                'province_name' => $needsDeliveryAddress
                    ? $validated['province_name']
                    : null,
                'regency_code' => $needsDeliveryAddress
                    ? $validated['regency']
                    : null,
                'regency_name' => $needsDeliveryAddress
                    ? $validated['regency_name']
                    : null,
                'district_code' => $needsDeliveryAddress
                    ? $validated['district']
                    : null,
                'district_name' => $needsDeliveryAddress
                    ? $validated['district_name']
                    : null,
                'address_detail' => $addressDetail,

                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'order_type' => $product->order_type,
                'shipping_method' => $validated['preferred_delivery_method'],
                'shipping_cost' => 0,
                'notes' => $validated['notes'] ?? null,

                'payment_status' => 'pending',
                'order_status' => 'pending_confirmation',
                'dp_amount' => 0,
                'total_amount' => $totalAmount,
            ]);

            $order->statusHistories()->create([
                'status' => 'pending_confirmation',
                'note' => 'Pesanan diterima dan menunggu konfirmasi studio.',
            ]);

            // Stok belum dikurangi saat pelanggan mengajukan pesanan.
            return $order;
        });

        return redirect()->route('orders.success', [
            'trackingCode' => $order->order_code,
        ]);
    }

    /**
     * Menampilkan ringkasan pesanan yang berhasil dibuat.
     */
    public function success(string $trackingCode)
    {
        $site = file_exists(resource_path('data/site.php'))
            ? require resource_path('data/site.php')
            : [];

        $order = Order::with('product.category')
            ->where('order_code', strtoupper(trim($trackingCode)))
            ->firstOrFail();

        $deliveryLabels = [
            'pickup' => 'Ambil di Studio',
            'courier' => 'Kurir',
            'studio_delivery' => 'Pengantaran Studio',
        ];

        $deliveryMethod = $order->shipping_method;
        $deliveryLabel = $deliveryLabels[$deliveryMethod] ?? $deliveryMethod;

        $deliveryArea = $deliveryMethod === 'pickup'
            ? 'Studio Made Kamasan, Klungkung'
            : implode(', ', array_filter([
                $order->district_name,
                $order->regency_name,
                $order->province_name,
            ]));

        $trackingCode = $order->order_code;
        $productName = $order->product_name;
        $buyerName = $order->customer_name;
        $quantity = $order->quantity;
        $orderStatus = 'Menunggu Konfirmasi';
        $totalPrice = $order->total_amount;

        $isReadyStock = $order->order_type === 'ready_stock';

        $steps = [
            [
                'number' => 1,
                'title' => $isReadyStock
                    ? 'Pengajuan Pesanan Ready Stock Diterima'
                    : 'Pengajuan & Konsultasi Spesifikasi',
                'description' => 'Formulir pemesanan diterima oleh studio.',
                'timestamp' => $order->created_at
                    ->translatedFormat('d M Y • H:i') . ' WITA',
                'state' => 'completed',
                'note' => null,
            ],
            [
                'number' => 2,
                'title' => $isReadyStock
                    ? 'Konfirmasi Stok & Pelunasan Penuh 100%'
                    : 'Kesepakatan Harga Final & Estimasi via WhatsApp',
                'description' => $isReadyStock
                    ? 'Menunggu konfirmasi ketersediaan stok dan pembayaran penuh.'
                    : 'Menunggu kesepakatan spesifikasi, estimasi waktu, dan harga final.',
                'timestamp' => null,
                'state' => 'active',
                'note' => 'Studio akan menghubungi pelanggan melalui WhatsApp.',
            ],
        ];

        return view('orders.success', compact(
            'order',
            'site',
            'trackingCode',
            'productName',
            'buyerName',
            'quantity',
            'deliveryMethod',
            'deliveryArea',
            'orderStatus',
            'totalPrice',
            'steps',
            'deliveryLabels',
            'deliveryLabel'
        ));
    }
}
