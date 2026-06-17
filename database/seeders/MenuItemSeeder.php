<?php

namespace Database\Seeders;

use App\Enums\MenuCategory;
use App\Models\MenuItem;
use Illuminate\Database\Seeder;

/**
 * MenuItemSeeder - Seed 18 menu items.
 *
 * Rating: menu_items.rating = 0 (cache). Ulasan dummy via OrderItemRatingSeeder.
 */
class MenuItemSeeder extends Seeder
{
    public function run(): void
    {
        $menuItems = [
            // --- MAIN ---
            [
                'name'        => 'Ayam Bakar Paha',
                'slug'        => 'ayam-bakar-paha',
                'short_desc'  => 'Potongan paha bawah dan atas yang super juicy. Bumbunya meresap sampai ke tulang bikin nagih.',
                'full_desc'   => 'Buat kaum mendang-mending yang cari daging super lembut, paha bakar ini jawabannya. Dipanggang dengan tingkat kematangan pas, karamelisasi kecapnya bikin kulit ayam jadi manis gurih smokey yang pecah di mulut.',
                'tagline'     => 'Daging Lembut, Bumbu Meresap Brutal!',
                'price'       => 18000.00,
                'category'    => MenuCategory::Main,
                'image'       => '/images/menu/01-menu-ayam-bayar-paha.jpeg',
                'ingredients' => ['Paha ayam', 'Kecap manis', 'Bawang putih', 'Ketumbar'],
                'stock'       => 10,
            ],
            [
                'name'        => 'Ayam Bakar Dada',
                'slug'        => 'ayam-bakar-dada',
                'short_desc'  => 'Porsi daging lebih mantap buat perut kosong. Serat daging padat tapi tetap empuk paripurna.',
                'full_desc'   => 'Tim dada ayam wajib merapat! Potongan dada ini ukurannya jumbo, ngasih asupan protein maksimal buat modal begadang ngerjain tugas kampus atau skripsi.',
                'tagline'     => 'Daging Tebel, Bikin Kenyang Maksimal!',
                'price'       => 18000.00,
                'category'    => MenuCategory::Main,
                'image'       => '/images/menu/02-menu-ayam-bakar-dada.jpeg',
                'ingredients' => ['Dada ayam', 'Kecap manis', 'Jeruk nipis', 'Lengkuas'],
                'stock'       => 10,
            ],
            [
                'name'        => 'Soto Ayam',
                'slug'        => 'soto-ayam',
                'short_desc'  => 'Kuah kuning rempahnya comforting banget. Anget-anget sedap buat yang butuh pelukan dari dalam.',
                'full_desc'   => 'Kalau lagi hujan atau badan mulai greges karena kecapekan, kuah soto kuning yang medok rempah ini adalah obat paling manjur.',
                'tagline'     => 'Kuah Gurih Rempahnya Bikin Nyaman!',
                'price'       => 16000.00,
                'category'    => MenuCategory::Main,
                'image'       => '/images/menu/12-menu-soto-ayam.jpeg',
                'ingredients' => ['Daging ayam', 'Kaldu kunyit', 'Soun', 'Kol'],
                'stock'       => 10,
            ],

            // --- SIDES ---
            [
                'name'        => 'Nasi Putih',
                'slug'        => 'nasi-putih',
                'short_desc'  => 'Nasi hangat pulen andalan sejuta umat. Temen paling setia buat si ayam bakar.',
                'full_desc'   => 'Nggak ada yang bisa ngalahin nikmatnya nasi putih hangat yang pulen disiram sambal dan bumbu ayam bakar.',
                'tagline'     => 'Pulen, Hangat, Porsi Mahasiswa!',
                'price'       => 5000.00,
                'category'    => MenuCategory::Sides,
                'image'       => '/images/menu/03-menu-nasi-putih.jpeg',
                'ingredients' => ['Beras putih', 'Air matang', 'Garam', 'Daun pandan'],
                'stock'       => 10,
            ],
            [
                'name'        => 'Nasi Uduk',
                'slug'        => 'nasi-uduk',
                'short_desc'  => 'Gurihnya santan berpadu sama wangi rempah. Bikin ayam bakar makin level-up rasanya.',
                'full_desc'   => 'Kalau lagi pengen reward diri sendiri habis presentasi, ganti karbonya pakai nasi uduk ini.',
                'tagline'     => 'Gurih Santannya Bikin Lupa Cicilan Tugas!',
                'price'       => 7000.00,
                'category'    => MenuCategory::Sides,
                'image'       => '/images/menu/04-menu-nasi-uduk.jpeg',
                'ingredients' => ['Beras pulen', 'Santan kelapa', 'Serai', 'Daun salam'],
                'stock'       => 10,
            ],
            [
                'name'        => 'Tahu Bacem',
                'slug'        => 'tahu-bacem',
                'short_desc'  => 'Tahu lembut dengan manis legit yang pas. Pendamping wajib biar makan makin rame.',
                'full_desc'   => 'Tahu bacem ini direbus lama pakai bumbu rahasia sampai warnanya eksotis dan rasanya manis legit meresap sempurna.',
                'tagline'     => 'Manis Lembut, Lumer di Mulut!',
                'price'       => 3000.00,
                'category'    => MenuCategory::Sides,
                'image'       => '/images/menu/05-menu-tahu-bacem.jpeg',
                'ingredients' => ['Tahu putih', 'Gula aren', 'Ketumbar', 'Air kelapa'],
                'stock'       => 10,
            ],
            [
                'name'        => 'Tempe Bacem',
                'slug'        => 'tempe-bacem',
                'short_desc'  => 'Padat, manis, dan gurihnya ngangenin. Kawan setia nambah selera makan.',
                'full_desc'   => 'Tempe kedelai padat yang dimasak slow-cook bareng bumbu baceman aren sampai bumbunya ngunci di tiap gigitan.',
                'tagline'     => 'Legitnya Meresap Sampai ke Kedelai!',
                'price'       => 3000.00,
                'category'    => MenuCategory::Sides,
                'image'       => '/images/menu/06-menu-tempe-bacem.jpeg',
                'ingredients' => ['Tempe kedelai', 'Gula aren', 'Bawang merah', 'Lengkuas'],
                'stock'       => 10,
            ],
            [
                'name'        => 'Sambal Merah',
                'slug'        => 'sambal-merah',
                'short_desc'  => 'Pedasnya nonjok tapi bikin nagih. Sengaja dibikin buat kamu yang suka tantangan.',
                'full_desc'   => 'Sambal merah ini bukan buat kaum lemah, pedasnya nendang langsung di suapan pertama!',
                'tagline'     => 'Pedas Brutal, Bikin Melek Terus!',
                'price'       => 0.00,
                'price_label' => 'Gratis (Include Ayam)',
                'category'    => MenuCategory::Sides,
                'image'       => '/images/menu/07-menu-sambel-merah.jpeg',
                'ingredients' => ['Cabai rawit merah', 'Tomat', 'Bawang putih', 'Terasi bakar'],
                'stock'       => 10,
            ],
            [
                'name'        => 'Sambal Ijo',
                'slug'        => 'sambal-ijo',
                'short_desc'  => 'Pedas gurih yang khas dan segar. Ramah di lidah dan nggak bikin perut perih.',
                'full_desc'   => 'Buat yang pengen sensasi pedas tapi masih sopan di lambung, sambal ijo ini juaranya.',
                'tagline'     => 'Gurih Pedasnya Sopan di Lambung!',
                'price'       => 0.00,
                'price_label' => 'Gratis (Include Ayam)',
                'category'    => MenuCategory::Sides,
                'image'       => '/images/menu/08-menu-sambel-ijo.jpeg',
                'ingredients' => ['Cabai hijau', 'Tomat hijau', 'Bawang merah', 'Jeruk limau'],
                'stock'       => 10,
            ],

            // --- DRINKS ---
            [
                'name'        => 'Air Mineral',
                'slug'        => 'air-mineral',
                'short_desc'  => 'Penyegar dahaga paling netral. Penetralisir ampuh setelah hajar sambal pedas.',
                'full_desc'   => 'Air mineral dingin buat ngebantu nyapu bersih sisa pedas dan gurih di tenggorokan kamu.',
                'tagline'     => 'Netralin Pedas, Segerin Harimu!',
                'price'       => 4000.00,
                'category'    => MenuCategory::Drinks,
                'image'       => '/images/menu/09-menu-air-mineral.jpeg',
                'ingredients' => ['Air pegunungan', 'Mineral esensial', 'Oksigen terlarut', 'pH seimbang'],
                'stock'       => 10,
            ],
            [
                'name'        => 'Teh Manis (Es/Panas)',
                'slug'        => 'teh-manis',
                'short_desc'  => 'Temen nongkrong paling klasik. Manisnya pas buat balikin mood kamu.',
                'full_desc'   => 'Teh wangi yang diseduh dengan takaran gula pas banget, nggak kemanisan tapi sukses ngembaliin energi.',
                'tagline'     => 'Manis Nyegerin, Balikin Mood Nugas!',
                'price'       => 5000.00,
                'category'    => MenuCategory::Drinks,
                'image'       => '/images/menu/10-menu-es-teh-manis.jpeg',
                'ingredients' => ['Daun teh melati', 'Air matang', 'Gula pasir', 'Es batu'],
                'stock'       => 10,
            ],
            [
                'name'        => 'Teh Tawar (Es/Panas)',
                'slug'        => 'teh-tawar',
                'short_desc'  => 'Solusi hemat nyegerin tenggorokan. Wangi tehnya kerasa banget bikin rileks.',
                'full_desc'   => 'Pilihan paling masuk akal buat kamu yang pengen ngirit akhir bulan.',
                'tagline'     => 'Segar Maksimal, Hemat Dompet!',
                'price'       => 3000.00,
                'category'    => MenuCategory::Drinks,
                'image'       => '/images/menu/11-menu-teh-tawar-anget.jpeg',
                'ingredients' => ['Daun teh melati', 'Air matang', 'Es batu', 'Tanpa gula'],
                'stock'       => 10,
            ],

            // --- BUNDLES ---
            [
                'name'        => 'Paket Maba',
                'slug'        => 'paket-maba',
                'short_desc'  => 'Nasi Putih + Ayam Bakar (Paha/Dada) + Sambal + Es Teh Manis',
                'full_desc'   => 'Buat kamu yang baru mulai petualangan di kampus, Paket Maba ini adalah pilihan paling aman dan efisien.',
                'tagline'     => 'Sat-Set Kenyang, Dompet Aman!',
                'price'       => 25000.00,
                'savings'     => 'Hemat Rp 3.000',
                'category'    => MenuCategory::Bundles,
                'image'       => '/images/menu/bundle-01-paket-maba.jpeg',
                'ingredients' => ['Nasi putih', 'Ayam bakar', 'Sambal rahasia', 'Es teh manis'],
                'stock'       => 10,
            ],
            [
                'name'        => 'Paket Skripsi',
                'slug'        => 'paket-skripsi',
                'short_desc'  => 'Nasi Uduk + Ayam Bakar (Paha/Dada) + Tahu/Tempe Bacem + Sambal + Es Teh Manis',
                'full_desc'   => 'Menghadapi dospem butuh tenaga ekstra, dan Paket Skripsi ini siap jadi support system kamu.',
                'tagline'     => 'Amunisi Mantap, Revisi Minggat!',
                'price'       => 32000.00,
                'savings'     => 'Hemat Rp 4.000',
                'category'    => MenuCategory::Bundles,
                'image'       => '/images/menu/bundle-02-paket-skripsi.jpeg',
                'ingredients' => ['Nasi uduk', 'Ayam bakar', 'Tahu/tempe bacem', 'Es teh manis'],
                'stock'       => 10,
            ],
            [
                'name'        => 'Paket Semester Tua',
                'slug'        => 'paket-semester-tua',
                'short_desc'  => 'Nasi Putih + Soto Ayam + Sambal + Es Teh Tawar',
                'full_desc'   => 'Paket ini dirancang biar kamu tetap bisa makan enak dan bergizi dengan kuah soto kuning yang menghangatkan jiwa.',
                'tagline'     => 'Harga Mahasiswa, Rasa Juara!',
                'price'       => 20000.00,
                'savings'     => 'Hemat Rp 4.000',
                'category'    => MenuCategory::Bundles,
                'image'       => '/images/menu/bundle-04-paket-semester-tua.jpeg',
                'ingredients' => ['Nasi putih', 'Soto ayam', 'Kuah kuning', 'Es teh tawar'],
                'stock'       => 10,
            ],
            [
                'name'        => 'Paket Patungan',
                'slug'        => 'paket-patungan',
                'short_desc'  => '2 Nasi Putih + 2 Ayam Bakar + 2 Tahu/Tempe Bacem + 1 Pitcher Teh Manis',
                'full_desc'   => 'Makan sendirian itu biasa, makan berdua bareng temen nugas baru luar biasa.',
                'tagline'     => 'Hemat Bareng, Kenyang Bareng!',
                'price'       => 55000.00,
                'savings'     => 'Hemat Rp 7.000',
                'category'    => MenuCategory::Bundles,
                'image'       => '/images/menu/bundle-03-paket-patungan.jpeg',
                'ingredients' => ['Nasi putih', 'Ayam bakar', 'Tahu tempe', 'Es teh pitcher'],
                'stock'       => 10,
            ],
        ];

        foreach ($menuItems as $item) {
            MenuItem::updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, ['rating' => 0])
            );
        }

        MenuItem::query()
            ->whereDoesntHave('ratings')
            ->update(['rating' => 0]);

        $this->command->info('18 menu items berhasil di-seed.');
    }
}
