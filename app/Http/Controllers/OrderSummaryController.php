<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Services\WhatsAppMessageBuilder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class OrderSummaryController extends Controller
{
    public function show(string $orderCode, Request $request): Response
    {
        $order = Order::with(['items.material', 'statusHistories'])
            ->where('order_code', $orderCode)
            ->firstOrFail();

        $token = $request->query('token');
        $isAuthorized = false;

        if ($token && hash('sha256', $token) === $order->tracking_token_hash) {
            $isAuthorized = true;
        } elseif (auth()->check()) {
            $isAuthorized = true;
        }

        $setting = Setting::first();
        $whatsappUrl = WhatsAppMessageBuilder::generateWhatsAppUrl($order, $setting);
        $whatsappMessage = WhatsAppMessageBuilder::buildOrderMessage($order, $setting);

        return Inertia::render('Order/Summary', [
            'order' => $order,
            'isAuthorized' => $isAuthorized,
            'whatsappUrl' => $whatsappUrl,
            'whatsappMessage' => $whatsappMessage,
            'setting' => $setting,
        ]);
    }

    /**
     * Halaman publik Lacak / Cek Status Pesanan berdasarkan kode pesanan.
     */
    public function track(Request $request): Response
    {
        $searchedCode = strtoupper(trim((string) $request->query('order_code', '')));
        $setting = Setting::first();

        $order = null;
        $whatsappUrl = null;
        $notFound = false;

        if ($searchedCode !== '') {
            $order = Order::with([
                'items.material',
                'testimonial',
                'statusHistories' => function ($query) {
                    $query->latest('created_at');
                },
            ])
                ->where('order_code', $searchedCode)
                ->first();

            if ($order) {
                $whatsappUrl = WhatsAppMessageBuilder::generateWhatsAppUrl($order, $setting);
            } else {
                $notFound = true;
            }
        }

        return Inertia::render('Order/Track', [
            'searchedCode' => $searchedCode,
            'order' => $order,
            'notFound' => $notFound,
            'whatsappUrl' => $whatsappUrl,
            'setting' => $setting,
        ]);
    }

    /**
     * Upload bukti transfer / DP oleh pembeli tamu pada halaman Lacak Pesanan.
     */
    public function uploadPaymentProof(string $orderCode, Request $request): RedirectResponse
    {
        $order = Order::where('order_code', strtoupper(trim($orderCode)))->firstOrFail();

        if ($order->status === 'Dibatalkan') {
            return back()->with('error', 'Pesanan ini telah dibatalkan sehingga tidak dapat mengunggah bukti pembayaran.');
        }

        if ($order->payment_status === 'verified') {
            return back()->with('error', 'Pembayaran untuk pesanan ini sudah terverifikasi oleh admin.');
        }

        $validated = $request->validate([
            'payment_proof' => 'required|image|mimes:jpg,jpeg,png,webp|max:3072',
            'payment_proof_note' => 'nullable|string|max:500',
        ]);

        // Hapus bukti lama jika pembeli mengunggah ulang
        if ($order->payment_proof_path && str_starts_with($order->payment_proof_path, '/storage/')) {
            $oldRelative = str_replace('/storage/', '', $order->payment_proof_path);
            Storage::disk('public')->delete($oldRelative);
        }

        $storedPath = $request->file('payment_proof')->store('payment_proofs', 'public');
        $proofPath = '/storage/' . $storedPath;

        $order->update([
            'payment_proof_path' => $proofPath,
            'payment_proof_note' => $validated['payment_proof_note'] ?? null,
            'payment_status' => 'pending_verification',
            'payment_proof_uploaded_at' => now(),
        ]);

        $noteText = 'Pembeli mengunggah bukti transfer / DP.';
        if (!empty($validated['payment_proof_note'])) {
            $noteText .= ' Catatan: ' . $validated['payment_proof_note'];
        }

        OrderStatusHistory::create([
            'order_id' => $order->id,
            'from_status' => $order->status,
            'to_status' => $order->status,
            'changed_by' => null,
            'note' => $noteText,
            'created_at' => now(),
        ]);

        return back()->with('success', 'Bukti transfer / DP berhasil dikirim. Admin akan segera memverifikasi pembayaran Anda.');
    }

    /**
     * Menyimpan rating & ulasan pembeli untuk pesanan yang sudah selesai.
     */
    public function storeTestimonial(string $orderCode, Request $request): RedirectResponse
    {
        $order = Order::with('testimonial')
            ->where('order_code', strtoupper(trim($orderCode)))
            ->firstOrFail();

        if ($order->status !== 'Selesai') {
            return back()->with('error', 'Ulasan hanya dapat diberikan setelah pesanan berstatus Selesai.');
        }

        if ($order->testimonial) {
            return back()->with('error', 'Pesanan ini sudah memiliki ulasan. Terima kasih!');
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'customer_role' => 'nullable|string|max:100',
            'comment' => 'required|string|min:5|max:500',
        ]);

        Testimonial::create([
            'order_id' => $order->id,
            'customer_name' => $order->customer_name,
            'customer_role' => $validated['customer_role'] ?: 'Pelanggan Terverifikasi',
            'rating' => (int) $validated['rating'],
            'comment' => $validated['comment'],
            'is_featured' => true,
        ]);

        return back()->with('success', 'Terima kasih! Ulasan dan rating Anda sudah tampil di beranda MATERIALKU.');
    }
}
