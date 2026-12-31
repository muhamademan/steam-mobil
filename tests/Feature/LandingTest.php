<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_renders(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('SORAYA')
            ->assertSee('Mobil dan Motor Hidrolik')
            ->assertSee('Basic Wash')
            ->assertSee('Motor Kecil');
    }

    public function test_booking_is_stored(): void
    {
        $this->post('/booking', [
            'name' => 'Budi',
            'phone' => '081317721036',
            'vehicle_type' => 'motor',
            'package' => 'Motor Kecil',
            'booking_date' => now()->addDay()->toDateString(),
            'booking_time' => '10:00',
            'notes' => 'Rantai kotor',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('bookings', ['name' => 'Budi', 'vehicle_type' => 'motor']);

        $waUrl = session('wa_booking_url');
        $this->assertStringStartsWith('https://wa.me/'.config('services.whatsapp.number').'?text=', $waUrl);
        $message = rawurldecode(parse_url($waUrl, PHP_URL_QUERY));
        $this->assertStringContainsString('Nama: Budi', $message);
        $this->assertStringContainsString('Paket: Motor Kecil', $message);
        $this->assertStringContainsString('Catatan: Rantai kotor', $message);
    }

    public function test_booking_requires_valid_data(): void
    {
        $this->post('/booking', ['phone' => '123', 'vehicle_type' => 'truk'])
            ->assertSessionHasErrors(['name', 'phone', 'vehicle_type', 'package', 'booking_date', 'booking_time']);

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_google_reviews_from_config_are_shown(): void
    {
        config([
            'reviews.rating' => 4.8,
            'reviews.total' => 137,
            'reviews.items' => [
                ['name' => 'Siti Rahma', 'rating' => 5, 'text' => 'Bersih sampai kolong, mantap!', 'date' => '2 minggu lalu'],
            ],
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Siti Rahma')
            ->assertSee('Bersih sampai kolong, mantap!')
            ->assertSee('137 ulasan Google')
            ->assertSee('4.8')
            ->assertSee('Lihat atau tulis ulasan di Google')
            ->assertDontSee('Rizky Pratama');
    }

    public function test_sample_testimonials_are_shown_when_no_reviews_configured(): void
    {
        config(['reviews.items' => []]);

        $this->get('/')->assertOk()->assertSee('Rizky Pratama');
    }

    public function test_package_must_match_vehicle_type(): void
    {
        $this->post('/booking', [
            'name' => 'Budi',
            'phone' => '081234567890',
            'vehicle_type' => 'mobil',
            'package' => 'Motor Kecil',
            'booking_date' => now()->addDay()->toDateString(),
            'booking_time' => '10:00',
        ])->assertSessionHasErrors('package');
    }
}
