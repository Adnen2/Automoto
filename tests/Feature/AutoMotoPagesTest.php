<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Car;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AutoMotoPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_access_public_pages(): void
    {
        $user = User::factory()->create([
            'first_name' => 'Jean',
            'last_name' => 'Client',
        ]);

        $brand = Brand::create([
            'name' => 'Toyota',
            'slug' => 'toyota',
            'country' => 'Japon',
            'color' => '#E53E3E',
            'logo' => 'T',
            'is_active' => true,
        ]);

        $car = Car::create([
            'brand_id' => $brand->id,
            'name' => 'Yaris',
            'slug' => 'toyota-yaris',
            'year' => 2024,
            'fuel' => 'Hybride',
            'power' => 116,
            'price' => 22000,
            'consumption' => '4.2 L/100',
            'description' => 'Citadine hybride.',
            'is_new' => true,
            'is_published' => true,
        ]);

        $this->actingAs($user)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('AutoMoto', false);

        $this->actingAs($user)
            ->get(route('brands.show', $brand))
            ->assertOk()
            ->assertSee('Toyota', false);

        $this->actingAs($user)
            ->get(route('cars.show', $car))
            ->assertOk()
            ->assertSee('Yaris', false);
    }
}
