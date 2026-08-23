<?php

use Illuminate\Support\Facades\Route;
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

Route::get('/', function () {
    $products = Product::where('status', 'Tersedia')->orWhere('status', 'Pre-Order')->get();
    if ($products->isEmpty()) {
        $products = Product::all();
    }
    $events = Event::latest()->get();
    $faqs = Faq::all();

    $defaultContent = [
        'hero_location_tag' => 'DESA WISATA EKANG ANCULAI • KABUPATEN BINTAN',
        'hero_title' => 'Melestarikan Warisan Seni Batik Tulis Kontemporer Indonesia',
        'hero_lead_text' => 'Melestarikan seni batik tulis khas Bintan melalui eduwisata budaya inklusif.',
        'hero_tagline' => 'Ingat ya, Batik itu dicanting bukan diprint!',
        'nav_cta_btn' => 'Daftar Workshop',
        'hero_cta_primary' => 'Daftar Workshop',
        'hero_cta_secondary' => 'Lihat Produk',
        'profile_title' => 'mengapa kami?',
        'profile_founder' => 'Bapak Trimajniko (Miko)',
        'profile_desc' => '<strong>Rumah Batik Bintan</strong> dirintis sejak tahun <strong>2019</strong> dan mulai aktif berproduksi penuh pada tahun <strong>2025</strong> oleh <strong>Bapak Trimajniko (Miko)</strong> di Desa Wisata Ekang Anculai, Kabupaten Bintan. Kami menawarkan berbagai macam kelas membatik untuk semua kalangan tidak terkecuali kawan disabilitas, pejuang kanker, serta para ibu lokal di Bintan.',
        'profile_desc_2' => 'Melalui program unggulan <strong>Batik Experience (±2 Jam)</strong>, kami selalu senantiasa memberikan pembelajaran dan memastikan Anda memiliki pengalaman membatik yang tak terlupakan. Kami juga menawarkan penjualan batik berkualitas tinggi bermotif khas <strong>Batik Manes Bintan</strong> yang dibuat oleh para seniman terampil. Dapatkan karya batik eksklusif dan jadilah promotor budaya Indonesia yang menakjubkan ini.',
        'batik_manes_title' => 'BATIK MANES',
        'products_section_title' => 'PRODUK TERLARIS',
        'workshop_card_title' => 'BATIK EXPERIENCE (DURASI ±2 JAM)',
        'workshop_card_desc' => 'Nikmati pengalaman unik eduwisata membatik khas Bintan bagi wisatawan dengan durasi ±2 jam. Belajar canting, pola, pewarnaan alami, hingga membawa pulang hasil karya batik milikmu sendiri.',
        'partnership_card_title' => 'KERJASAMA & KEMITRAAN',
        'partnership_card_desc' => 'Kami terbuka bekerja sama dengan travel agent, instansi, hotel, serta komunitas dalam melestarikan eduwisata batik di Kepulauan Riau.',
        'values_section_title' => 'NILAI & FILOSOFI SANGGAR',
        'visi_title' => 'VISI SANGGAR',
        'visi_desc' => 'Menjadi pusat pembelajaran batik yang inovatif, berkelanjutan, dan berdaya lingkungan yang menginspirasi masyarakat untuk melestarikan seni batik Indonesia sambil mempromosikan praktik ramah lingkungan.',
        'misi_title' => 'MISI SANGGAR',
        'misi_desc' => 'Menyediakan program pendidikan dan pelatihan berkualitas untuk mengajarkan teknik-teknik pembuatan batik kepada masyarakat, baik pemula maupun yang berpengalaman dan memproduksi kain kain yang memiliki selera semua kalangan khususnya untuk anak muda.',
        'haki_title' => 'MOTIF BATIK MANES & INDIKASI GEOGRAFIS (IG)',
        'haki_desc' => 'Rumah Batik Bintan secara aktif mengembangkan dan mendorong motif khas <strong>Batik Manes</strong> untuk memperoleh perlindungan hukum <strong>Indikasi Geografis (IG)</strong> dari pemerintah sebagai warisan budaya dan kekayaan intelektual resmi khas Kabupaten Bintan.',
        'events_section_title' => 'EVENT & KEGIATAN',
        'events_section_subtitle' => 'Di sini kami menyelenggarakan berbagai acara menarik serta kegiatan eduwisata membatik yang diikuti oleh banyak orang.',
        'batik_experience_title' => 'BATIK EXPERIENCE',
        'batik_experience_subtitle' => 'Koleksi pengalaman dan karya batik tulis kontemporer khas Rumah Batik Bintan.',
        'gallery_section_title' => 'DOKUMENTASI KARYA & EDUWISATA',
        'gallery_section_subtitle' => 'Jelajahi rekaman jejak eduwisata membatik, karya batik tulis kontemporer, dan ragam kegiatan pelestarian warisan budaya di Rumah Batik Bintan.',
        'faq_section_title' => 'PERTANYAAN UMUM (FAQ)',
        'contact_section_title' => 'KIRIM PESAN & FEEDBACK',
        'whatsapp_number' => '+62 831-6535-9785',
        'contact_email' => 'officialrumahbatik@gmail.com',
        'instagram_url' => 'https://www.instagram.com/rumahbatik_bintan?utm_source=ig_web_button_share_sheet&igsi=ZDNlZDc0MzIxNw==',
        'youtube_url' => 'https://youtube.com/@rumahbatikbintan?si=iLgcUodFtjie7UJV',
        'facebook_url' => 'https://facebook.com',
        'address' => 'Desa Wisata Ekang Anculai, Kec. Teluk Sebong, Kabupaten Bintan, Kepulauan Riau 29152',
        'maps_embed_url' => 'https://maps.google.com/maps?q=Rumah+Batik+Bintan+Desa+Wisata+Ekang+Anculai+Bintan&t=&z=14&ie=UTF8&iwloc=&output=embed',
        'media_about_img' => '/assets/about_rbb.png',
        'about_slide_1' => '/assets/about_rbb.png',
        'about_slide_2' => '/assets/activity_1.png',
        'about_slide_3' => '/assets/activity_2.png',
        'about_slide_4' => '/assets/activity_3.png',
        'about_slide_5' => '/assets/workshop_event.png',
        'media_about_img' => '/assets/about_rbb.png',
        'media_about_bg' => '/assets/activity_1.png',
        'media_workshop_bg' => '/assets/activity_3.png',
        'media_workshop_bg_1' => '/assets/activity_3.png',
        'media_workshop_bg_2' => '/assets/workshop_event.png',
        'media_contact_bg' => '/assets/activity_1.png',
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

    $batikExperiences = BatikExperience::where('status', 'Aktif')->get();
    $galleries = Gallery::latest()->get();

    return view('welcome', compact('products', 'events', 'faqs', 'content', 'batikExperiences', 'galleries', 'motifs'));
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
        'date' => ['required', 'date'],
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
