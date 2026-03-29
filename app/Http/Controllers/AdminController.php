<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Car;
use App\Models\ForumTopic;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(Request $request): View
    {
        $this->ensureAdmin($request);

        return view('admin.dashboard', [
            'stats' => [
                'brands' => Brand::count(),
                'cars' => Car::count(),
                'users' => User::where('is_admin', false)->count(),
                'listings' => Listing::count(),
                'topics' => ForumTopic::count(),
            ],
            'recentCars' => Car::query()
                ->with('brand')
                ->latest()
                ->take(6)
                ->get(),
            'pendingListings' => Listing::query()
                ->with(['car.brand', 'user'])
                ->where('is_active', false)
                ->latest()
                ->take(6)
                ->get(),
            'latestUsers' => User::query()
                ->where('is_admin', false)
                ->latest()
                ->take(6)
                ->get(),
            'latestTopics' => ForumTopic::query()
                ->with('user')
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }

    public function brands(Request $request): View
    {
        $this->ensureAdmin($request);

        return view('admin.brands.index', [
            'brands' => Brand::query()->withCount('cars')->latest()->paginate(12),
        ]);
    }

    public function createBrand(Request $request): View
    {
        $this->ensureAdmin($request);

        return view('admin.brands.form', [
            'brand' => new Brand(),
            'formAction' => route('admin.brands.store'),
            'formMethod' => 'POST',
        ]);
    }

    public function storeBrand(Request $request): RedirectResponse
    {
        $this->ensureAdmin($request);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:brands,name'],
            'country' => ['nullable', 'string', 'max:80'],
            'color' => ['nullable', 'string', 'max:12'],
            'logo' => ['nullable', 'string', 'max:50'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        Brand::create([
            'name' => $validated['name'],
            'slug' => $this->uniqueSlug(Brand::class, $validated['name']),
            'country' => $validated['country'] ?? null,
            'color' => $validated['color'] ?? null,
            'logo' => $validated['logo'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.brands.index')->with('success', 'Marque creee avec succes.');
    }

    public function editBrand(Request $request, Brand $brand): View
    {
        $this->ensureAdmin($request);

        return view('admin.brands.form', [
            'brand' => $brand,
            'formAction' => route('admin.brands.update', $brand),
            'formMethod' => 'PUT',
        ]);
    }

    public function updateBrand(Request $request, Brand $brand): RedirectResponse
    {
        $this->ensureAdmin($request);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('brands', 'name')->ignore($brand->id)],
            'country' => ['nullable', 'string', 'max:80'],
            'color' => ['nullable', 'string', 'max:12'],
            'logo' => ['nullable', 'string', 'max:50'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $brand->update([
            'name' => $validated['name'],
            'slug' => $brand->name !== $validated['name']
                ? $this->uniqueSlug(Brand::class, $validated['name'], $brand->id)
                : $brand->slug,
            'country' => $validated['country'] ?? null,
            'color' => $validated['color'] ?? null,
            'logo' => $validated['logo'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.brands.index')->with('success', 'Marque mise a jour.');
    }

    public function destroyBrand(Request $request, Brand $brand): RedirectResponse
    {
        $this->ensureAdmin($request);

        $brand->delete();

        return redirect()->route('admin.brands.index')->with('success', 'Marque supprimee.');
    }

    public function cars(Request $request): View
    {
        $this->ensureAdmin($request);

        return view('admin.cars.index', [
            'cars' => Car::query()->with('brand')->latest()->paginate(12),
        ]);
    }

    public function createCar(Request $request): View
    {
        $this->ensureAdmin($request);

        return view('admin.cars.form', [
            'car' => new Car(),
            'brands' => Brand::query()->where('is_active', true)->orderBy('name')->get(),
            'formAction' => route('admin.cars.store'),
            'formMethod' => 'POST',
        ]);
    }

    public function storeCar(Request $request): RedirectResponse
    {
        $this->ensureAdmin($request);

        $validated = $this->validateCar($request);

        Car::create([
            ...$validated,
            'slug' => $this->uniqueSlug(Car::class, Brand::findOrFail($validated['brand_id'])->name.' '.$validated['name']),
            'is_new' => $request->boolean('is_new'),
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('admin.cars.index')->with('success', 'Vehicule cree avec succes.');
    }

    public function editCar(Request $request, Car $car): View
    {
        $this->ensureAdmin($request);

        return view('admin.cars.form', [
            'car' => $car,
            'brands' => Brand::query()->orderBy('name')->get(),
            'formAction' => route('admin.cars.update', $car),
            'formMethod' => 'PUT',
        ]);
    }

    public function updateCar(Request $request, Car $car): RedirectResponse
    {
        $this->ensureAdmin($request);

        $validated = $this->validateCar($request);

        $newSlugSource = Brand::findOrFail($validated['brand_id'])->name.' '.$validated['name'];

        $car->update([
            ...$validated,
            'slug' => $this->uniqueSlug(Car::class, $newSlugSource, $car->id),
            'is_new' => $request->boolean('is_new'),
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('admin.cars.index')->with('success', 'Vehicule mis a jour.');
    }

    public function destroyCar(Request $request, Car $car): RedirectResponse
    {
        $this->ensureAdmin($request);

        $car->delete();

        return redirect()->route('admin.cars.index')->with('success', 'Vehicule supprime.');
    }

    public function clients(Request $request): View
    {
        $this->ensureAdmin($request);

        return view('admin.clients.index', [
            'clients' => User::query()
                ->where('is_admin', false)
                ->withCount(['listings', 'forumTopics'])
                ->latest()
                ->paginate(12),
        ]);
    }

    public function createClient(Request $request): View
    {
        $this->ensureAdmin($request);

        return view('admin.clients.form', [
            'client' => new User(),
            'formAction' => route('admin.clients.store'),
            'formMethod' => 'POST',
        ]);
    }

    public function storeClient(Request $request): RedirectResponse
    {
        $this->ensureAdmin($request);

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:50'],
            'last_name' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        User::create([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'is_admin' => false,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.clients.index')->with('success', 'Client cree avec succes.');
    }

    public function editClient(Request $request, User $client): View
    {
        $this->ensureAdmin($request);
        abort_if($client->is_admin, 404);

        return view('admin.clients.form', [
            'client' => $client,
            'formAction' => route('admin.clients.update', $client),
            'formMethod' => 'PUT',
        ]);
    }

    public function updateClient(Request $request, User $client): RedirectResponse
    {
        $this->ensureAdmin($request);
        abort_if($client->is_admin, 404);

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:50'],
            'last_name' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($client->id)],
            'password' => ['nullable', 'string', 'min:8'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $client->update([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'is_active' => $request->boolean('is_active'),
            'password' => filled($validated['password'] ?? null)
                ? Hash::make($validated['password'])
                : $client->password,
        ]);

        return redirect()->route('admin.clients.index')->with('success', 'Client mis a jour.');
    }

    public function destroyClient(Request $request, User $client): RedirectResponse
    {
        $this->ensureAdmin($request);
        abort_if($client->is_admin, 404);

        $client->delete();

        return redirect()->route('admin.clients.index')->with('success', 'Client supprime.');
    }

    private function ensureAdmin(Request $request): void
    {
        abort_unless($request->user()?->is_admin, 403);
    }

    private function validateCar(Request $request): array
    {
        return $request->validate([
            'brand_id' => ['required', 'exists:brands,id'],
            'name' => ['required', 'string', 'max:140'],
            'year' => ['nullable', 'integer', 'between:1990,2100'],
            'fuel' => ['nullable', 'string', 'max:40'],
            'power' => ['nullable', 'integer', 'min:0'],
            'price' => ['nullable', 'integer', 'min:0'],
            'consumption' => ['nullable', 'string', 'max:40'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'string', 'max:2048'],
            'is_new' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ]);
    }

    private function uniqueSlug(string $modelClass, string $source, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($source);
        $slug = $baseSlug;
        $counter = 1;

        while ($modelClass::query()
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->where('slug', $slug)
            ->exists()) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
