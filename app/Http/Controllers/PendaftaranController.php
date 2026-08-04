<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftar;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Services\WhatsappService;

class PendaftaranController extends Controller
{
    public function __construct()
    {
        // Konfigurasi Midtrans global
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
    }

    // 🔹 Halaman form pendaftaran
    public function form()
    {
        return view('pendaftaran.form');
    }

    // 🔹 Halaman setelah sukses
    public function finish(Request $request)
    {
        return redirect()->route('login')->with('success', 'Pembayaran berhasil! Silakan login.');
    }

    // 🔹 Proses pembayaran
    public function bayar(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:pendaftar,email',
            'telepon' => 'required|string|max:20',
        ]);

        // Normalisasi nomor HP
        $telepon = $this->convertPhone($request->telepon);

        // Buat order ID unik
        $orderId = 'PSB-' . time();

        // Simpan ke database
        $pendaftar = Pendaftar::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'no_hp' => $telepon,
            'order_id' => $orderId,
            'status_bayar' => 'pending',
        ]);

        // Data transaksi ke Midtrans
        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => 200000,
            ],
            'customer_details' => [
                'first_name' => $pendaftar->nama,
                'email' => $pendaftar->email,
                'phone' => $pendaftar->no_hp,
            ],
        ];

        $snapToken = Snap::getSnapToken($params);

        // Simpan snap token
        $pendaftar->update(['snap_token' => $snapToken]);

        return view('pendaftaran.bayar', compact('pendaftar', 'snapToken'));
    }

    // 🔹 Midtrans Notification Handler
    public function notification(Request $request)
    {
        try {
            $notif = new Notification();

            $transaction = $notif->transaction_status;
            $orderId = $notif->order_id;
            $fraud = $notif->fraud_status ?? null;

            Log::info("📩 Notif diterima: order_id={$orderId}, status={$transaction}");

            $pendaftar = Pendaftar::where('order_id', $orderId)->first();

            if (!$pendaftar) {
                Log::error("❌ Pendaftar dengan order_id $orderId tidak ditemukan");
                return response()->json(['message' => 'Pendaftar tidak ditemukan'], 404);
            }

            // Update status berdasarkan transaksi
            switch ($transaction) {
                case 'capture':
                    $pendaftar->status_bayar = ($fraud == 'challenge') ? 'challenge' : 'settlement';
                    break;
                case 'settlement':
                    $pendaftar->status_bayar = 'settlement';
                    break;
                case 'pending':
                    $pendaftar->status_bayar = 'pending';
                    break;
                case 'deny':
                    $pendaftar->status_bayar = 'deny';
                    break;
                case 'expire':
                    $pendaftar->status_bayar = 'expire';
                    break;
                case 'cancel':
                    $pendaftar->status_bayar = 'cancel';
                    break;
                default:
                    $pendaftar->status_bayar = $transaction;
                    break;
            }

            $pendaftar->save();

            // ✅ Jika sudah lunas → buat akun
            if ($pendaftar->status_bayar === 'settlement') {
                $this->buatAkunUser($pendaftar);
            }

            return response()->json(['message' => 'Notifikasi berhasil diproses']);
        } catch (\Exception $e) {
            Log::error("❌ Error proses notifikasi: " . $e->getMessage());
            return response()->json(['message' => 'Internal Server Error'], 500);
        }
    }

    // 🔹 Membuat akun user otomatis
    private function buatAkunUser(Pendaftar $pendaftar)
    {
        if (User::where('email', $pendaftar->email)->exists()) {
            return;
        }

        $passwordPlain = Str::random(8);

        User::create([
            'name' => $pendaftar->nama,
            'email' => $pendaftar->email,
            'phone' => $pendaftar->no_hp, // ✅ mapping no_hp → phone
            'password' => Hash::make($passwordPlain),
            'role' => 'user',
        ]);

        Log::info("✅ User baru dibuat: {$pendaftar->email}");

        // 🔹 Kirim password via Email
        try {
            Mail::raw(
                "Akun berhasil dibuat.\n\nEmail: {$pendaftar->email}\nPassword: {$passwordPlain}",
                function ($message) use ($pendaftar) {
                    $message->to($pendaftar->email)
                        ->subject('Akun Baru - PSB Al-Fattah');
                }
            );
        } catch (\Exception $e) {
            Log::error("❌ Gagal kirim email: " . $e->getMessage());
        }

        // 🔹 Kirim password via WhatsApp (Fonnte)
        try {
            $pesan = "📢 *Pendaftaran Santri Baru Al-Fattah* 📢\n\n" .
                "Assalamu'alaikum Wr. Wb, {$pendaftar->nama} 👋\n\n" .
                "Alhamdulillah, pendaftaran Anda telah *BERHASIL* ✅\n\n" .
                "📌 Berikut adalah akun untuk login ke sistem:\n" .
                "• ✉️ Email : *{$pendaftar->email}*\n" .
                "• 🔑 Password : *{$passwordPlain}*\n\n" .
                "Silakan login ke sistem untuk melengkapi biodata Anda.\n\n" .
                "🔗 Link Login: " . url('/login') . "\n\n" .
                "_Pesan ini dikirim otomatis oleh sistem PSB Al-Fattah_\n\n" .
                "Wassalamu'alaikum Wr. Wb.";
            app(WhatsappService::class)->send($pendaftar->no_hp, $pesan);
            Log::info("✅ WA terkirim ke {$pendaftar->no_hp}");
        } catch (\Exception $e) {
            Log::error("❌ Gagal kirim WA: " . $e->getMessage());
        }
    }

    // 🔹 Normalisasi nomor telepon
    private function convertPhone($phone)
    {
        $phone = preg_replace('/[\s\-\+]/', '', $phone);

        if (substr($phone, 0, 1) === '0') {
            $phone = '62' . substr($phone, 1);
        }

        return $phone;
    }
}
