<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdminSettingController extends Controller
{
    /**
     * Menampilkan halaman pengaturan informasi toko & template WhatsApp.
     */
    public function edit(): Response
    {
        $setting = Setting::firstOrCreate(
            ['id' => 1],
            [
                'store_name' => 'TB. Mandiri Sejahtera Abadi',
                'store_whatsapp' => '6281234567890',
                'store_address' => 'Jl. Soekarno-Hatta No. 88, By Pass, Kota Bandar Lampung',
                'weekday_hours' => '07.30 – 17.00 WIB',
                'sunday_hours' => '08.00 – 14.00 WIB',
                'holiday_note' => null,
                'message_template' => "Halo Admin MATERIALKU, saya ingin mengonfirmasi pesanan berikut.\n\nKode: {ORDER_CODE}\nNama: {CUSTOMER_NAME}\n\nDetail material:\n{ORDER_ITEMS}\n\nEstimasi biaya material: {MATERIAL_TOTAL}\nOngkir belum termasuk.\n\nMohon konfirmasi ketersediaan, ongkir, dan cara pembayaran. Terima kasih.",
            ]
        );

        return Inertia::render('Admin/Settings/Edit', [
            'setting' => $setting,
        ]);
    }

    /**
     * Memperbarui pengaturan toko.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'store_name'       => 'required|string|max:255',
            'store_whatsapp'   => 'required|string|max:30',
            'store_address'    => 'required|string|max:500',
            'weekday_hours'    => 'required|string|max:100',
            'sunday_hours'     => 'required|string|max:100',
            'holiday_note'     => 'nullable|string|max:255',
            'message_template' => 'required|string|max:2000',
        ]);

        // Normalisasi nomor WA (hapus spasi/tanda hubung/+)
        $validated['store_whatsapp'] = preg_replace('/[^0-9]/', '', $validated['store_whatsapp']);

        $setting = Setting::firstOrCreate(['id' => 1]);
        $setting->update($validated);

        return back()->with('success', 'Pengaturan informasi toko berhasil disimpan.');
    }
}
