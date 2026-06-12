<?php

namespace Database\Seeders;

use App\Models\Occasion;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::create([
            'name'     => 'Admin',
            'email'    => 'admin@example.com',
            'password' => Hash::make('password'),
            'is_admin' => true,
        ]);

        // Normal user
        User::create([
            'name'     => 'Yara',
            'email'    => 'yara@example.com',
            'password' => Hash::make('password'),
            'is_admin' => false,
        ]);

        // Occasions
        $occasions = [
            ['name' => 'Graduation',              'slug' => 'graduation'],
            ['name' => 'Engagement',              'slug' => 'engagement'],
            ['name' => 'Eid',                     'slug' => 'eid'],
            ['name' => 'Wedding Guest',            'slug' => 'wedding-guest'],
            ['name' => 'Everyday University Style','slug' => 'university-style'],
            ['name' => 'Gifts',                   'slug' => 'gifts'],
        ];

        foreach ($occasions as $occ) {
            Occasion::create($occ);
        }

        $grad   = Occasion::where('slug', 'graduation')->first();
        $eng    = Occasion::where('slug', 'engagement')->first();
        $eid    = Occasion::where('slug', 'eid')->first();
        $wed    = Occasion::where('slug', 'wedding-guest')->first();
        $uni    = Occasion::where('slug', 'university-style')->first();
        $gift   = Occasion::where('slug', 'gifts')->first();

        // Products
        $products = [
            [
                'occasion_id' => $grad->id,
                'name'        => 'Pearl Graduation Earrings',
                'description' => 'Elegant pearl earrings perfect for graduation photos and ceremonies.',
                'price'       => 18.00,
                'stock'       => 25,
            ],
            [
                'occasion_id' => $uni->id,
                'name'        => 'Gold Minimal Bracelet',
                'description' => 'A simple gold-tone bracelet for soft elegant looks.',
                'price'       => 15.00,
                'stock'       => 30,
            ],
            [
                'occasion_id' => $eng->id,
                'name'        => 'Engagement Pearl Hair Clip',
                'description' => 'A soft pearl hair clip designed for engagement and special photos.',
                'price'       => 20.00,
                'stock'       => 18,
            ],
            [
                'occasion_id' => $eid->id,
                'name'        => 'Eid Rose Gold Ring',
                'description' => 'A delicate rose gold ring suitable for Eid outfits.',
                'price'       => 16.00,
                'stock'       => 22,
            ],
            [
                'occasion_id' => $wed->id,
                'name'        => 'Wedding Guest Necklace',
                'description' => 'A classy necklace for wedding guest looks and evening outfits.',
                'price'       => 28.00,
                'stock'       => 15,
            ],
            [
                'occasion_id' => $uni->id,
                'name'        => 'Soft Bow Hair Clip',
                'description' => 'A feminine bow hair clip for simple and elegant styling.',
                'price'       => 12.00,
                'stock'       => 35,
            ],
            [
                'occasion_id' => $grad->id,
                'name'        => 'Graduation Charm Bracelet',
                'description' => 'A graduation-inspired bracelet with a small charm detail.',
                'price'       => 22.00,
                'stock'       => 20,
            ],
            [
                'occasion_id' => $gift->id,
                'name'        => 'Elegant Gift Set',
                'description' => 'A curated accessory gift set for special occasions.',
                'price'       => 35.00,
                'stock'       => 12,
            ],
            [
                'occasion_id' => $eng->id,
                'name'        => 'Crystal Occasion Earrings',
                'description' => 'Soft crystal earrings for engagement, Eid, or formal events.',
                'price'       => 24.00,
                'stock'       => 18,
            ],
            [
                'occasion_id' => $wed->id,
                'name'        => 'Simple Pearl Necklace',
                'description' => 'A minimal pearl necklace for classy everyday and occasion outfits.',
                'price'       => 26.00,
                'stock'       => 16,
            ],
        ];

        foreach ($products as $p) {
            Product::create($p);
        }
    }
}
