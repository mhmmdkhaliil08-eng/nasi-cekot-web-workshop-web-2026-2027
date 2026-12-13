<?php

namespace App\Services;

use App\Models\Pesanan;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NotifikasiPesanan
{
    // Kirim ringkasan pesanan baru ke Telegram. Diam saja kalau Telegram belum diatur,
    // dan tidak pernah membuat pesanan gagal kalau pengiriman bermasalah.
    public static function kirim(Pesanan $pesanan): void
    {
        $token = config('notifikasi.telegram_token');
        $chat  = config('notifikasi.telegram_chat_id');

        if (! $token || ! $chat) {
            return;
        }

        try {
            $pesanan->loadMissing('details.menu');

            $baris   = [];
            $baris[] = 'Pesanan baru ' . $pesanan->kode_pesanan;
            $baris[] = '';

            foreach ($pesanan->details as $d) {
                $baris[] = '- ' . ($d->menu?->nama_menu ?? 'Menu') . ' x' . $d->qty;
            }

            $baris[] = '';
            $baris[] = 'Total: Rp ' . number_format($pesanan->total_harga, 0, ',', '.');
            $baris[] = 'Nama: ' . $pesanan->nama_pelanggan;
            $baris[] = 'HP: ' . $pesanan->no_hp;
            $baris[] = 'Alamat: ' . $pesanan->alamat;

            if ($pesanan->catatan) {
                $baris[] = 'Catatan: ' . $pesanan->catatan;
            }

            $baris[] = '';
            $baris[] = route('pesanans.show', $pesanan);

            Http::timeout(5)->post("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id'                  => $chat,
                'text'                     => implode("\n", $baris),
                'disable_web_page_preview' => true,
            ]);
        } catch (\Throwable $e) {
            Log::warning('Notifikasi Telegram gagal: ' . $e->getMessage());
        }
    }
}
