<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminOrderController extends Controller
{
    /**
     * Menampilkan daftar pesanan masuk untuk dashboard admin.
     */
    public function index(Request $request): Response
    {
        $status = $request->query('status');
        $search = $request->query('search');

        $query = Order::with(['items.material', 'statusHistories.changer'])
            ->latest('created_at');

        // Filter status
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        // Pencarian kode pesanan, nama pembeli, atau nomor WhatsApp
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('whatsapp', 'like', "%{$search}%");
            });
        }

        $orders = $query->paginate(10)->withQueryString();

        // Statistik pesanan untuk KPI cards
        $stats = [
            'total'               => Order::count(),
            'menunggu_konfirmasi' => Order::where('status', 'Menunggu Konfirmasi')->count(),
            'diproses'            => Order::where('status', 'Diproses')->count(),
            'dikirim'             => Order::where('status', 'Dikirim')->count(),
            'selesai'             => Order::where('status', 'Selesai')->count(),
            'dibatalkan'          => Order::where('status', 'Dibatalkan')->count(),
            'total_revenue'       => (float) Order::where('status', 'Selesai')->sum('material_total'),
        ];

        $setting = Setting::first();

        // Data grafik kategori material terlaris dari transaksi non-batal
        $categoryChart = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('materials', 'order_items.material_id', '=', 'materials.id')
            ->join('categories', 'materials.category_id', '=', 'categories.id')
            ->where('orders.status', '!=', 'Dibatalkan')
            ->groupBy('categories.id', 'categories.name')
            ->selectRaw('categories.name, COALESCE(SUM(order_items.quantity), 0) as total_qty, COALESCE(SUM(order_items.subtotal), 0) as total_revenue')
            ->orderByDesc('total_qty')
            ->get();

        return Inertia::render('Dashboard', [
            'orders'        => $orders,
            'filters'       => [
                'status' => $status ?? 'all',
                'search' => $search ?? '',
            ],
            'stats'         => $stats,
            'categoryChart' => $categoryChart,
            'setting'       => $setting,
        ]);
    }

    /**
     * Mengekspor daftar pesanan (sesuai filter) ke file CSV untuk pembukuan toko.
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $status = $request->query('status');
        $search = $request->query('search');

        $query = Order::query()->latest('created_at');

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('whatsapp', 'like', "%{$search}%");
            });
        }

        $orders = $query->get();
        $filename = 'rekap-pesanan-materialku-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($orders) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM agar Excel membaca karakter dengan benar
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Kode Pesanan',
                'Tanggal',
                'Nama Pemesan',
                'WhatsApp',
                'Alamat',
                'Zona Kirim',
                'Jarak (Km)',
                'Armada',
                'Subtotal Material',
                'Ongkir',
                'Total Estimasi',
                'Status',
                'Status Pembayaran',
                'Catatan Admin',
            ]);

            foreach ($orders as $order) {
                $shipping = $order->shipping_cost !== null ? (float) $order->shipping_cost : 0;
                $total = (float) $order->material_total + $shipping;

                fputcsv($handle, [
                    $order->order_code,
                    optional($order->created_at)->format('Y-m-d H:i'),
                    $order->customer_name,
                    $order->whatsapp,
                    $order->address,
                    $order->shipping_zone ?? '-',
                    $order->distance_km ?? '-',
                    $order->shipping_fleet ?? '-',
                    (float) $order->material_total,
                    $order->shipping_cost !== null ? (float) $order->shipping_cost : 'Konfirmasi WA',
                    $total,
                    $order->status,
                    $order->payment_status ?? 'unpaid',
                    $order->admin_note ?? '',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Memperbarui status pesanan dan mencatat riwayat perubahannya.
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status'     => 'required|string|in:Menunggu Konfirmasi,Diproses,Dikirim,Selesai,Dibatalkan',
            'admin_note' => 'nullable|string|max:1000',
        ]);

        $fromStatus = $order->status;
        $toStatus   = $validated['status'];

        $order->update([
            'status'     => $toStatus,
            'admin_note' => $validated['admin_note'] ?? $order->admin_note,
        ]);

        // Catat ke riwayat perubahan status jika status berubah atau ada catatan
        if ($fromStatus !== $toStatus || !empty($validated['admin_note'])) {
            OrderStatusHistory::create([
                'order_id'    => $order->id,
                'from_status' => $fromStatus,
                'to_status'   => $toStatus,
                'changed_by'  => auth()->id(),
                'note'        => $validated['admin_note'] ?? null,
                'created_at'  => now(),
            ]);
        }

        return back()->with('success', "Status pesanan {$order->order_code} berhasil diperbarui menjadi '{$toStatus}'.");
    }

    /**
     * Memverifikasi atau menolak bukti transfer / DP pesanan oleh admin.
     */
    public function updatePaymentStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'payment_status' => 'required|string|in:verified,rejected',
            'note' => 'nullable|string|max:500',
        ]);

        $order->update([
            'payment_status' => $validated['payment_status'],
        ]);

        $label = $validated['payment_status'] === 'verified'
            ? 'Bukti pembayaran diverifikasi (SAH) oleh admin.'
            : 'Bukti pembayaran ditolak oleh admin. Pembeli diminta mengunggah ulang.';

        if (!empty($validated['note'])) {
            $label .= ' Catatan: ' . $validated['note'];
        }

        OrderStatusHistory::create([
            'order_id' => $order->id,
            'from_status' => $order->status,
            'to_status' => $order->status,
            'changed_by' => auth()->id(),
            'note' => $label,
            'created_at' => now(),
        ]);

        $flashText = $validated['payment_status'] === 'verified'
            ? "Pembayaran pesanan {$order->order_code} berhasil diverifikasi."
            : "Bukti pembayaran pesanan {$order->order_code} ditolak.";

        return back()->with('success', $flashText);
    }
}
