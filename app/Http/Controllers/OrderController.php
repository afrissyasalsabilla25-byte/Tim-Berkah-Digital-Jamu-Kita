<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * WhatsApp number for order confirmation (format: 628xxx).
     */
    private const ADMIN_WHATSAPP = '6281234567890';

    /**
     * Display the guest order form.
     */
    public function create(Request $request): View
    {
        $products = Product::query()
            ->where('is_available', true)
            ->where('stock', '>', 0)
            ->orderBy('id')
            ->get();

        return view('orders.create', [
            'products' => $products,
            'selectedProductId' => $request->integer('product'),
        ]);
    }

    /**
     * Store a new guest order inside a database transaction.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'min:8', 'max:25', 'regex:/^[0-9+\-\s()]+$/'],
            'address' => ['required', 'string', 'min:5', 'max:500'],
            'notes' => ['nullable', 'string', 'max:500'],
            'quantities' => ['required', 'array'],
            'quantities.*' => ['nullable', 'integer', 'min:0', 'max:99'],
        ], [
            'customer_name.required' => 'Nama lengkap wajib diisi.',
            'customer_name.max' => 'Nama lengkap maksimal 120 karakter.',
            'phone.required' => 'Nomor HP atau WhatsApp wajib diisi.',
            'phone.min' => 'Nomor HP atau WhatsApp minimal 8 digit.',
            'phone.max' => 'Nomor HP atau WhatsApp maksimal 25 karakter.',
            'phone.regex' => 'Format nomor HP atau WhatsApp tidak valid.',
            'address.required' => 'Alamat pengiriman wajib diisi.',
            'address.min' => 'Alamat pengiriman terlalu singkat, mohon lengkapi.',
            'address.max' => 'Alamat pengiriman maksimal 500 karakter.',
            'notes.max' => 'Catatan maksimal 500 karakter.',
            'quantities.required' => 'Silakan pilih minimal 1 botol jamu.',
            'quantities.*.integer' => 'Jumlah pesanan harus berupa angka bulat.',
            'quantities.*.min' => 'Jumlah pesanan tidak boleh kurang dari 0.',
            'quantities.*.max' => 'Jumlah pesanan maksimal 99 botol per produk.',
        ]);

        $selectedQuantities = collect($validated['quantities'])
            ->map(fn (mixed $qty): int => (int) ($qty ?? 0))
            ->filter(fn (int $qty): bool => $qty > 0);

        if ($selectedQuantities->isEmpty()) {
            throw ValidationException::withMessages([
                'quantities' => 'Silakan pilih minimal 1 botol jamu yang ingin dipesan.',
            ]);
        }

        $order = DB::transaction(function () use ($validated, $selectedQuantities): Order {
            $products = Product::query()
                ->whereIn('id', $selectedQuantities->keys()->all())
                ->where('is_available', true)
                ->where('stock', '>', 0)
                ->get()
                ->keyBy('id');

            if ($products->count() !== $selectedQuantities->count()) {
                throw ValidationException::withMessages([
                    'quantities' => 'Sebagian produk yang dipilih sedang tidak tersedia. Silakan muat ulang halaman.',
                ]);
            }

            $total = 0;
            $lineItems = [];

            foreach ($selectedQuantities as $productId => $quantity) {
                $product = $products->get((int) $productId);
                if ($quantity > $product->stock) {
                    throw ValidationException::withMessages([
                        'quantities' => "Stok {$product->name} hanya tersisa {$product->stock} {$product->unit}.",
                    ]);
                }

                $price = (int) $product->price;
                $total += $price * $quantity;

                $lineItems[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $price,
                ];
            }

            $order = Order::create([
                'order_code' => $this->generateUniqueOrderCode(),
                'customer_name' => $validated['customer_name'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'notes' => $validated['notes'] ?? null,
                'total' => $total,
                'status' => 'pending',
            ]);

            foreach ($lineItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);
            }

            return $order;
        });

        return redirect()->route('orders.success', $order);
    }

    /**
     * Display the order confirmation page with WhatsApp link.
     */
    public function success(Order $order): View
    {
        $order->load('items.product');

        $whatsappUrl = $this->buildWhatsAppUrl($order);

        return view('orders.success', [
            'order' => $order,
            'whatsappUrl' => $whatsappUrl,
        ]);
    }

    private function generateUniqueOrderCode(): string
    {
        do {
            $code = 'JK-'.now()->format('Ymd').'-'.strtoupper(Str::random(4));
        } while (Order::where('order_code', $code)->exists());

        return $code;
    }

    private function buildWhatsAppUrl(Order $order): string
    {
        $lines = [
            'Halo Dapur Pak Dot (Jamu Kita), saya ingin konfirmasi pesanan:',
            '',
            'Kode Pesanan: *'.$order->order_code.'*',
            'Nama: '.$order->customer_name,
            'No. HP/WA: '.$order->phone,
            'Alamat: '.$order->address,
            '',
            '*Daftar Pesanan:*',
        ];

        foreach ($order->items as $item) {
            $productName = $item->product?->name ?? 'Produk Jamu';
            $subtotal = number_format($item->price * $item->quantity, 0, ',', '.');
            $lines[] = '- '.$productName.' x '.$item->quantity.' (Rp '.$subtotal.')';
        }

        $lines[] = '';
        $lines[] = '*Total Pembayaran: Rp '.number_format($order->total, 0, ',', '.').'*';

        if (! empty($order->notes)) {
            $lines[] = 'Catatan: '.$order->notes;
        }

        $lines[] = '';
        $lines[] = 'Terima kasih.';

        $message = implode("\n", $lines);

        return 'https://wa.me/'.self::ADMIN_WHATSAPP.'?text='.rawurlencode($message);
    }
}
