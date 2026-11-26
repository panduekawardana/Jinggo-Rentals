<?php

use App\Models\User;

test('renders direct pages with their own content', function (string $uri, string $content) {
    $response = $this->get($uri);

    $response->assertOk()->assertSee($content);
})->with([
    'users' => ['/users', 'Pengguna Jinggo Rental'],
    'about' => ['/about', 'Tentang Kami'],
    'contact' => ['/contact', 'Kontak Jinggo Rental'],
    'gallery' => ['/galeri', 'Jinggo Rental dalam gambar'],
    'rental' => ['/rental', 'Semua jenis motor rental'],
]);

test('shows registered users on the users page', function () {
    $user = User::factory()->create(['name' => 'Pelanggan Uji']);

    $response = $this->get(route('users'));

    $response->assertOk()->assertSee($user->name);
});

test('navigation replaces users with rental and ends with gallery', function () {
    $response = $this->get(route('home'));

    $response->assertOk()->assertSeeInOrder(['Rental', 'About', 'Contact', 'Galeri']);

    $html = $response->getContent();

    expect($html)->not->toContain('href="'.route('users').'"');
    expect($html)->toContain('href="'.route('rental').'"');
    expect($html)->toContain('href="'.route('galeri').'"');
});

test('filters rental motorbikes by category', function () {
    $response = $this->get(route('rental', ['category' => 'premium']));

    $response->assertOk()
        ->assertSee('Honda PCX 160')
        ->assertSee('Yamaha NMAX')
        ->assertDontSee('Honda Scoopy')
        ->assertViewHas('motorbikes', fn ($motorbikes) => $motorbikes->count() === 2);
});

test('filters rental motorbikes by search term', function () {
    $response = $this->get(route('rental', ['search' => 'PCX']));

    $response->assertOk()
        ->assertSee('Honda PCX 160')
        ->assertDontSee('Yamaha NMAX');
});

test('filters rental motorbikes by engine capacity and price range', function () {
    $response = $this->get(route('rental', [
        'engineCc' => '110',
        'priceRange' => 'under-100000',
    ]));

    $response->assertOk()
        ->assertSee('Honda Scoopy')
        ->assertDontSee('Honda PCX 160')
        ->assertViewHas('motorbikes', fn ($motorbikes) => $motorbikes->count() === 1);
});

test('sorts rental motorbikes by lowest daily rate', function () {
    $response = $this->get(route('rental', ['sort' => 'price-asc']));

    $response->assertOk()
        ->assertViewHas('motorbikes', fn ($motorbikes) => $motorbikes->first()['name'] === 'Honda Scoopy');
});

test('shows an empty state when no motorbike matches the filters', function () {
    $response = $this->get(route('rental', ['search' => 'tidak-ada']));

    $response->assertOk()->assertSee('Tidak ada motor yang cocok dengan filter ini.');
});

test('rejects unsupported rental filter values', function () {
    $response = $this->get(route('rental', ['category' => 'unknown']));

    $response->assertSessionHasErrors('category');
});

test('escapes the rental search term in the response', function () {
    $payload = '<script>alert(1)</script>';

    $response = $this->get(route('rental', ['search' => $payload]));

    $response->assertOk()->assertDontSee($payload, false);
});

test('shows the motorbike detail page with specifications and a booking link', function () {
    $response = $this->get(route('rental.show', ['slug' => 'honda-pcx-160']));

    $response->assertOk()
        ->assertSee('Honda PCX 160')
        ->assertSee('Smooth and stable touring scooter for exploring beyond Kuta.')
        ->assertSee('160 cc')
        ->assertSee('IDR 150,000')
        ->assertSee('Sewa via WhatsApp')
        ->assertViewHas('motorbike', fn ($motorbike) => $motorbike['slug'] === 'honda-pcx-160');
});

test('shows related motorbikes without the current one', function () {
    $response = $this->get(route('rental.show', ['slug' => 'yamaha-nmax']));

    $response->assertOk()
        ->assertViewHas('relatedMotorbikes', function ($relatedMotorbikes): bool {
            return count($relatedMotorbikes) === 3
                && collect($relatedMotorbikes)->doesntContain(fn ($motorbike): bool => $motorbike['slug'] === 'yamaha-nmax');
        });
});

test('returns 404 for an unknown motorbike slug', function () {
    $this->get(route('rental.show', ['slug' => 'motor-tidak-ada']))->assertNotFound();
});

test('rental cards link to the motorbike detail page', function () {
    $response = $this->get(route('rental'));

    $response->assertOk()
        ->assertSee(route('rental.show', ['slug' => 'honda-scoopy']));
});
