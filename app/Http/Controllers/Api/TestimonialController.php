<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Support\ActivityNotifier;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index(Request $request)
    {
        $query = Testimonial::query()->with('project:id,title,slug');

        if ($search = $request->query('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('client_name', 'like', "%{$search}%")
                    ->orWhere('client_role', 'like', "%{$search}%")
                    ->orWhere('quote', 'like', "%{$search}%");
            });
        }

        if ($request->has('approved')) {
            $query->where('is_approved', $request->query('approved') === 'true');
        }

        $testimonials = $query->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        return response()->json($testimonials);
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        $testimonial = Testimonial::create($validated);
        ActivityNotifier::notify("📦 {$request->user()->email} created a new Testimonial from \"{$testimonial->client_name}\"");

        return response()->json($testimonial, 201);
    }

    public function show(Testimonial $testimonial)
    {
        return response()->json($testimonial->load('project:id,title,slug'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $validated = $request->validate($this->rules());

        $testimonial->update($validated);

        return response()->json($testimonial);
    }

    private function rules(): array
    {
        return [
            'client_name' => 'required|string|max:255',
            'client_role' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'project_id' => 'nullable|uuid|exists:projects,id',
            'quote' => 'required|string|max:600',
            'client_image_url' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:120',
            'country' => 'nullable|string|max:8',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'rating' => 'nullable|integer|min:1|max:5',
            'delay' => 'nullable|integer',
            'is_approved' => 'boolean',
        ];
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();

        return response()->json(['message' => 'Testimonial deleted successfully.']);
    }
}
