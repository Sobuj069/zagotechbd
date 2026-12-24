<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Driver;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DriverController extends Controller
{
    public function index(Request $request): View
    {
        $query = Driver::query()->active()->with(['brand', 'category'])->orderBy('sort_order')->latest();

        $search = trim((string) $request->query('q', ''));
        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('model_number', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $brandSlug = trim((string) $request->query('brand', ''));
        if ($brandSlug !== '') {
            $query->whereHas('brand', fn ($q) => $q->where('slug', $brandSlug));
        }

        $drivers = $query->paginate(20)->withQueryString();
        $brands = Brand::query()->active()->orderBy('name')->get();

        return view('storefront.drivers', [
            'drivers' => $drivers,
            'brands' => $brands,
            'search' => $search,
            'brandSlug' => $brandSlug,
        ]);
    }

    public function download(Driver $driver): StreamedResponse|RedirectResponse
    {
        abort_unless($driver->is_active, 404);

        $driver->increment('download_count');

        if ($driver->file_path && Storage::disk('public')->exists($driver->file_path)) {
            return Storage::disk('public')->download($driver->file_path);
        }

        if ($driver->external_url) {
            return redirect()->away($driver->external_url);
        }

        return back()->with('error', 'Driver file is currently unavailable.');
    }
}
