<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CarController extends Controller
{
    /**
     * Index - daftar mobil
     */
    public function index(Request $request)
    {
        $q = $request->query('q');
        $query = Car::query();

        if ($q) {
            $query->where(function ($b) use ($q) {
                $b->where('title', 'like', "%{$q}%")
                  ->orWhere('description', 'like', "%{$q}%")
                  ->orWhere('brand', 'like', "%{$q}%");
            });
        }

        // IMPORTANT: include primaryImage so safeImageUrl can prefer it
        $cars = $query->with(['images', 'primaryImage'])->orderByDesc('created_at')->paginate(12);

        // server-side safe image URL (data-URI fallback)
        $cars->getCollection()->transform(function ($car) {
            $car->thumb_url = $this->safeImageUrl($car);
            return $car;
        });

        return view('cars.index', compact('cars'));
    }

    /**
     * Show form untuk menambah mobil (admin).
     */
    public function create()
    {
        return view('cars.create');
    }

    /**
     * Store mobil baru (admin) — handle upload gambar multipel.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'brand' => 'nullable|string|max:100',
            'model' => 'nullable|string|max:100',
            'year' => 'nullable|digits:4',
            'mileage' => 'nullable|numeric',
            'color' => 'nullable|string|max:50',
            'status' => ['nullable', Rule::in(['available','sold'])],
            'images.*' => 'nullable|image|max:3072', // max 3MB each
        ]);

        // attach current user as owner if logged in
        if (auth()->check()) {
            $data['user_id'] = auth()->id();
        }

        $car = Car::create($data);

        // handle multiple images: the first uploaded becomes primary
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $file) {
                $path = $file->store('cars', 'public'); // storage/app/public/cars/...
                Image::create([
                    'car_id' => $car->id,
                    'filename' => $path,
                    'is_primary' => ($index === 0) ? true : false,
                ]);
            }
        }

        return redirect()->route('cars.show', $car)->with('success', 'Mobil berhasil dibuat.');
    }

    /**
     * Tampilkan detail mobil
     */
    public function show(Car $car)
    {
        // load both images & primaryImage (if any) and owner
        $car->loadMissing(['images', 'primaryImage', 'user']);

        // compute safe image urls (server side) with cache-busting
        $car->main_image_url = $this->safeImageUrl($car);

        // thumbs array of urls (only existing files) with cache-bust
        $car->thumbs = $car->images->map(function ($img) use ($car) {
            if ($img && $img->filename && Storage::disk('public')->exists($img->filename)) {
                $ts = $img->updated_at ? strtotime($img->updated_at) : ($car->updated_at ? strtotime($car->updated_at) : time());
                return Storage::url($img->filename) . '?v=' . $ts;
            }
            return null;
        })->filter()->values()->all();

        return view('cars.show', compact('car'));
    }

    /**
     * Edit (tampil form) admin
     */
    public function edit(Car $car)
    {
        return view('cars.edit', compact('car'));
    }

    /**
     * Update mobil (admin)
     *
     * - if the request contains 'make_primary' = 1 then newly uploaded images will be set primary.
     * - alternatively a future UI may send 'primary_image_id' to choose an existing one.
     */
    public function update(Request $request, Car $car)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'brand' => 'nullable|string|max:100',
            'model' => 'nullable|string|max:100',
            'year' => 'nullable|digits:4',
            'mileage' => 'nullable|numeric',
            'color' => 'nullable|string|max:50',
            'status' => ['nullable', Rule::in(['available','sold'])],
            'images.*' => 'nullable|image|max:3072',
            // optional: primary selector (id) or flag
            'primary_image_id' => 'nullable|integer|exists:images,id',
            'make_primary' => 'nullable|in:1,0',
        ]);

        $car->update($data);

        // If primary_image_id provided -> set that image as primary
        if (!empty($data['primary_image_id'])) {
            // unset current primary
            $car->images()->where('is_primary', true)->update(['is_primary' => false]);
            // set provided id true
            $car->images()->where('id', $data['primary_image_id'])->update(['is_primary' => true]);
        }

        // Handle new uploads
        if ($request->hasFile('images')) {
            $makePrimary = $request->input('make_primary') == '1';
            $createdImageIds = [];

            foreach ($request->file('images') as $file) {
                $path = $file->store('cars', 'public');
                $img = $car->images()->create(['filename' => $path, 'is_primary' => false]);
                $createdImageIds[] = $img->id;
            }

            // If form asked to make new uploads primary, set the last uploaded (or first) as primary
            if ($makePrimary && count($createdImageIds) > 0) {
                // unset current primary
                $car->images()->where('is_primary', true)->update(['is_primary' => false]);

                // mark the *first* created as primary (or choose last)
                $car->images()->whereIn('id', $createdImageIds)->orderBy('id', 'asc')->limit(1)->update(['is_primary' => true]);
            }
        }

        return redirect()->route('cars.show', $car)->with('success', 'Mobil berhasil diperbarui.');
    }

    /**
     * Hapus mobil (admin)
     */
    public function destroy(Car $car)
    {
        // hapus file gambar dari storage
        foreach ($car->images as $img) {
            if ($img->filename && Storage::disk('public')->exists($img->filename)) {
                Storage::disk('public')->delete($img->filename);
            }
        }
        $car->delete();
        return redirect()->route('cars.index')->with('success', 'Mobil dihapus.');
    }

  /**
     * Helper: bangun URL gambar aman atau fallback data-URI SVG
     * + tambahkan cache-busting berdasarkan updated_at
     */
    protected function safeImageUrl(Car $car): string
    {
        // prefer explicit primaryImage relation (if loaded)
        $img = null;

        if ($car->relationLoaded('primaryImage') && $car->primaryImage) {
            $img = $car->primaryImage;
        } elseif ($car->relationLoaded('images') && $car->images->count()) {
            $img = $car->images->first();
        } else {
            $img = $car->primaryImage ?? ($car->images()->first() ?? null);
        }

        if ($img && !empty($img->filename) && Storage::disk('public')->exists($img->filename)) {
            $ts = $img->updated_at ? strtotime($img->updated_at) : ($car->updated_at ? strtotime($car->updated_at) : time());
            return Storage::url($img->filename) . '?v=' . $ts;
        }

        // fallback data-URI SVG (lightweight and guaranteed)
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="800" height="480" viewBox="0 0 800 480"><rect width="100%" height="100%" fill="#f3f4f6"/><text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="#9ca3af" font-family="Arial, Helvetica, sans-serif" font-size="20">No image</text></svg>';
        return 'data:image/svg+xml;utf8,' . rawurlencode($svg);
    }
}