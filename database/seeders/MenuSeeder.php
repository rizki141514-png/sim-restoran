<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $utama  = Category::where('name', 'Makanan Utama')->first()->id;
        $snack  = Category::where('name', 'Snack')->first()->id;
        $dessert= Category::where('name', 'Dessert')->first()->id;
        $paket  = Category::where('name', 'Paket Hemat')->first()->id;
        
        $dingin = Category::where('name', 'Minuman Dingin')->first()->id;
        $panas  = Category::where('name', 'Minuman Panas')->first()->id;
        $jus    = Category::where('name', 'Jus & Smoothie')->first()->id;

        $menus = [
            // Makanan Utama (7)
            ['name' => 'Nasi Goreng Spesial', 'category_id' => $utama, 'price' => 35000, 'desc' => 'Nasi goreng dengan telur, ayam, udang, dan sate ayam.'],
            ['name' => 'Mie Goreng Seafood', 'category_id' => $utama, 'price' => 38000, 'desc' => 'Mie goreng dengan udang, cumi, dan bakso ikan.'],
            ['name' => 'Ayam Bakar Madu', 'category_id' => $utama, 'price' => 28000, 'desc' => 'Ayam bakar dengan bumbu madu legit, disajikan dengan sambal terasi.'],
            ['name' => 'Sate Ayam Madura', 'category_id' => $utama, 'price' => 30000, 'desc' => '10 tusuk sate ayam dengan bumbu kacang khas Madura.'],
            ['name' => 'Sop Buntut Spesial', 'category_id' => $utama, 'price' => 65000, 'desc' => 'Sop buntut sapi dengan kuah bening kaya rempah.'],
            ['name' => 'Bebek Goreng Kremes', 'category_id' => $utama, 'price' => 45000, 'desc' => 'Bebek goreng empuk dengan taburan kremes dan sambal korek.'],
            ['name' => 'Iga Bakar Penyet', 'category_id' => $utama, 'price' => 55000, 'desc' => 'Iga sapi bakar dipenyet dengan sambal super pedas.'],
            
            // Snack (5)
            ['name' => 'French Fries', 'category_id' => $snack, 'price' => 20000, 'desc' => 'Kentang goreng renyah dengan saus sambal.'],
            ['name' => 'Onion Rings', 'category_id' => $snack, 'price' => 22000, 'desc' => 'Bawang bombay goreng tepung krispi.'],
            ['name' => 'Tahu Cabe Garam', 'category_id' => $snack, 'price' => 18000, 'desc' => 'Tahu sutra goreng dengan bumbu cabe garam pedas gurih.'],
            ['name' => 'Jamur Crispy', 'category_id' => $snack, 'price' => 15000, 'desc' => 'Jamur enoki digoreng tepung renyah.'],
            ['name' => 'Dimsum Siomay Ayam', 'category_id' => $snack, 'price' => 25000, 'desc' => '1 porsi isi 4 siomay ayam kukus.'],

            // Dessert (4)
            ['name' => 'Pancake Ice Cream', 'category_id' => $dessert, 'price' => 28000, 'desc' => 'Pancake hangat dengan topping es krim vanilla dan sirup maple.'],
            ['name' => 'Pisang Bakar Coklat Keju', 'category_id' => $dessert, 'price' => 20000, 'desc' => 'Pisang bakar dengan taburan meises, keju parut, dan susu kental manis.'],
            ['name' => 'Pudding Coklat Fla', 'category_id' => $dessert, 'price' => 15000, 'desc' => 'Puding coklat dingin dengan fla vanilla manis.'],
            ['name' => 'Waffle Strawberry', 'category_id' => $dessert, 'price' => 30000, 'desc' => 'Waffle renyah dengan potongan strawberry segar dan whipped cream.'],

            // Paket Hemat (4)
            ['name' => 'Paket Nasi Ayam Geprek', 'category_id' => $paket, 'price' => 25000, 'desc' => 'Nasi, ayam geprek, lalapan, dan es teh manis.'],
            ['name' => 'Paket Nasi Lele Goreng', 'category_id' => $paket, 'price' => 22000, 'desc' => 'Nasi, lele goreng krispi, sambal, dan es teh manis.'],
            ['name' => 'Paket Keluarga A', 'category_id' => $paket, 'price' => 150000, 'desc' => 'Nasi bakul, gurame asam manis, kangkung terasi, tahu tempe, 4 es teh.'],
            ['name' => 'Paket Berdua B', 'category_id' => $paket, 'price' => 75000, 'desc' => '2 Nasi goreng spesial, 2 es jeruk, 1 porsi french fries.'],

            // Minuman Dingin (4)
            ['name' => 'Es Teh Manis', 'category_id' => $dingin, 'price' => 6000, 'desc' => 'Teh melati manis dengan es batu.'],
            ['name' => 'Es Jeruk Nipis', 'category_id' => $dingin, 'price' => 10000, 'desc' => 'Perasan jeruk nipis segar dengan es batu.'],
            ['name' => 'Lychee Tea Dingin', 'category_id' => $dingin, 'price' => 18000, 'desc' => 'Teh rasa leci dengan buah leci utuh segar.'],
            ['name' => 'Milo Dinosaurus', 'category_id' => $dingin, 'price' => 20000, 'desc' => 'Es Milo kental dengan taburan bubuk Milo ekstra.'],

            // Minuman Panas (3)
            ['name' => 'Teh Tawar Panas', 'category_id' => $panas, 'price' => 4000, 'desc' => 'Teh melati panas tanpa gula.'],
            ['name' => 'Kopi Hitam Arabica', 'category_id' => $panas, 'price' => 15000, 'desc' => 'Kopi seduh manual menggunakan biji Arabica pilihan.'],
            ['name' => 'Coklat Panas', 'category_id' => $panas, 'price' => 18000, 'desc' => 'Coklat seduh panas yang creamy.'],

            // Jus & Smoothie (3)
            ['name' => 'Jus Alpukat', 'category_id' => $jus, 'price' => 18000, 'desc' => 'Jus alpukat segar dengan susu kental manis coklat.'],
            ['name' => 'Jus Mangga', 'category_id' => $jus, 'price' => 15000, 'desc' => 'Jus mangga harum manis segar.'],
            ['name' => 'Strawberry Smoothie', 'category_id' => $jus, 'price' => 25000, 'desc' => 'Smoothie strawberry creamy dengan yoghurt.'],
        ];

        foreach ($menus as $menu) {
            Menu::firstOrCreate(['name' => $menu['name']], [
                'category_id'  => $menu['category_id'],
                'description'  => $menu['desc'],
                'price'        => $menu['price'],
                'is_available' => true,
            ]);
        }
    }
}
