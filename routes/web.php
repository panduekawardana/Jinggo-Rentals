<?php

use App\Models\User;
use App\RentalFleet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

Route::view('/', 'home')->name('home');

Route::get('/users', fn () => view('users', ['users' => User::all()]))->name('users');
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');
Route::view('/galeri', 'galeri')->name('galeri');

Route::get('/rental', function (Request $request) {
    $categories = RentalFleet::categories();
    $engineCapacities = RentalFleet::engineCapacities();
    $priceRanges = RentalFleet::priceRanges();
    $sorts = RentalFleet::sorts();

    $validated = $request->validate([
        'search' => ['sometimes', 'nullable', 'string', 'max:80'],
        'category' => ['sometimes', 'nullable', Rule::in(['', ...array_keys($categories)])],
        'engineCc' => ['sometimes', 'nullable', Rule::in(['', ...array_keys($engineCapacities)])],
        'priceRange' => ['sometimes', 'nullable', Rule::in(['', ...array_keys($priceRanges)])],
        'sort' => ['sometimes', 'nullable', Rule::in(array_keys($sorts))],
    ]);

    $filters = [...RentalFleet::filterDefaults(), ...$validated];

    $search = $filters['search'];
    $category = $filters['category'];
    $engineCc = $filters['engineCc'];
    $priceRange = $filters['priceRange'];
    $sort = $filters['sort'];

    $motorbikes = collect(RentalFleet::motorbikes())
        ->filter(function (array $motorbike) use ($search, $category, $engineCc, $priceRange): bool {
            if ($search !== '' && ! Str::contains(Str::lower($motorbike['name'].' '.$motorbike['description']), Str::lower($search))) {
                return false;
            }

            if ($category !== '' && $motorbike['category'] !== $category) {
                return false;
            }

            if ($engineCc !== '' && (string) $motorbike['engineCc'] !== $engineCc) {
                return false;
            }

            if ($priceRange !== '') {
                $matchesPriceRange = match ($priceRange) {
                    'under-100000' => $motorbike['dailyRate'] < 100000,
                    '100000-150000' => $motorbike['dailyRate'] >= 100000 && $motorbike['dailyRate'] <= 150000,
                    default => true,
                };

                if (! $matchesPriceRange) {
                    return false;
                }
            }

            return true;
        });

    $motorbikes = (match ($sort) {
        'price-asc' => $motorbikes->sortBy('dailyRate'),
        'price-desc' => $motorbikes->sortByDesc('dailyRate'),
        default => $motorbikes->sortBy('name'),
    })->values();

    return view('rental', [
        'motorbikes' => $motorbikes,
        'filters' => $filters,
        'categories' => $categories,
        'engineCapacities' => $engineCapacities,
        'priceRanges' => $priceRanges,
        'sorts' => $sorts,
    ]);
})->name('rental');

Route::get('/rental/{slug}', function (string $slug) {
    $motorbike = RentalFleet::find($slug);

    abort_unless($motorbike !== null, 404);

    return view('rental-detail', [
        'motorbike' => $motorbike,
        'relatedMotorbikes' => RentalFleet::related($slug),
    ]);
})->name('rental.show');
