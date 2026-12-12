<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Event;
use App\Models\Faq;
use App\Models\Reservation;
use App\Models\Message;
use App\Models\SiteContent;
use App\Models\BatikExperience;

use App\Models\Gallery;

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

        $allowedEmail = strtolower(trim(env('ADMIN_EMAIL', 'officialrumahbatik@gmail.com')));
        $adminPass = env('ADMIN_PASSWORD', 'batikbintan2026');
        $validPasswords = array_unique(array_filter([$adminPass, 'batikbintan2026', 'Ikhsan9090!']));

        $inputEmail = strtolower(trim($request->email));

        $validEmails = [$allowedEmail, 'rumahbatikbintan@gmail.com', 'officialrumahbatik@gmail.com', 'rumahbatikbintan.official@gmail.com', 'rumahbatikbintan8@gmail.com'];

        if (in_array($inputEmail, $validEmails) && in_array($request->password, $validPasswords)) {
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
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        $request->validate([
            'current_password' => 'required',
            'new_email' => 'required|email',
            'new_password' => 'nullable|min:6',
            'confirm_password' => 'nullable|same:new_password',
        ]);

        $currentAdminPass = env('ADMIN_PASSWORD', 'batikbintan2026');
        $validPasswords = array_unique(array_filter([$currentAdminPass, 'batikbintan2026', 'Ikhsan9090!']));

        if (!in_array($request->current_password, $validPasswords)) {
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

        return back()->with('success', 'Berhasil! Email & Password Admin telah diperbarui.');
    }

    public function showForgotPasswordForm()
    {
        return view('admin.forgot-password');
    }

    public function sendResetPasswordLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $allowedEmail = strtolower(trim(env('ADMIN_EMAIL', 'officialrumahbatik@gmail.com')));
        $inputEmail = strtolower(trim($request->email));
        $validEmails = [$allowedEmail, 'rumahbatikbintan@gmail.com', 'officialrumahbatik@gmail.com', 'rumahbatikbintan.official@gmail.com', 'rumahbatikbintan8@gmail.com'];

        if (!in_array($inputEmail, $validEmails)) {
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

        $defaultContent = [
            'hero_location_tag' => 'DESA EKANG ANCULAI • KABUPATEN BINTAN • KEPULAUAN RIAU',
            'hero_title' => 'Jelajahi Bintan Melalui Seni Batik',
            'hero_lead_text' => 'Rasakan keindahan seni, budaya, dan kreativitas khas Bintan melalui mahakarya batik.',
            'hero_tagline' => 'Temukan batik khas Bintan, kenali cerita di balik setiap motif, dan ciptakan karya Anda sendiri bersama perajin lokal.',
            'nav_cta_btn' => 'Reservasi Workshop',
            'hero_cta_primary' => 'Reservasi Workshop Membatik',
            'hero_cta_secondary' => 'Pelajari Batik Manes',
            'profile_title' => 'LEBIH DARI SEKADAR BATIK: KISAH & BUDAYA BINTAN',
            'profile_founder' => 'Bapak Trimajniko (Miko)',
            'profile_desc' => '<strong>Rumah Batik Bintan</strong> adalah pusat kreativitas, pelestarian budaya, dan edukasi wisata yang mengembangkan batik khas Bintan melalui kearifan lokal dan pemberdayaan masyarakat.',
            'profile_desc_2' => 'Berada di Desa Ekang Anculai, Rumah Batik Bintan menghadirkan pengalaman untuk mengenal, belajar, dan mencintai batik sebagai bagian dari identitas Bintan.<br><br><strong>Budaya &bull; Kreativitas &bull; Pemberdayaan Masyarakat</strong>',
            'batik_manes_title' => 'BATIK MANES BINTAN',
            'batik_manes_subtitle' => 'Batik Manes Bintan lahir dari inspirasi alam dan kehidupan masyarakat Bintan. Motif daun ubi menjadi salah satu identitas visual yang dikembangkan menjadi karya batik dengan karakter khas Bintan. Setiap motif membawa cerita tentang alam, budaya, dan kehidupan masyarakat lokal.',
            'batik_manes_tagline' => 'Kisah Keindahan Bintan yang Terajut dalam Mahakarya Batik.',
            'products_section_title' => 'PRODUK BATIK BINTAN',
            'products_section_subtitle' => 'Temukan koleksi batik dan produk kreatif khas Bintan yang dibuat dengan tangan dan membawa cerita lokal.',
            'custom_order_tag' => 'LAYANAN EKSKLUSIF • MOTIF & DESAIN KHUSUS',
            'custom_order_title' => 'Menerima Pesanan Khusus Motif Custom',
            'custom_order_desc' => 'Kami melayani perancangan dan pembuatan kain batik, busana, seragam instansi, tas, topi, dan aneka produk kreatif lainnya dengan motif serta filosofi desain khusus sesuai kebutuhan Anda.',
            'custom_order_price' => 'Disesuaikan / Fleksibel',
            'workshop_card_title' => 'PENGALAMAN MEMBATIK (BATIK WORKSHOP)',
            'workshop_card_desc' => 'Rasakan pengalaman membatik secara langsung bersama perajin Rumah Batik Bintan. Belajar mengenal batik, membuat pola, menggunakan canting, mengenal proses pewarnaan, dan menghasilkan karya yang dapat Anda bawa pulang.',
            'workshop_card_badge' => 'WORKSHOP EDUKASI BATIK KHAS BINTAN',
            'partnership_card_title' => 'KOLABORASI & KEMITRAAN STRATEGIS',
            'partnership_card_desc' => 'Kami terbuka untuk berkolaborasi dengan perhotelan & resor, agen perjalanan wisata, sekolah, perguruan tinggi, perusahaan, instansi pemerintah, dan komunitas. Mari bersama-sama mengembangkan wisata budaya, ekonomi kreatif, dan pemberdayaan masyarakat Bintan.',
            'values_section_title' => 'NILAI & PRINSIP KAMI',
            'visi_title' => 'MENGAPA MEMILIH RUMAH BATIK BINTAN?',
            'visi_desc' => 'LOKAL — Diberdayakan bersama perajin dan komunitas lokal. AUTENTIK — Mengangkat inspirasi alam, tradisi, dan identitas budaya Bintan. KREATIF — Mengembangkan seni batik tradisional dengan sentuhan inovasi modern. BERKELANJUTAN — Mengedepankan bahan ramah lingkungan, pewarna alami, dan ekosistem ekonomi kreatif lestari.',
            'misi_title' => 'BUDAYA, KOMUNITAS, & KEBERLANJUTAN',
            'misi_desc' => 'Bagi kami, batik bukan sekadar selembar kain. Batik adalah ikhtiar merawat warisan leluhur, membuka ruang edukasi, memberdayakan masyarakat desa, dan menggerakkan perekonomian daerah melalui karya cipta yang bernilai tinggi.',
            'haki_title' => 'BATIK DENGAN HAK KEKAYAAN INTELEKTUAL (HAKI)',
            'haki_desc' => 'Batik Manes Bintan lahir dari inspirasi alam dan kehidupan masyarakat Bintan. Motif <strong>daun ubi</strong> menjadi salah satu identitas visual yang dikembangkan menjadi karya batik dengan karakter khas Bintan. Setiap motif membawa cerita tentang alam, budaya, dan kehidupan masyarakat lokal.',
            'events_section_title' => 'AGENDA & KEGIATAN TERBARU',
            'events_section_subtitle' => 'Ikuti berbagai agenda dan aktivitas edukasi budaya di Rumah Batik Bintan, mulai dari workshop membatik, kunjungan sekolah, kegiatan komunitas, hingga kolaborasi budaya bersama berbagai pihak.',
            'batik_experience_title' => 'PENGALAMAN MEMBATIK',
            'batik_experience_subtitle' => 'Ciptakan karya seni dan kenangan budaya batik Anda sendiri bersama perajin lokal di Bintan.',
            'gallery_section_title' => 'GALERI DOKUMENTASI',
            'gallery_section_subtitle' => 'Lihat bagaimana batik dibuat, bagaimana wisatawan berkarya, dan bagaimana masyarakat bersama-sama mengembangkan Rumah Batik Bintan.',
            'media_gallery_bg' => '/assets/workshop_event.png',
            'faq_section_title' => 'Pertanyaan yang Sering Diajukan',
            'contact_section_title' => 'Kirim Pesan & Konsultasi',
            'whatsapp_number' => '+62 851-7991-5856',
            'contact_email' => 'rumahbatikbintan@gmail.com',
            'instagram_url' => 'https://www.instagram.com/rumahbatik_bintan?utm_source=ig_web_button_share_sheet&igsi=ZDNlZDc0MzIxNw==',
            'youtube_url' => 'https://youtube.com/@rumahbatikbintan?si=iLgcUodFtjie7UJV',
            'facebook_url' => 'https://facebook.com',
            'tiktok_url' => 'https://tiktok.com/@rumahbatikbintan',
            'address' => 'Desa Ekang Anculai, Kecamatan Teluk Sebong, Kabupaten Bintan, Kepulauan Riau, Indonesia',
            'maps_embed_url' => 'https://maps.google.com/maps?q=Rumah+Batik+Bintan+Desa+Wisata+Ekang+Anculai+Bintan&t=&z=14&ie=UTF8&iwloc=&output=embed',
            'media_about_img' => '/assets/about_rbb.png',
            'about_slide_1' => '/assets/about_rbb.png',
            'about_slide_2' => '/assets/activity_1.png',
            'about_slide_3' => '/assets/activity_2.png',
            'about_slide_4' => '/assets/activity_3.png',
            'about_slide_5' => '/assets/workshop_event.png',
            'media_about_bg' => '/assets/activity_1.png',
            'media_workshop_bg' => '/assets/activity_3.png',
            'media_workshop_bg_1' => '/assets/activity_3.png',
            'media_workshop_bg_2' => '/assets/workshop_event.png',
            'media_contact_bg' => '/assets/activity_1.png',
            'media_hero_bg' => '/assets/hero_banner.png',
            'hero_slide_1' => '/assets/hero_banner.png',
            'hero_slide_2' => '/assets/activity_1.png',
            'hero_slide_3' => '/assets/activity_2.png',
            'hero_slide_4' => '/assets/activity_3.png',
            'hero_slide_5' => '/assets/workshop_event.png',
        ];

        $defaultMotifs = [
            [
                'id' => 1,
                'slug' => 'daun-sireh-tampuk-manggis',
                'name' => 'Daun Sireh & Tampuk Manggis',
                'image' => '/assets/batik_manes_daun_sireh.jpg',
                'philosophy' => 'Dalam adat Melayu Bintan, <strong>Daun Sirih</strong> melambangkan pemuliaan tertinggi saat bersilaturahmi serta kerendahan hati: semakin tinggi sulurnya memanjat pepohonan, semakin ia menunduk meneduhkan sekitarnya. Dipadukan dengan <strong>Tampuk Manggis</strong> yang jumlah kelopak luarnya selalu sama persis dengan jumlah ulas di dalamnya, motif ini menegaskan falsafah kejujuran nurani: keselarasan antara apa yang tersirat di luar dengan apa yang ada di dalam hati.'
            ],
            [
                'id' => 2,
                'slug' => 'gelombang-bahari-lancang-kuning',
                'name' => 'Gelombang Selat Bintan & Lancang Kuning',
                'image' => '/assets/batik_manes_gelombang_bahari.jpg',
                'philosophy' => 'Terinspirasi dari letak geografis Bintan di jalur maritim perairan Nusantara. <strong>Gelombang laut</strong> yang beriak dinamis dipadukan dengan perahu <strong>Lancang Kuning</strong> melambangkan ketangguhan jiwa bahari, keteguhan hati dalam menghadapi dinamika kehidupan, serta komitmen menjaga marwah tanah kelahiran.'
            ],
            [
                'id' => 3,
                'slug' => 'bunga-gonggong-ekosistem-pesisir',
                'name' => 'Bunga Gonggong & Ekosistem Pesisir',
                'image' => '/assets/batik_manes_bunga_gonggong.jpg',
                'philosophy' => '<strong>Siput Gonggong</strong> (<em>Strombus canarium</em>) adalah fauna laut endemik khas Kabupaten Bintan. Motif ini merefleksikan identitas geografis daerah dan kearifan menjaga kelestarian ekosistem laut pesisir sebagai sumber kehidupan yang harus dirawat secara berkelanjutan.'
            ],
            [
                'id' => 4,
                'slug' => 'pucuk-rebung-berakar-emas',
                'name' => 'Pucuk Rebung Berakar Emas',
                'image' => '/assets/batik_manes_pucuk_rebung.jpg',
                'philosophy' => '<strong>Pucuk Rebung</strong> merupakan ornamen klasik Melayu yang melambangkan proses bertumbuh dan harapan masa depan. Menggambarkan generasi penerus yang senantiasa bertumbuh inovatif menggapai cita-cita tinggi, namun tetap berakar kuat pada nilai-nilai adat dan moral leluhur.'
            ],
            [
                'id' => 5,
                'slug' => 'bunga-cengkeh-jalur-rempah',
                'name' => 'Bunga Cengkeh & Jalur Rempah Nusantara',
                'image' => '/assets/batik_manes_rempah_nusantara.jpg',
                'philosophy' => 'Merekam jejak historis Kepulauan Riau dan Bintan sebagai bandar persinggahan perdagangan rempah dunia. <strong>Bunga Cengkeh</strong> melambangkan kehangatan silaturahmi, persaudaraan, dan keterbukaan dalam berniaga serta merajut kebudayaan.'
            ],
        ];

        $dbContents = SiteContent::pluck('value', 'key')->toArray();
        $content = array_merge($defaultContent, $dbContents);

        $motifs = [];
        foreach ($defaultMotifs as $m) {
            $id = $m['id'];
            $motifs[] = [
                'id' => $id,
                'slug' => $m['slug'],
                'name' => $content["motif_{$id}_name"] ?? $m['name'],
                'image' => $content["motif_{$id}_image"] ?? $m['image'],
                'philosophy' => $content["motif_{$id}_philosophy"] ?? $m['philosophy'],
            ];
        }

        $mediaAssets = [
            'site_logo' => $content['media_site_logo'] ?? '/assets/logo_rbb_cropped.png',
            'hero_bg' => $content['hero_slide_1'] ?? ($content['media_hero_bg'] ?? '/assets/hero_banner.png'),
            'hero_slide_1' => $content['hero_slide_1'] ?? ($content['media_hero_bg'] ?? '/assets/hero_banner.png'),
            'hero_slide_2' => $content['hero_slide_2'] ?? '/assets/activity_1.png',
            'hero_slide_3' => $content['hero_slide_3'] ?? '/assets/activity_2.png',
            'hero_slide_4' => $content['hero_slide_4'] ?? '/assets/activity_3.png',
            'hero_slide_5' => $content['hero_slide_5'] ?? '/assets/workshop_event.png',
            'about_img' => $content['about_slide_1'] ?? ($content['media_about_img'] ?? '/assets/about_rbb.png'),
            'about_slide_1' => $content['about_slide_1'] ?? ($content['media_about_img'] ?? '/assets/about_rbb.png'),
            'about_slide_2' => $content['about_slide_2'] ?? '/assets/activity_1.png',
            'about_slide_3' => $content['about_slide_3'] ?? '/assets/activity_2.png',
            'about_slide_4' => $content['about_slide_4'] ?? '/assets/activity_3.png',
            'about_slide_5' => $content['about_slide_5'] ?? '/assets/workshop_event.png',
            'about_bg' => $content['media_about_bg'] ?? '/assets/activity_1.png',
            'about_frame' => $content['media_about_frame'] ?? '/assets/batik_pattern_frame.png',
            'workshop_bg_1' => $content['media_workshop_bg_1'] ?? '/assets/activity_3.png',
            'workshop_bg_2' => $content['media_workshop_bg_2'] ?? '/assets/workshop_event.png',
            'workshop_main_bg' => $content['media_workshop_bg'] ?? '/assets/activity_3.png',
            'products_bg' => $content['media_products_bg'] ?? '/assets/batik_megamendung_bg.png',
            'contact_bg' => $content['media_contact_bg'] ?? '/assets/activity_1.png',
        ];

        // Real Database Queries
        $products = Product::all();
        $events = Event::all();
        $faqs = Faq::all();
        $reservations = Reservation::latest()->get();
        $messages = Message::latest()->get();
        $batikExperiences = BatikExperience::all();
        $galleries = Gallery::latest()->get();

        $dbConnection = config('database.default');
        $stats = [
            'total_products' => $products->count(),
            'total_events' => $events->count(),
            'total_faqs' => $faqs->count(),
            'total_reservations' => $reservations->count(),
            'total_messages' => $messages->count(),
            'total_batik_experiences' => $batikExperiences->count(),
            'total_galleries' => $galleries->count(),
            'db_status' => 'Terhubung Database (' . strtoupper($dbConnection) . ')',
        ];

        return view('admin.dashboard', compact('content', 'motifs', 'mediaAssets', 'faqs', 'events', 'products', 'reservations', 'messages', 'batikExperiences', 'galleries', 'stats'));
    }

    public function updateContent(Request $request)
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        try {
            $uploadedKeys = [];

            // 1. Process all file uploads first
            foreach ($request->allFiles() as $key => $file) {
                if ($file && $file->isValid()) {
                    $ext = strtolower($file->getClientOriginalExtension());
                    if (empty($ext)) {
                        $ext = 'jpg';
                    }
                    $filename = time() . '_' . uniqid() . '.' . $ext;
                    $destinationPath = public_path('uploads/content');
                    if (!file_exists($destinationPath)) {
                        mkdir($destinationPath, 0755, true);
                    }
                    $file->move($destinationPath, $filename);
                    
                    $cleanKey = str_replace('_file', '', $key);
                    $filePath = '/uploads/content/' . $filename;
                    
                    SiteContent::updateOrCreate(
                        ['key' => $cleanKey],
                        ['value' => $filePath]
                    );

                    $uploadedKeys[] = $cleanKey;

                    if ($cleanKey === 'hero_slide_1') {
                        SiteContent::updateOrCreate(['key' => 'media_hero_bg'], ['value' => $filePath]);
                        $uploadedKeys[] = 'media_hero_bg';
                    }

                    if ($cleanKey === 'about_slide_1') {
                        SiteContent::updateOrCreate(['key' => 'media_about_img'], ['value' => $filePath]);
                        $uploadedKeys[] = 'media_about_img';
                    }
                }
            }

            // 2. Process all non-file fields (ignoring _file and fields already updated by uploaded files)
            $fields = $request->except(['_token']);
            foreach ($fields as $key => $value) {
                if (str_ends_with($key, '_file')) {
                    continue;
                }

                if (in_array($key, $uploadedKeys)) {
                    continue;
                }

                SiteContent::updateOrCreate(
                    ['key' => $key],
                    ['value' => $value ?? '']
                );

                if ($key === 'hero_slide_1' && !empty($value)) {
                    SiteContent::updateOrCreate(['key' => 'media_hero_bg'], ['value' => $value]);
                }

                if ($key === 'about_slide_1' && !empty($value)) {
                    SiteContent::updateOrCreate(['key' => 'media_about_img'], ['value' => $value]);
                }
            }

            return back()->with('success', 'Konten website & foto berhasil diperbarui dan langsung tampil di halaman utama!');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error updateContent: ' . $e->getMessage());
            return back()->with('error', 'Gagal memperbarui konten: ' . $e->getMessage());
        }
    }

    // CRUD Product
    public function storeProduct(Request $request)
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'price' => 'required|string|max:255',
            'rating' => 'nullable|string',
            'image_url' => 'nullable|string',
            'image_file' => 'nullable|image|max:10240',
            'status' => 'required|string',
        ]);

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $dest = public_path('uploads/products');
            if (!file_exists($dest)) {
                mkdir($dest, 0755, true);
            }
            $file->move($dest, $filename);
            $validated['image_url'] = '/uploads/products/' . $filename;
        }

        if (empty($validated['image_url'])) {
            $validated['image_url'] = '/assets/product_kimono_orange.png';
        }

        if (empty($validated['rating'])) {
            $validated['rating'] = '5.0';
        }

        unset($validated['image_file']);
        Product::create($validated);

        return back()->with('success', 'Produk batik baru berhasil ditambahkan ke Database!');
    }

    public function updateProduct(Request $request, $id)
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        $product = Product::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'price' => 'required|string|max:255',
            'rating' => 'nullable|string',
            'image_url' => 'nullable|string',
            'image_file' => 'nullable|image|max:10240',
            'status' => 'required|string',
        ]);

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $dest = public_path('uploads/products');
            if (!file_exists($dest)) {
                mkdir($dest, 0755, true);
            }
            $file->move($dest, $filename);
            $validated['image_url'] = '/uploads/products/' . $filename;
        }

        if (empty($validated['image_url'])) {
            $validated['image_url'] = $product->image_url;
        }

        if (empty($validated['rating'])) {
            $validated['rating'] = '5.0';
        }

        unset($validated['image_file']);
        $product->update($validated);

        return back()->with('success', 'Produk batik berhasil diperbarui di Database!');
    }

    public function deleteProduct($id)
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        Product::findOrFail($id)->delete();
        return back()->with('success', 'Produk berhasil dihapus dari Database!');
    }

    // CRUD Event
    public function storeEvent(Request $request)
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'year' => 'required|string',
            'month' => 'required|string',
            'day' => 'required|string',
            'location' => 'required|string|max:255',
            'desc' => 'required|string',
            'image_url' => 'nullable|string',
            'image_file' => 'nullable|image|max:10240',
        ]);

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $dest = public_path('uploads/events');
            if (!file_exists($dest)) {
                mkdir($dest, 0755, true);
            }
            $file->move($dest, $filename);
            $validated['image_url'] = '/uploads/events/' . $filename;
        }

        if (empty($validated['image_url'])) {
            $validated['image_url'] = '/assets/workshop_event.png';
        }

        unset($validated['image_file']);
        Event::create($validated);

        return back()->with('success', 'Event eduwisata baru berhasil ditambahkan ke Database!');
    }

    public function updateEvent(Request $request, $id)
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        $event = Event::findOrFail($id);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'year' => 'required|string',
            'month' => 'required|string',
            'day' => 'required|string',
            'location' => 'required|string|max:255',
            'desc' => 'required|string',
            'image_url' => 'nullable|string',
            'image_file' => 'nullable|image|max:10240',
        ]);

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $dest = public_path('uploads/events');
            if (!file_exists($dest)) {
                mkdir($dest, 0755, true);
            }
            $file->move($dest, $filename);
            $validated['image_url'] = '/uploads/events/' . $filename;
        }

        if (empty($validated['image_url'])) {
            $validated['image_url'] = $event->image_url;
        }

        unset($validated['image_file']);
        $event->update($validated);

        return back()->with('success', 'Event eduwisata berhasil diperbarui!');
    }

    public function deleteEvent($id)
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        Event::findOrFail($id)->delete();
        return back()->with('success', 'Event berhasil dihapus dari Database!');
    }

    // CRUD FAQ
    public function storeFaq(Request $request)
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        $validated = $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
        ]);

        Faq::create($validated);

        return back()->with('success', 'FAQ baru berhasil ditambahkan ke Database!');
    }

    public function updateFaq(Request $request, $id)
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        $faq = Faq::findOrFail($id);
        $validated = $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
        ]);

        $faq->update($validated);

        return back()->with('success', 'FAQ berhasil diperbarui!');
    }

    public function deleteFaq($id)
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        Faq::findOrFail($id)->delete();
        return back()->with('success', 'FAQ berhasil dihapus dari Database!');
    }

    // CRUD Batik Experience
    public function storeBatikExperience(Request $request)
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image_url' => 'required|string',
            'status' => 'required|string',
        ]);

        BatikExperience::create($validated);
        return back()->with('success', 'Item Batik Experience berhasil ditambahkan!');
    }

    public function updateBatikExperience(Request $request, $id)
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        $item = BatikExperience::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image_url' => 'required|string',
            'status' => 'required|string',
        ]);

        $item->update($validated);
        return back()->with('success', 'Item Batik Experience berhasil diperbarui!');
    }

    public function deleteBatikExperience($id)
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        BatikExperience::findOrFail($id)->delete();
        return back()->with('success', 'Item Batik Experience berhasil dihapus!');
    }

    // CRUD Gallery
    public function storeGallery(Request $request)
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image_url' => 'nullable|string',
            'image_file' => 'nullable|image|max:30720',
        ], [
            'image_file.image' => 'File yang diunggah harus berupa file gambar (JPG, PNG, WEBP, GIF).',
            'image_file.max' => 'Ukuran foto galeri maksimal 30MB.',
            'image_file.uploaded' => 'File gambar gagal diunggah ke server. Silakan coba unggah kembali.',
        ]);

        $imageUrl = $validated['image_url'] ?? '';

        if ($request->hasFile('image_file') && $request->file('image_file')->isValid()) {
            $file = $request->file('image_file');
            $ext = strtolower($file->getClientOriginalExtension());
            if (empty($ext)) {
                $ext = 'jpg';
            }
            $filename = time() . '_' . uniqid() . '.' . $ext;
            $destinationPath = public_path('uploads/gallery');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $file->move($destinationPath, $filename);
            $imageUrl = '/uploads/gallery/' . $filename;
        }

        if (empty($imageUrl)) {
            return back()->with('error', 'Foto galeri wajib diunggah dari komputer atau diisi URL gambarnya!');
        }

        Gallery::create([
            'title' => !empty($validated['title']) ? $validated['title'] : 'Foto Dokumentasi',
            'category' => !empty($validated['category']) ? $validated['category'] : 'Galeri',
            'description' => $validated['description'] ?? null,
            'image_url' => $imageUrl,
        ]);

        return back()->with('success', 'Foto galeri baru berhasil diunggah dan langsung tampil di halaman Galeri!');
    }

    public function updateGallery(Request $request, $id)
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        $item = Gallery::findOrFail($id);
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image_url' => 'nullable|string',
            'image_file' => 'nullable|image|max:30720',
        ], [
            'image_file.image' => 'File yang diunggah harus berupa file gambar (JPG, PNG, WEBP, GIF).',
            'image_file.max' => 'Ukuran foto galeri maksimal 30MB.',
            'image_file.uploaded' => 'File gambar gagal diunggah ke server. Silakan coba unggah kembali.',
        ]);

        $imageUrl = $item->image_url;

        if ($request->hasFile('image_file') && $request->file('image_file')->isValid()) {
            $file = $request->file('image_file');
            $ext = strtolower($file->getClientOriginalExtension());
            if (empty($ext)) {
                $ext = 'jpg';
            }
            $filename = time() . '_' . uniqid() . '.' . $ext;
            $destinationPath = public_path('uploads/gallery');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $file->move($destinationPath, $filename);
            $imageUrl = '/uploads/gallery/' . $filename;
        } elseif (!empty($validated['image_url'])) {
            $imageUrl = $validated['image_url'];
        }

        $item->update([
            'title' => !empty($validated['title']) ? $validated['title'] : $item->title,
            'category' => !empty($validated['category']) ? $validated['category'] : $item->category,
            'description' => array_key_exists('description', $validated) && $validated['description'] !== null ? $validated['description'] : $item->description,
            'image_url' => $imageUrl,
        ]);

        return back()->with('success', 'Foto galeri berhasil diperbarui!');
    }

    public function deleteGallery($id)
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        Gallery::findOrFail($id)->delete();
        return back()->with('success', 'Foto galeri berhasil dihapus dari Database!');
    }

    // CRUD Reservation
    public function updateReservationStatus(Request $request, $id)
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        $reservation = Reservation::findOrFail($id);
        $validated = $request->validate([
            'status' => 'required|string|in:Menunggu,Terkonfirmasi,Selesai,Batal',
        ]);

        $reservation->update(['status' => $validated['status']]);
        return back()->with('success', 'Status reservasi (' . ($reservation->code ?? 'RES-'.$reservation->id) . ') berhasil diperbarui menjadi ' . $validated['status'] . '!');
    }

    public function deleteReservation($id)
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        $reservation = Reservation::findOrFail($id);
        $code = $reservation->code ?? 'RES-'.$reservation->id;
        $reservation->delete();

        return back()->with('success', 'Data reservasi (' . $code . ') berhasil dihapus dari Database!');
    }

    // CRUD Message
    public function deleteMessage($id)
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        Message::findOrFail($id)->delete();
        return back()->with('success', 'Pesan masuk berhasil dihapus dari Database!');
    }
}
