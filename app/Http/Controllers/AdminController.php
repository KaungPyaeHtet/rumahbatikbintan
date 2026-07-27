<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function showLoginForm()
    {
        if (session('is_admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $allowedEmail = strtolower(trim(env('ADMIN_EMAIL', 'rumahbatikbintan8@gmail.com')));
        $adminPass = env('ADMIN_PASSWORD', 'batikbintan2026');

        $inputEmail = strtolower(trim($request->email));

        if ($inputEmail === $allowedEmail && $request->password === $adminPass) {
            session([
                'is_admin_logged_in' => true,
                'admin_email' => $allowedEmail,
                'admin_name' => 'Pak Miko',
                'admin_role' => 'Pemilik & Pengelola Sanggar'
            ]);
            return redirect()->route('admin.dashboard')->with('success', 'Selamat datang kembali, Pak Miko!');
        }

        return back()->withInput()->with('error', 'Akses Ditolak! Email atau Password Admin tidak terdaftar.');
    }

    public function logout()
    {
        session()->forget(['is_admin_logged_in', 'admin_name', 'admin_role']);
        session()->invalidate();
        session()->regenerateToken();
        return redirect()->route('admin.login')->with('success', 'Berhasil keluar dari Admin Dashboard.');
    }

    public function updateSecurity(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_email' => 'required|email',
            'new_password' => 'nullable|min:6',
            'confirm_password' => 'nullable|same:new_password',
        ]);

        $currentAdminPass = env('ADMIN_PASSWORD', 'batikbintan2026');

        if ($request->current_password !== $currentAdminPass) {
            return back()->with('error', 'Password Lama Anda Salah!');
        }

        $envPath = base_path('.env');
        if (file_exists($envPath)) {
            $envContent = file_get_contents($envPath);

            if (!str_contains($envContent, 'ADMIN_EMAIL=')) {
                $envContent .= "\nADMIN_EMAIL=" . $request->new_email;
            } else {
                $envContent = preg_replace('/^ADMIN_EMAIL=.*/m', 'ADMIN_EMAIL=' . $request->new_email, $envContent);
            }

            if (!empty($request->new_password)) {
                if (!str_contains($envContent, 'ADMIN_PASSWORD=')) {
                    $envContent .= "\nADMIN_PASSWORD=" . $request->new_password;
                } else {
                    $envContent = preg_replace('/^ADMIN_PASSWORD=.*/m', 'ADMIN_PASSWORD=' . $request->new_password, $envContent);
                }
            }

            file_put_contents($envPath, $envContent);
        }

        session(['admin_email' => $request->new_email]);

        return back()->with('success', 'Berhasil! Email & Password Admin telah diperbarui secara permanen.');
    }

    public function showForgotPasswordForm()
    {
        return view('admin.forgot-password');
    }

    public function sendResetPasswordLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $allowedEmail = strtolower(trim(env('ADMIN_EMAIL', 'rumahbatikbintan8@gmail.com')));
        $inputEmail = strtolower(trim($request->email));

        if ($inputEmail !== $allowedEmail) {
            return back()->withInput()->with('error', 'Alamat email ini tidak terdaftar sebagai Admin Sanggar!');
        }

        session(['can_reset_password' => true, 'reset_email' => $allowedEmail]);

        return redirect()->route('admin.reset')->with('success', 'Email terverifikasi! Silakan buat password baru Anda.');
    }

    public function showResetPasswordForm()
    {
        if (!session('can_reset_password')) {
            return redirect()->route('admin.forgot')->with('error', 'Silakan verifikasi email Anda terlebih dahulu.');
        }
        return view('admin.reset-password');
    }

    public function processResetPassword(Request $request)
    {
        if (!session('can_reset_password')) {
            return redirect()->route('admin.forgot')->with('error', 'Sesi reset password habis. Silakan ulangi.');
        }

        $request->validate([
            'new_password' => 'required|min:6',
            'confirm_password' => 'required|same:new_password',
        ]);

        $envPath = base_path('.env');
        if (file_exists($envPath)) {
            $envContent = file_get_contents($envPath);

            if (!str_contains($envContent, 'ADMIN_PASSWORD=')) {
                $envContent .= "\nADMIN_PASSWORD=" . $request->new_password;
            } else {
                $envContent = preg_replace('/^ADMIN_PASSWORD=.*/m', 'ADMIN_PASSWORD=' . $request->new_password, $envContent);
            }

            file_put_contents($envPath, $envContent);
        }

        session()->forget(['can_reset_password', 'reset_email']);

        return redirect()->route('admin.login')->with('success', 'Password Admin Berhasil Direset! Silakan login dengan password baru Anda.');
    }

    public function dashboard()
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Silakan login terlebih dahulu untuk mengakses Admin Dashboard.');
        }
        // 1. Teks Copy Website (Hero, Profil, Kontak, CTA, Map)
        $content = [
            'hero_title' => 'Melestarikan Warisan Seni Batik Tulis Kontemporer Indonesia',
            'hero_tagline' => 'Ingat ya, Batik itu dicanting bukan diprint!',
            'hero_cta_primary' => 'Daftar Workshop',
            'hero_cta_secondary' => 'Lihat Produk',
            'profile_title' => 'Profil Sanggar Rumah Batik Bintan',
            'profile_founder' => 'Bapak Trimajniko (Miko)',
            'profile_desc' => 'Rumah Batik Bintan dirintis sejak tahun 2019 dan aktif berproduksi secara penuh pada tahun 2025 di Desa Wisata Ekang Anculai, Kabupaten Bintan, Kepulauan Riau.',
            'whatsapp_number' => '+62 831-6535-9785',
            'contact_email' => 'rumahbatikbintan.official@gmail.com',
            'instagram_url' => 'https://instagram.com/rumahbatikbintan',
            'address' => 'Desa Wisata Ekang Anculai, Kec. Teluk Sebong, Kabupaten Bintan, Kepulauan Riau 29152',
            'maps_embed_url' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.312984183881!2d104.3820!3d1.1420',
        ];

        // 2. Gambar & Media Banner/Profil/Latar Seksi
        $mediaAssets = [
            'site_logo' => '/assets/logo_rbb_cropped.png',
            'hero_bg' => '/assets/hero_photo.png',
            'about_frame' => '/assets/batik_pattern_frame.png',
            'about_mosaic_1' => '/assets/brand_profile.png',
            'about_mosaic_2' => '/assets/activity_1.png',
            'about_mosaic_3' => '/assets/activity_2.png',
            'about_mosaic_4' => '/assets/activity_3.png',
            'workshop_bg_1' => '/assets/activity_3.png',
            'workshop_bg_2' => '/assets/workshop_event.png',
            'workshop_main_bg' => '/assets/activity_3.png',
            'products_bg' => '/assets/batik_megamendung_bg.png',
            'contact_bg' => '/assets/activity_1.png',
        ];

        // 3. FAQ Manager (Pertanyaan Umum & Jawaban)
        $faqs = [
            [
                'id' => 1,
                'question' => 'Berapa lama durasi program Batik Experience?',
                'answer' => 'Program Batik Experience berlangsung kurang lebih selama 2 Jam (±2 Jam). Peserta akan diajarkan teori singkat, membuat pola, mencanting dengan lilin malam hangat, pewarnaan, hingga pelorodan.',
            ],
            [
                'id' => 2,
                'question' => 'Apakah pemula & anak-anak bisa mengikuti kelas membatik ini?',
                'answer' => 'Sangat bisa! Program eduwisata membatik kami dirancang inklusif dan ramah untuk semua usia, mulai dari anak sekolah, wisatawan keluarga, hingga rombongan perusahaan.',
            ],
            [
                'id' => 3,
                'question' => 'Bagaimana cara memesan produk batik tulis kontemporer?',
                'answer' => 'Anda dapat mengeklik tombol "Pesan via WhatsApp" pada katalog produk. Tim kami akan langsung mengonfirmasi ketersediaan stok, ukuran, dan opsi pengiriman.',
            ],
            [
                'id' => 4,
                'question' => 'Apakah hasil karya membatik boleh dibawa pulang?',
                'answer' => 'Ya, 100% karya batik tulis buatan tangan Anda selama kelas Batik Experience dapat langsung dibawa pulang sebagai kenang-kenangan edukatif khas Bintan.',
            ],
        ];

        // 4. Event & Kegiatan Eduwisata
        $events = [
            [
                'id' => 1,
                'title' => 'Workshop Eduwisata Batik di Kostu',
                'year' => 'Tahun 2024',
                'location' => 'Kostu Bintan',
                'desc' => 'Pelatihan canting batik tulis kontemporer untuk komunitas lokal & wisatawan.',
                'image' => '/assets/activity_1.png',
            ],
            [
                'id' => 2,
                'title' => 'Kolaborasi Workshop Hotel Darmawangsa',
                'year' => 'Tahun 2024',
                'location' => 'Jakarta / Bintan',
                'desc' => 'Eduwisata membatik eksklusif bersama tamu hotel & instansi mitra.',
                'image' => '/assets/activity_2.png',
            ],
            [
                'id' => 3,
                'title' => 'Kelas Membatik Inklusif Bintan',
                'year' => 'Tahun 2024',
                'location' => 'Desa Wisata Ekang Anculai',
                'desc' => 'Program pemberdayaan dan edukasi seni batik ramah lingkungan.',
                'image' => '/assets/activity_3.png',
            ],
            [
                'id' => 4,
                'title' => 'Pameran & Workshop Kebudayaan',
                'year' => 'Tahun 2023',
                'location' => 'Kabupaten Bintan',
                'desc' => 'Promosi karya Batik Manes Bintan dalam ajang kebudayaan daerah.',
                'image' => '/assets/workshop_event.png',
            ],
        ];

        // 5. Katalog Produk Batik
        $products = [
            [
                'id' => 1,
                'name' => 'Kimono Batik Tulis Orange',
                'category' => 'Pakaian Kimono',
                'price' => 'Rp 350.000',
                'rating' => '5.0',
                'image' => '/assets/product_kimono_orange.png',
                'status' => 'Tersedia',
            ],
            [
                'id' => 2,
                'name' => 'Pouch Batik Tulis Kontemporer',
                'category' => 'Aksesoris',
                'price' => 'Rp 75.000',
                'rating' => '4.8',
                'image' => '/assets/product_pouch.png',
                'status' => 'Tersedia',
            ],
            [
                'id' => 3,
                'name' => 'Kemeja Batik Biru Dongker',
                'category' => 'Kemeja Pria',
                'price' => 'Rp 350.000',
                'rating' => '4.9',
                'image' => '/assets/product_kemeja_blue.png',
                'status' => 'Tersedia',
            ],
            [
                'id' => 4,
                'name' => 'Kemeja Batik Hitam Premium',
                'category' => 'Kemeja Pria',
                'price' => 'Rp 450.000',
                'rating' => '5.0',
                'image' => '/assets/product_kemeja_black.png',
                'status' => 'Tersedia',
            ],
            [
                'id' => 5,
                'name' => 'Kemeja Batik Tulis Pink',
                'category' => 'Kemeja Pria',
                'price' => 'Rp 350.000',
                'rating' => '4.8',
                'image' => '/assets/product_kemeja_pink.png',
                'status' => 'Tersedia',
            ],
            [
                'id' => 6,
                'name' => 'Kimono Batik Hitam Premium',
                'category' => 'Pakaian Kimono',
                'price' => 'Rp 550.000',
                'rating' => '4.9',
                'image' => '/assets/product_kimono_black.png',
                'status' => 'Tersedia',
            ],
        ];

        // 6. Reservasi Workshop
        $reservations = [
            [
                'id' => 'RES-2026-001',
                'name' => 'Siti Rahmawati',
                'email' => 'siti.rahma@gmail.com',
                'phone' => '+62 812-3456-7890',
                'package' => 'Batik Experience (Kelas Membatik 2 Jam)',
                'date' => '2026-07-28',
                'participants' => '4 Orang',
                'status' => 'Terkonfirmasi',
            ],
            [
                'id' => 'RES-2026-002',
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@yahoo.com',
                'phone' => '+62 856-9876-5432',
                'package' => 'Batik Experience (Kelas Membatik 2 Jam)',
                'date' => '2026-07-30',
                'participants' => '2 Orang',
                'status' => 'Menunggu',
            ],
        ];

        // 7. Pesan Masuk (Inbox)
        $messages = [
            [
                'id' => 1,
                'name' => 'Dewi Lestari',
                'email' => 'dewi.lestari@gmail.com',
                'subject' => 'Kerjasama Workshop Eduwisata Hotel',
                'message' => 'Halo Pengelola Rumah Batik Bintan, kami tertarik mengadakan paket kelas membatik untuk tamu hotel kami bulan depan.',
                'date' => '2026-07-25 14:30',
            ],
            [
                'id' => 2,
                'name' => 'Hendra Kusuma',
                'email' => 'hendra.k@company.id',
                'subject' => 'Pemesanan Seragam Batik Tulis Kantor',
                'message' => 'Mohon info katalog kemeja batik tulis hitam premium untuk seragam kantor sejumlah 25 pcs.',
                'date' => '2026-07-26 09:15',
            ],
        ];

        $stats = [
            'total_products' => count($products),
            'total_events' => count($events),
            'total_faqs' => count($faqs),
            'total_reservations' => count($reservations),
            'total_messages' => count($messages),
            'db_status' => 'Sistem Normal & Terhubung',
        ];

        return view('admin.dashboard', compact('content', 'mediaAssets', 'faqs', 'events', 'products', 'reservations', 'messages', 'stats'));
    }
}
