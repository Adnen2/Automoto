<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Car;
use App\Models\ForumComment;
use App\Models\ForumTopic;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::create([
            'first_name' => 'Admin',
            'last_name' => 'Auto',
            'email' => 'admin@auto.com',
            'password' => bcrypt('password'),
            'is_admin' => true,
            'is_active' => true,
        ]);

        $user = User::create([
            'first_name' => 'Jean',
            'last_name' => 'Dupont',
            'email' => 'jean.dupont@email.com',
            'password' => bcrypt('password'),
            'is_admin' => false,
            'is_active' => true,
        ]);

        $catalog = [
            [
                'brand' => ['name' => 'Toyota', 'country' => 'Japon', 'color' => '#E53E3E', 'logo' => 'T'],
                'cars' => [
                    ['name' => 'Yaris', 'year' => 2024, 'fuel' => 'Hybride', 'power' => 116, 'price' => 22000, 'consumption' => '4.2 L/100', 'description' => 'Citadine hybride sobre et agile.', 'image' => 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?auto=format&fit=crop&w=1200&q=80'],
                    ['name' => 'Corolla', 'year' => 2024, 'fuel' => 'Hybride', 'power' => 140, 'price' => 28900, 'consumption' => '4.6 L/100', 'description' => 'Berline compacte confortable pour un usage quotidien.', 'image' => 'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?auto=format&fit=crop&w=1200&q=80'],
                ],
            ],
            [
                'brand' => ['name' => 'BMW', 'country' => 'Allemagne', 'color' => '#3182CE', 'logo' => 'B'],
                'cars' => [
                    ['name' => 'Serie 3', 'year' => 2024, 'fuel' => 'Essence', 'power' => 184, 'price' => 45900, 'consumption' => '6.1 L/100', 'description' => 'Berline premium orientee conduite.', 'image' => 'https://images.unsplash.com/photo-1555215695-3004980ad54e?auto=format&fit=crop&w=1200&q=80'],
                    ['name' => 'X5', 'year' => 2024, 'fuel' => 'Diesel', 'power' => 286, 'price' => 72000, 'consumption' => '7.2 L/100', 'description' => 'SUV premium familial a fort caractere.', 'image' => 'https://images.unsplash.com/photo-1511919884226-fd3cad34687c?auto=format&fit=crop&w=1200&q=80'],
                ],
            ],
            [
                'brand' => ['name' => 'Renault', 'country' => 'France', 'color' => '#DD6B20', 'logo' => 'R'],
                'cars' => [
                    ['name' => 'Clio', 'year' => 2024, 'fuel' => 'Hybride', 'power' => 145, 'price' => 18500, 'consumption' => '4.5 L/100', 'description' => 'Citadine polyvalente et economique.', 'image' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1200&q=80'],
                    ['name' => 'Austral', 'year' => 2024, 'fuel' => 'Hybride', 'power' => 200, 'price' => 34000, 'consumption' => '5.0 L/100', 'description' => 'SUV familial moderne et bien equipe.', 'image' => 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1200&q=80'],
                ],
            ],
            [
                'brand' => ['name' => 'Peugeot', 'country' => 'France', 'color' => '#2B6CB0', 'logo' => 'PE'],
                'cars' => [
                    ['name' => '208', 'year' => 2024, 'fuel' => 'Electrique', 'power' => 136, 'price' => 29000, 'consumption' => '0 L/100', 'description' => 'Citadine electrique compacte et stylisee.', 'image' => 'https://images.unsplash.com/photo-1489824904134-891ab64532f1?auto=format&fit=crop&w=1200&q=80'],
                ],
            ],
            [
                'brand' => ['name' => 'Audi', 'country' => 'Allemagne', 'color' => '#1A202C', 'logo' => 'A'],
                'cars' => [
                    ['name' => 'A3', 'year' => 2024, 'fuel' => 'Essence', 'power' => 150, 'price' => 38000, 'consumption' => '5.5 L/100', 'description' => 'Compacte premium elegante.', 'image' => 'https://images.unsplash.com/photo-1503736334956-4c8f8e92946d?auto=format&fit=crop&w=1200&q=80'],
                ],
            ],
        ];

        foreach ($catalog as $entry) {
            $brand = Brand::create([
                'name' => $entry['brand']['name'],
                'slug' => Str::slug($entry['brand']['name']),
                'country' => $entry['brand']['country'],
                'color' => $entry['brand']['color'],
                'logo' => $entry['brand']['logo'],
                'is_active' => true,
            ]);

            foreach ($entry['cars'] as $carData) {
                Car::create([
                    'brand_id' => $brand->id,
                    'name' => $carData['name'],
                    'slug' => Str::slug($brand->name.' '.$carData['name']),
                    'year' => $carData['year'],
                    'fuel' => $carData['fuel'],
                    'power' => $carData['power'],
                    'price' => $carData['price'],
                    'consumption' => $carData['consumption'],
                    'description' => $carData['description'],
                    'image' => $carData['image'],
                    'is_new' => true,
                    'is_published' => true,
                ]);
            }
        }

        Listing::create([
            'car_id' => Car::query()->where('slug', 'toyota-yaris')->firstOrFail()->id,
            'user_id' => $user->id,
            'km' => 45000,
            'year' => 2021,
            'price' => 15000,
            'fuel' => 'Essence',
            'notes' => 'Tres bon etat, historique complet.',
            'location' => 'Paris',
            'is_active' => true,
        ]);

        $topic = ForumTopic::create([
            'user_id' => $user->id,
            'title' => 'Meilleure voiture electrique 2024 ?',
            'category' => 'Avis',
            'content' => 'Je cherche une electrique pour 80 km par jour. Quels modeles recommandez-vous ?',
            'likes' => 23,
            'replies' => 1,
            'is_pinned' => false,
            'is_open' => true,
        ]);

        ForumComment::create([
            'forum_topic_id' => $topic->id,
            'user_id' => $user->id,
            'content' => 'La Megane E-Tech est une bonne base pour ce type de trajet.',
        ]);
    }
}
