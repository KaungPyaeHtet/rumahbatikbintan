<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Event;
use App\Models\Faq;
use App\Models\Reservation;
use App\Models\Message;
use App\Models\BatikExperience;
use App\Models\Gallery;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Products
        if (Product::count() === 0) {
            $products = [
                [
                    'name' => 'Kimono Batik Tulis Orange',
                    'category' => 'Pakaian Kimono',
                    'price' => 'Rp 350.000',
                    'rating' => '5.0',
                    'image_url' => '/assets/product_kimono_orange.png',
                    'status' => 'Tersedia',
                ],
                [
                    'name' => 'Pouch Batik Tulis Kontemporer',
                    'category' => 'Aksesoris',
                    'price' => 'Rp 75.000',
                    'rating' => '4.8',
                    'image_url' => '/assets/product_pouch.png',
                    'status' => 'Tersedia',
                ],
                [
                    'name' => 'Kemeja Batik Biru Dongker',
                    'category' => 'Kemeja Pria',
                    'price' => 'Rp 350.000',
                    'rating' => '4.9',
                    'image_url' => '/assets/product_kemeja_blue.png',
                    'status' => 'Tersedia',
                ],
                [
                    'name' => 'Kemeja Batik Hitam Premium',
                    'category' => 'Kemeja Pria',
                    'price' => 'Rp 450.000',
                    'rating' => '5.0',
                    'image_url' => '/assets/product_kemeja_black.png',
                    'status' => 'Tersedia',
                ],
                [
                    'name' => 'Kemeja Batik Tulis Pink',
                    'category' => 'Kemeja Pria',
                    'price' => 'Rp 350.000',
                    'rating' => '4.8',
                    'image_url' => '/assets/product_kemeja_pink.png',
                    'status' => 'Tersedia',
                ],
                [
                    'name' => 'Kimono Batik Hitam Premium',
                    'category' => 'Pakaian Kimono',
                    'price' => 'Rp 550.000',
                    'rating' => '4.9',
                    'image_url' => '/assets/product_kimono_black.png',
                    'status' => 'Tersedia',
                ],
            ];

            foreach ($products as $p) {
                Product::create($p);
            }
        }

        // 2. Events
        if (Event::count() === 0) {
            $events = [
                [
                    'title' => 'Workshop di Kostu',
                    'year' => 'Tahun 2024',
                    'month' => 'MAY',
                    'day' => '01',
                    'location' => 'Kostu Bintan',
                    'desc' => 'Batik Workshop bersama dengan teman-teman muda yang telah berkarya dan membuat batik di kostu M Bloc',
                    'image_url' => '/assets/activity_1.png',
                ],
                [
                    'title' => 'Workshop Hotel Darmawangsa',
                    'year' => 'Tahun 2024',
                    'month' => 'APRIL',
                    'day' => '30',
                    'location' => 'Hotel Darmawangsa',
                    'desc' => 'Workshop bersama dengan PT.MERCK dan mitra komunitas budaya Indonesia',
                    'image_url' => '/assets/activity_2.png',
                ],
                [
                    'title' => 'Kelas Membatik Inklusif Bintan',
                    'year' => 'Tahun 2024',
                    'month' => 'MARCH',
                    'day' => '15',
                    'location' => 'Desa Wisata Ekang Anculai',
                    'desc' => 'Pelatihan dan edukasi batik tulis bagi teman disabilitas dan pejuang kanker di Bintan',
                    'image_url' => '/assets/activity_3.png',
                ],
                [
                    'title' => 'Pameran & Workshop Kebudayaan',
                    'year' => 'Tahun 2023',
                    'month' => 'DEC',
                    'day' => '20',
                    'location' => 'Kabupaten Bintan',
                    'desc' => 'Pameran mahakarya batik kontemporer dan kegiatan apresiasi seni batik Indonesia',
                    'image_url' => '/assets/workshop_event.png',
                ],
            ];

            foreach ($events as $e) {
                Event::create($e);
            }
        }

        // 3. FAQs
        if (Faq::count() === 0) {
            $faqs = [
                [
                    'question' => 'Berapa lama durasi program Batik Experience?',
                    'answer' => 'Program Batik Experience berlangsung kurang lebih selama 2 Jam (±2 Jam). Peserta akan diajarkan teori singkat batik tulis, membuat pola, mencanting dengan lilin malam hangat, pewarnaan, hingga proses pelorodan.',
                ],
                [
                    'question' => 'Apakah pemula & anak-anak bisa ikut?',
                    'answer' => 'Sangat bisa! Program eduwisata membatik kami dirancang inklusif dan ramah untuk semua usia, mulai dari anak sekolah, wisatawan keluarga, hingga rombongan perusahaan. Instruktur kami akan mendampingi langkah demi langkah.',
                ],
                [
                    'question' => 'Bagaimana cara memesan produk batik?',
                    'answer' => 'Anda dapat mengeklik tombol "Pesan via WhatsApp" pada katalog produk. Tim kami akan langsung mengonfirmasi ketersediaan stok, ukuran, dan opsi pengiriman ke lokasi Anda.',
                ],
                [
                    'question' => 'Apakah hasil karya boleh dibawa pulang?',
                    'answer' => 'Ya, 100% karya batik tulis buatan tangan Anda selama kelas Batik Experience dapat langsung dibawa pulang sebagai kenang-kenangan edukatif khas Bintan.',
                ],
            ];

            foreach ($faqs as $f) {
                Faq::create($f);
            }
        }

        // 4. Reservations
        if (Reservation::count() === 0) {
            Reservation::create([
                'code' => 'RES-2026-001',
                'name' => 'Siti Rahmawati',
                'email' => 'siti.rahma@gmail.com',
                'phone' => '+62 812-3456-7890',
                'package' => 'Batik Experience (Kelas Membatik 2 Jam)',
                'date' => '2026-07-28',
                'participants' => '4',
                'status' => 'Terkonfirmasi',
            ]);
            Reservation::create([
                'code' => 'RES-2026-002',
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@yahoo.com',
                'phone' => '+62 856-9876-5432',
                'package' => 'Batik Experience (Kelas Membatik 2 Jam)',
                'date' => '2026-07-30',
                'participants' => '2',
                'status' => 'Menunggu',
            ]);
        }

        // 5. Messages
        if (Message::count() === 0) {
            Message::create([
                'sender_name' => 'Dewi Lestari',
                'email' => 'dewi.lestari@gmail.com',
                'subject' => 'Kerjasama Workshop Eduwisata Hotel',
                'message' => 'Halo Pengelola Rumah Batik Bintan, kami tertarik mengadakan paket kelas membatik untuk tamu hotel kami bulan depan.',
            ]);
            Message::create([
                'sender_name' => 'Hendra Kusuma',
                'email' => 'hendra.k@company.id',
                'subject' => 'Pemesanan Seragam Batik Tulis Kantor',
                'message' => 'Mohon info katalog kemeja batik tulis hitam premium untuk seragam kantor sejumlah 25 pcs.',
            ]);
        }

        // 6. Batik Experiences (4 Kategori Paket)
        if (BatikExperience::count() === 0) {
            $experiences = [
                [
                    'name' => 'Batik Experience (Kelas Membatik 2 Jam)',
                    'description' => 'Program eduwisata membatik tulis berdurasi ±2 jam untuk perorangan dan keluarga. Peserta diajarkan teknik pembuatan pola, canting lilin malam hangat, pewarnaan kain, hingga proses pelorodan.',
                    'image_url' => '/assets/brand_profile.png',
                    'status' => 'Aktif',
                ],
                [
                    'name' => 'Kelas Membatik Inklusif & Komunitas',
                    'description' => 'Program eduwisata membatik inklusif yang ramah dan hangat bagi kawan disabilitas, pejuang kanker, dan komunitas lokal untuk mengekspresikan kreativitas seni batik.',
                    'image_url' => '/assets/activity_3.png',
                    'status' => 'Aktif',
                ],
                [
                    'name' => 'Workshop Private / Rombongan Perusahaan',
                    'description' => 'Sesi privat eksklusif untuk corporate gathering, instansi, atau rombongan wisata. Bebas menentukan jadwal serta opsi pembuatan pola kustom batik logo perusahaan.',
                    'image_url' => '/assets/activity_2.png',
                    'status' => 'Aktif',
                ],
                [
                    'name' => 'Eduwisata Paket Sekolah & Pelajar',
                    'description' => 'Program eduwisata membatik interaktif khusus rombongan siswa sekolah (TK, SD, SMP, SMA & Mahasiswa). Mengenalkan sejarah warisan budaya batik & Batik Manes Bintan.',
                    'image_url' => '/assets/workshop_event.png',
                    'status' => 'Aktif',
                ],
            ];

            foreach ($experiences as $bx) {
                BatikExperience::create($bx);
            }
        }

        // 7. Galleries (Dokumentasi Sanggar & Eduwisata)
        if (Gallery::count() === 0) {
            $galleries = [
                [
                    'title' => 'Batik Workshop di Kostu M Bloc',
                    'category' => 'Eduwisata Membatik',
                    'image_url' => '/assets/activity_1.png',
                    'created_at' => '2026-05-15 10:00:00',
                    'updated_at' => '2026-05-15 10:00:00',
                    'description' => 'Dokumentasi keceriaan peserta muda yang berkarya dan mempraktikkan seni canting batik tulis dalam sesi workshop interaktif di Kostu M Bloc.',
                ],
                [
                    'title' => 'Workshop Batik Hotel Darmawangsa & PT. MERCK',
                    'category' => 'Pameran & Workshop',
                    'image_url' => '/assets/activity_2.png',
                    'created_at' => '2026-05-28 14:30:00',
                    'updated_at' => '2026-05-28 14:30:00',
                    'description' => 'Kolaborasi edukasi budaya bersama mitra korporasi PT. MERCK dan komunitas pecinta seni kebudayaan Indonesia.',
                ],
                [
                    'title' => 'Kelas Membatik Inklusif Bintan',
                    'category' => 'Kegiatan Komunitas',
                    'image_url' => '/assets/activity_3.png',
                    'created_at' => '2026-06-10 09:15:00',
                    'updated_at' => '2026-06-10 09:15:00',
                    'description' => 'Program pemberdayaan dan eduwisata membatik yang ramah inklusif bagi rekan disabilitas serta pejuang kanker di Desa Wisata Ekang Anculai Bintan.',
                ],
                [
                    'title' => 'Proses Canting Batik Manes Bintan',
                    'category' => 'Karya Batik Tulis',
                    'image_url' => '/assets/brand_profile.png',
                    'created_at' => '2026-06-25 16:45:00',
                    'updated_at' => '2026-06-25 16:45:00',
                    'description' => 'Kejelian dan ketelitian tangan para perajin Rumah Batik Bintan dalam menggoreskan lilin malam untuk merawat kelestarian motif khas daerah.',
                ],
                [
                    'title' => 'Koleksi Busana Batik Tulis Kontemporer',
                    'category' => 'Karya Batik Tulis',
                    'image_url' => '/assets/product_kimono_orange.png',
                    'created_at' => '2026-07-08 11:20:00',
                    'updated_at' => '2026-07-08 11:20:00',
                    'description' => 'Hasil perpaduan motif warisan Melayu Bintan dengan potongan busana modern Kimono Batik bermerek lokal.',
                ],
                [
                    'title' => 'Pameran Mahakarya Kebudayaan Bintan',
                    'category' => 'Pameran & Workshop',
                    'image_url' => '/assets/workshop_event.png',
                    'created_at' => '2026-07-18 15:10:00',
                    'updated_at' => '2026-07-18 15:10:00',
                    'description' => 'Apresiasi mahakarya seni kain batik kontemporer dalam perhelatan pameran kebudayaan daerah Kabupaten Bintan.',
                ],
                [
                    'title' => 'Eduwisata Sekolah & Sanggar Seni',
                    'category' => 'Eduwisata Membatik',
                    'image_url' => '/assets/hero_photo.png',
                    'created_at' => '2026-08-01 13:00:00',
                    'updated_at' => '2026-08-01 13:00:00',
                    'description' => 'Sesi edukasi interaktif pengenalan sejarah dan canting batik bagi rombongan sekolah dan wisatawan di Sanggar Ekang Anculai.',
                ],
                [
                    'title' => 'Aksesoris Pouch & Souvenir Batik Tulis',
                    'category' => 'Karya Batik Tulis',
                    'image_url' => '/assets/product_pouch.png',
                    'created_at' => '2026-08-10 18:30:53',
                    'updated_at' => '2026-08-10 18:30:53',
                    'description' => 'Produk suvenir kerajinan tangan pouch batik tulis berkualitas tinggi khas Rumah Batik Bintan.',
                ],
            ];

            foreach ($galleries as $g) {
                Gallery::create($g);
            }
        }
    }
}
