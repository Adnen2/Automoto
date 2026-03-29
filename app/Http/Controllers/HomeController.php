<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Car;
use App\Models\ForumTopic;
use App\Models\Listing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('automoto.home', $this->sharedData() + [
            'featuredCars' => Car::query()
                ->with('brand')
                ->where('is_new', true)
                ->where('is_published', true)
                ->latest()
                ->take(6)
                ->get(),
            'latestListings' => Listing::query()
                ->with(['car.brand', 'user'])
                ->where('is_active', true)
                ->latest()
                ->take(6)
                ->get(),
            'latestTopics' => ForumTopic::query()
                ->with('user')
                ->withCount('comments')
                ->latest()
                ->take(4)
                ->get(),
        ]);
    }

    public function catalog(): View
    {
        return view('automoto.catalog', $this->sharedData() + [
            'featuredCars' => Car::query()
                ->with('brand')
                ->where('is_new', true)
                ->where('is_published', true)
                ->latest()
                ->paginate(12),
        ]);
    }

    public function brand(Brand $brand): View
    {
        $brand->load([
            'cars' => fn ($query) => $query
                ->where('is_new', true)
                ->where('is_published', true)
                ->latest(),
        ]);

        return view('automoto.brand', $this->sharedData() + [
            'brand' => $brand,
        ]);
    }

    public function car(Car $car): View
    {
        $car->load('brand');

        $relatedCars = Car::query()
            ->with('brand')
            ->where('brand_id', $car->brand_id)
            ->whereKeyNot($car->id)
            ->where('is_published', true)
            ->take(3)
            ->get();

        return view('automoto.car', $this->sharedData() + [
            'car' => $car,
            'relatedCars' => $relatedCars,
        ]);
    }

    public function occasions(): View
    {
        return view('automoto.occasions', $this->sharedData() + [
            'listings' => Listing::query()
                ->with(['car.brand', 'user'])
                ->where('is_active', true)
                ->latest()
                ->paginate(9),
        ]);
    }

    public function storeListing(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'brand_id' => ['required', 'exists:brands,id'],
            'model' => ['required', 'string', 'max:140'],
            'year' => ['required', 'integer', 'between:1990,2100'],
            'km' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'integer', 'min:0'],
            'fuel' => ['required', 'string', 'max:40'],
            'location' => ['required', 'string', 'max:120'],
            'notes' => ['nullable', 'string'],
        ]);

        $car = Car::create([
            'brand_id' => $validated['brand_id'],
            'name' => $validated['model'],
            'slug' => $this->uniqueCarSlug($validated['brand_id'], $validated['model']),
            'year' => $validated['year'],
            'fuel' => $validated['fuel'],
            'price' => $validated['price'],
            'description' => $validated['notes'] ?? 'Annonce occasion en attente de validation.',
            'is_new' => false,
            'is_published' => false,
        ]);

        Listing::create([
            'car_id' => $car->id,
            'user_id' => $request->user()->id,
            'km' => $validated['km'],
            'year' => $validated['year'],
            'price' => $validated['price'],
            'fuel' => $validated['fuel'],
            'notes' => $validated['notes'],
            'location' => $validated['location'],
            'is_active' => false,
        ]);

        return redirect()
            ->route('occasions.index')
            ->with('success', 'Annonce envoyee. Elle sera visible apres validation admin.');
    }

    public function forum(?ForumTopic $topic = null): View
    {
        $topics = ForumTopic::query()
            ->with('user')
            ->withCount('comments')
            ->latest()
            ->paginate(10);

        $selectedTopic = $topic
            ? $topic->load(['user', 'comments.user'])
            : ForumTopic::query()
                ->with(['user', 'comments.user'])
                ->latest()
                ->first();

        return view('automoto.forum', $this->sharedData() + [
            'topics' => $topics,
            'selectedTopic' => $selectedTopic,
        ]);
    }

    public function storeTopic(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:80'],
            'content' => ['required', 'string'],
        ]);

        $topic = ForumTopic::create([
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'category' => $validated['category'],
            'content' => $validated['content'],
        ]);

        return redirect()
            ->route('forum.show', $topic)
            ->with('success', 'Sujet publie avec succes.');
    }

    public function storeComment(Request $request, ForumTopic $topic): RedirectResponse
    {
        $validated = $request->validate([
            'content' => ['required', 'string'],
        ]);

        $topic->comments()->create([
            'user_id' => $request->user()->id,
            'content' => $validated['content'],
        ]);

        $topic->increment('replies');

        return redirect()
            ->route('forum.show', $topic)
            ->with('success', 'Commentaire ajoute.');
    }

    public function compare(): View
    {
        return view('automoto.compare', $this->sharedData() + [
            'carsToCompare' => Car::query()
                ->with('brand')
                ->where('is_new', true)
                ->where('is_published', true)
                ->take(3)
                ->get(),
        ]);
    }

    private function sharedData(): array
    {
        return [
            'brands' => Brand::query()
                ->withCount([
                    'cars' => fn ($query) => $query
                        ->where('is_published', true)
                        ->where('is_new', true),
                ])
                ->where('is_active', true)
                ->orderBy('name')
                ->get(),
        ];
    }

    private function uniqueCarSlug(int $brandId, string $model): string
    {
        $brand = Brand::findOrFail($brandId);
        $baseSlug = Str::slug($brand->name.' '.$model);
        $slug = $baseSlug;
        $counter = 1;

        while (Car::query()->where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
