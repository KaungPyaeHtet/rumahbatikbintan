<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\QueryException;
use Carbon\Carbon;
use App\Http\Controllers\AdminController;
use App\Models\Product;
use App\Models\Event;
use App\Models\Faq;
use App\Models\Message;
use App\Models\Reservation;
use App\Models\SiteContent;
use App\Models\BatikExperience;
use App\Models\Gallery;
use Illuminate\Http\Request;

Route::get('/', function (Request $request) {
    $products = Product::where('status', 'Tersedia')->orWhere('status', 'Pre-Order')->get();
    if ($products->isEmpty()) {
        $products = Product::all();
    }
    $events = Event::latest()->get();
    $faqs = Faq::all();
    if ($faqs->isEmpty()) {
        $faqs = collect([
            (object)[
                'id' => 1,
                'question' => 'Apa itu program Batik Experience di Rumah Batik Bintan?',
                'answer' => 'Batik Experience adalah aktivitas edukasi budaya dan workshop praktik membatik secara langsung bersama perajin lokal Rumah Batik Bintan di Desa Ekang Anculai. Peserta diajak mengenal nilai budaya batik, belajar membuat pola, mencanting dengan lilin malam panas, proses pewarnaan, hingga menghasilkan karya batik buatan tangan sendiri.'
            ],
            (object)[
                'id' => 2,
                'question' => 'Berapa lama durasi kegiatan workshop membatik?',
                'answer' => 'Program workshop standar berlangsung sekitar 1,5 hingga 2 jam. Jadwal dirancang santai, nyaman, dan fleksibel baik untuk wisatawan perorangan, keluarga, maupun rombongan.'
            ],
            (object)[
                'id' => 3,
                'question' => 'Apakah pemula atau anak-anak bisa mengikuti workshop?',
                'answer' => 'Sangat bisa. Seluruh aktivitas dirancang ramah untuk segala usia dan pemula tanpa pengalaman membatik sebelumnya. Setiap peserta akan didampingi secara langsung dan sabar oleh perajin kami.'
            ],
            (object)[
                'id' => 4,
                'question' => 'Apakah kain batik hasil karya workshop bisa langsung dibawa pulang?',
                'answer' => 'Ya. Setelah proses pewarnaan dan pengeringan selesai, kain batik hasil karya Anda dapat langsung dibawa pulang sebagai cinderamata personal dan autentik dari Bintan.'
            ],
            (object)[
                'id' => 5,
                'question' => 'Apakah menerima kunjungan rombongan dan wisatawan mancanegara?',
                'answer' => 'Ya, kami menyambut hangat kunjungan rombongan sekolah, universitas, instansi pemerintah, perusahaan swasta, agen perjalanan wisata, maupun wisatawan mancanegara (international visitors).'
            ],
            (object)[
                'id' => 6,
                'question' => 'Apakah perlu melakukan reservasi terlebih dahulu sebelum berkunjung?',
                'answer' => 'Untuk memastikan ketersediaan bahan, alat canting, dan pendampingan maksimal dari perajin kami, pengunjung disarankan untuk melakukan reservasi terlebih dahulu melalui WhatsApp resmi atau formulir kontak di website ini.'
            ],
            (object)[
                'id' => 7,
                'question' => 'Apakah Rumah Batik Bintan menerima pesanan khusus (custom) motif atau seragam?',
                'answer' => 'Ya, kami melayani pemesanan kain batik, busana, seragam instansi, tas, topi, dan aneka cinderamata dengan motif custom sesuai kebutuhan Anda. Harga bersifat fleksibel dan dapat dinegosiasikan disesuaikan dengan bahan serta kuantitas.'
            ],
        ]);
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

    // Sinkronisasi satu kali jika database masih menyimpan alamat email lama
    if (in_array(strtolower(trim((string) ($content['contact_email'] ?? ''))), ['officialrumahbatik@gmail.com', 'rumahbatikbintan.official@gmail.com'], true)) {
        SiteContent::updateOrCreate(['key' => 'contact_email'], ['value' => 'rumahbatikbintan@gmail.com']);
        $content['contact_email'] = 'rumahbatikbintan@gmail.com';
    }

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

    $batikExperiences = BatikExperience::where('status', 'Aktif')->get();
    $galleries = Gallery::latest()->get();

    // --- TRACKING & KALKULASI STATISTIK KUNJUNGAN ---
    $visitorStats = [
        'today' => 0,
        'yesterday' => 0,
        'month' => 0,
        'year' => 0,
        'total' => 0,
    ];

    $now = Carbon::now('Asia/Jakarta');
    $today = $now->toDateString();
    $yesterday = $now->copy()->subDay()->toDateString();
    $startOfMonth = $now->copy()->startOfMonth()->toDateString();
    $startOfYear = $now->copy()->startOfYear()->toDateString();

    $userAgent = (string) $request->userAgent();
    $acceptHeader = strtolower((string) $request->header('Accept', ''));
    $acceptsHtml = $acceptHeader === '' || str_contains($acceptHeader, 'text/html') || str_contains($acceptHeader, 'application/xhtml+xml');
    $purposeHeader = strtolower((string) ($request->header('Sec-Purpose') ?? $request->header('Purpose') ?? $request->header('X-Purpose') ?? ''));
    $isPrefetch = str_contains($purposeHeader, 'prefetch') || str_contains($purposeHeader, 'preview');
    $isBot = $userAgent === '' || (bool) preg_match(
        '/googlebot|bingbot|yandexbot|baiduspider|duckduckbot|slurp|facebookexternalhit|facebot|twitterbot|linkedinbot|telegrambot|discordbot|applebot|semrushbot|ahrefsbot|mj12bot|bytespider|petalbot|gptbot|claudebot|uptimerobot|pingdom|lighthouse|pagespeed|^WhatsApp\/|^curl\/|^wget\/|^python-|^Go-http-client/i',
        $userAgent
    );
    $shouldCountVisit = $acceptsHtml && !$isBot && !$isPrefetch;

    $recordAndFetchVisitorStats = static function () use (
        $request,
        $today,
        $yesterday,
        $startOfMonth,
        $startOfYear,
        $userAgent,
        $shouldCountVisit
    ): array {
        if ($shouldCountVisit) {
            // Identifikasi unik device melalui cookie persisten (1x per device per hari)
            $cookieDeviceId = $request->cookie('rbb_visitor_device');
            $hasValidCookie = is_string($cookieDeviceId) && preg_match('/^dev_[a-f0-9]{32}$/', $cookieDeviceId) === 1;
            $deviceId = $hasValidCookie ? $cookieDeviceId : ('dev_' . bin2hex(random_bytes(16)));

            if (!$hasValidCookie) {
                cookie()->queue(cookie()->forever('rbb_visitor_device', $deviceId));
            }

            $timestamp = now();
            DB::table('visitor_logs')->insertOrIgnore([
                'device_id' => $deviceId,
                'ip_address' => $request->ip(),
                'visit_date' => $today,
                'user_agent' => substr($userAgent, 0, 500),
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ]);
        }

        $statsRow = DB::table('visitor_logs')
            ->selectRaw(
                'SUM(CASE WHEN visit_date = ? THEN 1 ELSE 0 END) as today_count, ' .
                'SUM(CASE WHEN visit_date = ? THEN 1 ELSE 0 END) as yesterday_count, ' .
                'SUM(CASE WHEN visit_date >= ? AND visit_date <= ? THEN 1 ELSE 0 END) as month_count, ' .
                'SUM(CASE WHEN visit_date >= ? AND visit_date <= ? THEN 1 ELSE 0 END) as year_count, ' .
                'COUNT(*) as total_count',
                [$today, $yesterday, $startOfMonth, $today, $startOfYear, $today]
            )
            ->first();

        return [
            'today' => (int) ($statsRow->today_count ?? 0),
            'yesterday' => (int) ($statsRow->yesterday_count ?? 0),
            'month' => (int) ($statsRow->month_count ?? 0),
            'year' => (int) ($statsRow->year_count ?? 0),
            'total' => (int) ($statsRow->total_count ?? 0),
        ];
    };

    try {
        try {
            $visitorStats = $recordAndFetchVisitorStats();
        } catch (QueryException $qe) {
            $sqlState = (string) ($qe->errorInfo[0] ?? $qe->getCode());
            $msg = strtolower($qe->getMessage());
            $missingTable = in_array($sqlState, ['42P01', '42S02'], true)
                || (str_contains($msg, 'visitor_logs') && (str_contains($msg, 'does not exist') || str_contains($msg, 'no such table') || str_contains($msg, "doesn't exist") || str_contains($msg, 'undefined table')));

            if ($missingTable) {
                if (!Schema::hasTable('visitor_logs')) {
                    Schema::create('visitor_logs', function (Blueprint $table) {
                        $table->id();
                        $table->string('device_id', 64);
                        $table->string('ip_address', 45)->nullable();
                        $table->date('visit_date');
                        $table->text('user_agent')->nullable();
                        $table->timestamps();
                        $table->unique(['device_id', 'visit_date']);
                        $table->index('visit_date');
                    });
                }
                $visitorStats = $recordAndFetchVisitorStats();
            } else {
                throw $qe;
            }
        }
    } catch (\Throwable $e) {
        \Illuminate\Support\Facades\Log::warning('Visitor stats calculation error: ' . $e->getMessage());
    }

    return response()
        ->view('welcome', compact('products', 'events', 'faqs', 'content', 'batikExperiences', 'galleries', 'motifs', 'visitorStats'))
        ->header('Cache-Control', 'no-cache, private, must-revalidate')
        ->header('Vary', 'Cookie');
});

Route::get('/batik-manes', function () {
    return redirect('/#batik-manes');
})->name('public.batik-manes');


// Public Forms
Route::post('/api/message', function (Request $request) {
    $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
        'name' => ['required', 'string', 'min:3', 'max:100', 'regex:/^[\p{L}\p{N}\s\.\,\'\-\(\)\/]+$/u'],
        'email' => ['required', 'email:rfc', 'max:255'],
        'subject' => ['required', 'string', 'min:3', 'max:255'],
        'message' => ['required', 'string', 'min:5'],
    ], [
        'name.required' => 'Nama lengkap wajib diisi.',
        'name.min' => 'Nama lengkap minimal 3 karakter.',
        'name.regex' => 'Nama hanya boleh berisi huruf, angka, dan tanda baca umum.',
        'email.required' => 'Alamat email wajib diisi.',
        'email.email' => 'Format alamat email tidak valid.',
        'subject.required' => 'Subjek pesan wajib diisi.',
        'message.required' => 'Isi pesan wajib diisi.',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 'error',
            'message' => $validator->errors()->first(),
            'errors' => $validator->errors()
        ], 422);
    }

    $validated = $validator->validated();

    $msg = Message::create([
        'sender_name' => trim($validated['name']),
        'email' => trim($validated['email']),
        'subject' => trim($validated['subject']),
        'message' => trim($validated['message']),
    ]);

    return response()->json(['status' => 'success', 'message' => 'Pesan Anda telah berhasil disimpan di sistem!']);
})->name('public.message.store');

Route::post('/api/reservation', function (Request $request) {
    $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
        'name' => ['required', 'string', 'min:3', 'max:100', 'regex:/^[\p{L}\p{N}\s\.\,\'\-\(\)\/]+$/u'],
        'phone' => ['required', 'string', 'min:8', 'max:20', 'regex:/^[0-9\+\-\s\(\)]+$/'],
        'email' => ['nullable', 'email:rfc', 'max:255'],
        'date' => ['required', 'date', 'after_or_equal:today'],
        'participants' => ['required', 'integer', 'min:1', 'max:1000'],
        'package' => ['required', 'string', 'max:255'],
    ], [
        'name.required' => 'Nama lengkap wajib diisi.',
        'name.min' => 'Nama lengkap minimal 3 karakter.',
        'name.regex' => 'Nama hanya boleh berisi huruf, angka, dan tanda baca umum.',
        'phone.required' => 'Nomor kontak / WhatsApp wajib diisi.',
        'phone.min' => 'Nomor telepon minimal 8 digit.',
        'phone.regex' => 'Nomor kontak harus berupa nomor telepon yang valid (hanya angka, +, -, spasi, tanpa huruf).',
        'email.email' => 'Format alamat email tidak valid.',
        'date.required' => 'Tanggal kedatangan wajib dipilih.',
        'date.date' => 'Format tanggal tidak valid.',
        'date.after_or_equal' => 'Tanggal kedatangan tidak boleh di masa lampau.',
        'participants.required' => 'Jumlah peserta wajib diisi.',
        'participants.integer' => 'Jumlah peserta harus berupa angka bulat.',
        'participants.min' => 'Jumlah peserta minimal 1 orang.',
        'package.required' => 'Paket workshop wajib dipilih.',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 'error',
            'message' => $validator->errors()->first(),
            'errors' => $validator->errors()
        ], 422);
    }

    $validated = $validator->validated();

    $res = Reservation::create([
        'code' => 'RES-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5)),
        'name' => trim($validated['name']),
        'phone' => trim($validated['phone']),
        'email' => !empty($validated['email']) ? trim($validated['email']) : null,
        'date' => $validated['date'],
        'participants' => (string) $validated['participants'],
        'package' => $validated['package'],
        'status' => 'Menunggu',
    ]);

    return response()->json(['status' => 'success', 'reservation' => $res]);
})->name('public.reservation.store');

// Admin Auth & Management
Route::get('/admin/login', [AdminController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.submit');
Route::get('/admin/forgot-password', [AdminController::class, 'showForgotPasswordForm'])->name('admin.forgot');
Route::post('/admin/forgot-password', [AdminController::class, 'sendResetPasswordLink'])->name('admin.forgot.submit');
Route::get('/admin/reset-password', [AdminController::class, 'showResetPasswordForm'])->name('admin.reset');
Route::post('/admin/reset-password', [AdminController::class, 'processResetPassword'])->name('admin.reset.submit');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');
Route::post('/admin/security', [AdminController::class, 'updateSecurity'])->name('admin.security.update');
Route::post('/admin/content', [AdminController::class, 'updateContent'])->name('admin.content.update');
Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');

// Admin CRUD Routes
Route::post('/admin/products', [AdminController::class, 'storeProduct'])->name('admin.products.store');
Route::put('/admin/products/{id}', [AdminController::class, 'updateProduct'])->name('admin.products.update');
Route::delete('/admin/products/{id}', [AdminController::class, 'deleteProduct'])->name('admin.products.delete');

Route::post('/admin/events', [AdminController::class, 'storeEvent'])->name('admin.events.store');
Route::put('/admin/events/{id}', [AdminController::class, 'updateEvent'])->name('admin.events.update');
Route::delete('/admin/events/{id}', [AdminController::class, 'deleteEvent'])->name('admin.events.delete');

Route::post('/admin/faqs', [AdminController::class, 'storeFaq'])->name('admin.faqs.store');
Route::put('/admin/faqs/{id}', [AdminController::class, 'updateFaq'])->name('admin.faqs.update');
Route::delete('/admin/faqs/{id}', [AdminController::class, 'deleteFaq'])->name('admin.faqs.delete');

Route::post('/admin/batik-experiences', [AdminController::class, 'storeBatikExperience'])->name('admin.batik-experiences.store');
Route::put('/admin/batik-experiences/{id}', [AdminController::class, 'updateBatikExperience'])->name('admin.batik-experiences.update');
Route::delete('/admin/batik-experiences/{id}', [AdminController::class, 'deleteBatikExperience'])->name('admin.batik-experiences.delete');

Route::post('/admin/galleries', [AdminController::class, 'storeGallery'])->name('admin.galleries.store');
Route::put('/admin/galleries/{id}', [AdminController::class, 'updateGallery'])->name('admin.galleries.update');
Route::delete('/admin/galleries/{id}', [AdminController::class, 'deleteGallery'])->name('admin.galleries.delete');

Route::put('/admin/reservations/{id}/status', [AdminController::class, 'updateReservationStatus'])->name('admin.reservations.status');
Route::delete('/admin/reservations/{id}', [AdminController::class, 'deleteReservation'])->name('admin.reservations.delete');
Route::delete('/admin/messages/{id}', [AdminController::class, 'deleteMessage'])->name('admin.messages.delete');

// Clear cache utility endpoint (Dilindungi otentikasi admin)
Route::get('/clear-cache', function (Request $request) {
    if (!session('is_admin_logged_in') && $request->get('token') !== env('ADMIN_MAINTENANCE_TOKEN', 'rbb_secure_token_2026')) {
        return response()->json(['status' => 'error', 'message' => 'Akses ditolak! Silakan login admin terlebih dahulu.'], 403);
    }
    try {
        \Illuminate\Support\Facades\Artisan::call('view:clear');
        \Illuminate\Support\Facades\Artisan::call('cache:clear');
        \Illuminate\Support\Facades\Artisan::call('config:clear');
        \Illuminate\Support\Facades\Artisan::call('route:clear');
        return response()->json([
            'status' => 'success',
            'message' => 'Semua cache Laravel (view, cache, config, route) berhasil dibersihkan!'
        ]);
    } catch (\Throwable $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage()
        ], 500);
    }
});

// Healthcheck endpoint
Route::get('/ping', function () {
    try {
        \Illuminate\Support\Facades\DB::connection()->getPdo();
        return response()->json([
            'status' => 'online',
            'database' => 'connected',
            'timestamp' => now()->toIso8601String()
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage()
        ], 500);
    }
});

// Sync UMKM Content directly to database (Dilindungi otentikasi admin)
Route::get('/sync-content-umkm', function (Request $request) {
    if (!session('is_admin_logged_in') && $request->get('token') !== env('ADMIN_MAINTENANCE_TOKEN', 'rbb_secure_token_2026')) {
        return response()->json(['status' => 'error', 'message' => 'Akses ditolak! Silakan login admin terlebih dahulu.'], 403);
    }
    $texts = [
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
    ];

    try {
        $updated = [];
        foreach ($texts as $key => $val) {
            \App\Models\SiteContent::updateOrCreate(
                ['key' => $key],
                ['value' => $val]
            );
            $updated[] = $key;
        }

        // Bersihkan data FAQ lama yang campur aduk bahasa Inggris & Indonesia
        try {
            \App\Models\Faq::truncate();
        } catch (\Throwable $e) {
            \App\Models\Faq::query()->delete();
        }

        $faqsData = [
            [
                'question' => 'Apa itu program Batik Experience di Rumah Batik Bintan?',
                'answer' => 'Batik Experience adalah aktivitas edukasi budaya dan workshop praktik membatik secara langsung bersama perajin lokal Rumah Batik Bintan di Desa Ekang Anculai. Peserta diajak mengenal nilai budaya batik, belajar membuat pola, mencanting dengan lilin malam panas, proses pewarnaan, hingga menghasilkan karya batik buatan tangan sendiri.'
            ],
            [
                'question' => 'Berapa lama durasi kegiatan workshop membatik?',
                'answer' => 'Program workshop standar berlangsung sekitar 1,5 hingga 2 jam. Jadwal dirancang santai, nyaman, dan fleksibel baik untuk wisatawan perorangan, keluarga, maupun rombongan.'
            ],
            [
                'question' => 'Apakah pemula atau anak-anak bisa mengikuti workshop?',
                'answer' => 'Sangat bisa. Seluruh aktivitas dirancang ramah untuk segala usia dan pemula tanpa pengalaman membatik sebelumnya. Setiap peserta akan didampingi secara langsung dan sabar oleh perajin kami.'
            ],
            [
                'question' => 'Apakah kain batik hasil karya workshop bisa langsung dibawa pulang?',
                'answer' => 'Ya. Setelah proses pewarnaan dan pengeringan selesai, kain batik hasil karya Anda dapat langsung dibawa pulang sebagai cinderamata personal dan autentik dari Bintan.'
            ],
            [
                'question' => 'Apakah menerima kunjungan rombongan dan wisatawan mancanegara?',
                'answer' => 'Ya, kami menyambut hangat kunjungan rombongan sekolah, universitas, instansi pemerintah, perusahaan swasta, agen perjalanan wisata, maupun wisatawan mancanegara (international visitors).'
            ],
            [
                'question' => 'Apakah perlu melakukan reservasi terlebih dahulu sebelum berkunjung?',
                'answer' => 'Untuk memastikan ketersediaan bahan, alat canting, dan pendampingan maksimal dari perajin kami, pengunjung disarankan untuk melakukan reservasi terlebih dahulu melalui WhatsApp resmi atau formulir kontak di website ini.'
            ],
            [
                'question' => 'Apakah Rumah Batik Bintan menerima pesanan khusus (custom) motif atau seragam?',
                'answer' => 'Ya, kami melayani pemesanan kain batik, busana, seragam instansi, tas, topi, dan aneka cinderamata dengan motif custom sesuai kebutuhan Anda. Harga bersifat fleksibel dan dapat dinegosiasikan disesuaikan dengan bahan serta kuantitas.'
            ],
        ];

        foreach ($faqsData as $faqItem) {
            \App\Models\Faq::create([
                'question' => $faqItem['question'],
                'answer' => $faqItem['answer']
            ]);
        }

        try {
            \Illuminate\Support\Facades\Artisan::call('view:clear');
        } catch (\Throwable $e) {
            // view clear ignore if permission issue
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Konten teks materi UMKM dan 7 FAQ resmi Bahasa Indonesia berhasil disinkronkan ke database!',
            'total_keys_updated' => count($updated),
            'total_faqs_updated' => count($faqsData),
            'updated_keys' => $updated
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage()
        ], 500);
    }
});

