<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    private function statusInfo(string $status): array
    {
        return match ($status) {
            'pending_confirmation' => [
                'label' => 'Menunggu Konfirmasi',
                'title' => 'Pesanan Menunggu Konfirmasi Studio',
                'description' => 'Pengajuan pesanan telah diterima dan sedang menunggu pemeriksaan admin.',
            ],
            'confirmed' => [
                'label' => 'Pesanan Dikonfirmasi',
                'title' => 'Pesanan Telah Dikonfirmasi',
                'description' => 'Admin studio telah mengonfirmasi pesanan.',
            ],
            'processing' => [
                'label' => 'Sedang Diproses',
                'title' => 'Pesanan Sedang Diproses',
                'description' => 'Pesanan sedang ditangani oleh studio Kamasan.',
            ],
            'shipped' => [
                'label' => 'Dalam Pengiriman',
                'title' => 'Pesanan Telah Diserahkan',
                'description' => 'Pesanan telah memasuki tahap pengiriman atau penyerahan.',
            ],
            'completed' => [
                'label' => 'Selesai',
                'title' => 'Pesanan Telah Selesai',
                'description' => 'Pesanan telah selesai diserahkan kepada pelanggan.',
            ],
            'cancelled' => [
                'label' => 'Dibatalkan',
                'title' => 'Pesanan Dibatalkan',
                'description' => 'Pesanan ini telah dibatalkan oleh studio.',
            ],
            default => [
                'label' => 'Status Tidak Diketahui',
                'title' => 'Status Pesanan',
                'description' => 'Informasi status pesanan belum tersedia.',
            ],
        };
    }

    private function paymentInfo(string $status): array
    {
        return match ($status) {
            'pending' => [
                'badge' => 'Menunggu Pembayaran',
                'title' => 'Pembayaran Belum Terverifikasi',
            ],
            'partially_paid' => [
                'badge' => 'Pembayaran Sebagian',
                'title' => 'Pembayaran Sebagian Telah Dicatat',
            ],
            'paid' => [
                'badge' => 'Lunas',
                'title' => 'Pembayaran Telah Lunas',
            ],
            'rejected' => [
                'badge' => 'Pembayaran Ditolak',
                'title' => 'Pembayaran Belum Dapat Diverifikasi',
            ],
            'refunded' => [
                'badge' => 'Dana Dikembalikan',
                'title' => 'Pembayaran Telah Dikembalikan',
            ],
            default => [
                'badge' => 'Status Pembayaran',
                'title' => 'Informasi Pembayaran',
            ],
        };
    }

    private function maskName(string $name): string
    {
        return collect(preg_split('/\s+/', trim($name)))
            ->filter()
            ->map(function ($word) {
                $firstLetter = mb_substr($word, 0, 1);
                $remainingLength = mb_strlen($word) - 1;

                return $firstLetter . str_repeat(
                    '*',
                    max(2, $remainingLength)
                );
            })
            ->implode(' ');
    }

    private function formatPrice(?int $price): string
    {
        if ($price === null) {
            return 'Menunggu Kesepakatan Harga';
        }

        return 'Rp ' . number_format($price, 0, ',', '.');
    }

    private function buildTimeline(Order $order): array
    {
        $statusLabels = [
            'pending_confirmation' => 'Pengajuan Pesanan Diterima',
            'confirmed' => 'Konfirmasi Pesanan',
            'processing' => 'Proses Pengerjaan Pesanan',
            'shipped' => 'Penyerahan / Pengiriman Pesanan',
            'completed' => 'Pesanan Selesai',
            'cancelled' => 'Pesanan Dibatalkan',
        ];

        $statusDescriptions = [
            'pending_confirmation' => 'Pengajuan pesanan telah diterima oleh studio.',
            'confirmed' => 'Pesanan telah dikonfirmasi oleh admin studio.',
            'processing' => 'Pesanan sedang ditangani oleh studio.',
            'shipped' => 'Pesanan telah diserahkan atau dikirim.',
            'completed' => 'Pesanan telah selesai.',
            'cancelled' => 'Pesanan telah dibatalkan.',
        ];

        $steps = [];

        $steps[] = [
            'num' => 1,
            'title' => 'Pengajuan Pesanan Diterima',
            'time' => $order->created_at?->copy()
                            ->setTimezone('Asia/Makassar')
                            ->format('d M Y H:i') ?? '-',
            'desc' => 'Pengajuan pesanan telah diterima dan kode pelacakan diterbitkan.',
            'state' => 'completed',
        ];

        $histories = $order->statusHistories()
            ->orderBy('created_at')
            ->get();

        foreach ($histories as $history) {
            // Status awal sudah diwakili oleh pengajuan pesanan.
            if (
                $history->status === 'pending_confirmation'
                && count($steps) === 1
            ) {
                continue;
            }

            $steps[] = [
                'num' => count($steps) + 1,
                'title' => $statusLabels[$history->status] ?? 'Perubahan Status Pesanan',
                'time' => $history->created_at?->copy()
                                ->setTimezone('Asia/Makassar')
                                ->format('d M Y H:i') ?? '-',
                'desc' => $history->note ?: (
                    $statusDescriptions[$history->status]
                    ?? 'Status pesanan diperbarui.'
                ),
                'state' => 'completed',
            ];
        }

        $lastStep = count($steps) - 1;
        $lastRecordedTitle = $steps[$lastStep]['title'];

        $currentStatusTitle = $statusLabels[$order->order_status]
            ?? 'Perubahan Status Pesanan';

        if (
            $lastRecordedTitle !== $currentStatusTitle
            && $order->order_status !== 'pending_confirmation'
        ) {
            $steps[] = [
                'num' => count($steps) + 1,
                'title' => $currentStatusTitle,
                'time' => 'Waktu perubahan belum tercatat',
                'desc' => $statusDescriptions[$order->order_status]
                    ?? 'Status pesanan diperbarui.',
                'state' => 'active',
            ];
        } else {
            $lastStep = count($steps) - 1;
            $steps[$lastStep]['state'] = 'active';
        }

        return $steps;
    }

    private function prepareOrder(Order $order): array
    {
        $product = $order->product;
        $category = $product?->category;

        $isReadyStock = $order->order_type === 'ready_stock';

        $status = $this->statusInfo($order->order_status);
        $payment = $this->paymentInfo($order->payment_status);

        $totalAmount = $order->total_amount;
        $dpAmount = (int) $order->dp_amount;

        $balanceAmount = $totalAmount !== null
            ? max(0, $totalAmount - $dpAmount)
            : null;

        $shippingLabels = [
            'pickup' => 'Pengambilan Langsung di Studio',
            'courier' => 'Pengiriman Kurir / Ekspedisi',
            'studio_delivery' => 'Antar Langsung oleh Studio',
        ];

        $destination = $order->shipping_method === 'pickup'
            ? 'Studio Made Kamasan, Klungkung'
            : collect([
                $order->district_name,
                $order->regency_name,
                $order->province_name,
            ])->filter()->implode(', ');

        if ($destination === '') {
            $destination = 'Informasi tujuan belum tersedia';
        }

        $steps = $this->buildTimeline($order);

        $latestHistory = $order->statusHistories()
            ->latest('created_at')
            ->first();

        return [
            'code' => $order->order_code,
            'type' => $order->order_type,

            'type_label' => $isReadyStock
                ? 'Ready Stock (Pembayaran Penuh)'
                : 'Pre-Order Kustom',

            'product_name' => $order->product_name,
            'product_category' => $category?->name ?? 'Kategori Tidak Tersedia',
            'dimensions' => collect([
                $product?->size,
                $product?->material,
            ])->filter()->implode(' • ') ?: 'Informasi ukuran belum tersedia',

            'image' => $product?->image ?? '',

            'quantity' => $order->quantity,
            'masked_buyer' => $this->maskName($order->customer_name),

           'created_at' => $order->created_at?->copy()
                                    ->setTimezone('Asia/Makassar')
                                    ->format('d M Y') ?? '-',

            'estimate' => 'Estimasi akan dikonfirmasi melalui WhatsApp.',

            'delivery_method' => $shippingLabels[$order->shipping_method]
                ?? 'Metode penyerahan belum tersedia',

            'destination' => $destination,

            'status_badge' => $status['label'],
            'status_title' => $status['title'],
            'status_desc' => $latestHistory?->note
                ?: $status['description'],

            'payment_badge' => $payment['badge'],
            'payment_title' => $payment['title'],

            'total_price' => $this->formatPrice($totalAmount),
            'dp_amount' => $dpAmount > 0
                ? $this->formatPrice($dpAmount)
                : 'Belum ada DP yang tercatat',

            'balance_amount' => $balanceAmount !== null
                ? $this->formatPrice($balanceAmount)
                : 'Menunggu Kesepakatan Harga',

            'paid_date' => 'Tanggal verifikasi belum tersedia',

            'active_step' => count($steps),
            'total_steps' => count($steps),
            'steps' => $steps,
        ];
    }

    public function index()
    {
        return view('tracking.index');
    }

    public function show(Request $request)
    {
        $code = strtoupper(trim((string) $request->query('code', '')));

        if ($code === '') {
            return redirect()->route('tracking.index');
        }

        $order = Order::with(['product.category'])
            ->where('order_code', $code)
            ->first();

        if (!$order) {
            return redirect()
                ->route('tracking.index')
                ->with('not_found_code', $code);
        }

        return view('tracking.show', [
            'order' => $this->prepareOrder($order),
        ]);
    }
}
