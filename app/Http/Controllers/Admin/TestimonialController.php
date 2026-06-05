<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    /**
     * Show all testimonials
     */
    public function index()
    {
        $testimonials = Testimonial::latest()->get();

        return view('admin.projects.testimonials.index', compact('testimonials'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        $testimonials = Testimonial::all();
        return view('admin.projects.testimonials.create', compact('testimonials'));
    }

    /**
     * Store testimonial
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        $testimonial = new Testimonial();

        $testimonial->name = $request->name;
        $testimonial->role = $request->role;
        $testimonial->message = $request->message;
        $testimonial->is_visible = $request->has('is_visible') ? 1 : 0;

        $testimonial->save();

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimonial created successfully');
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $testimonial = Testimonial::findOrFail($id);

        return view('admin.projects.testimonials.edit', compact('testimonial'));
    }

    /**
     * Update testimonial
     */
    public function update(Request $request, $id)
    {
        $testimonial = Testimonial::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        $testimonial->name = $request->name;
        $testimonial->role = $request->role;
        $testimonial->message = $request->message;
        $testimonial->is_visible = $request->has('is_visible') ? 1 : 0;

        $testimonial->save();

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimonial updated successfully');
    }

    /**
     * Delete testimonial
     */
   public function destroy($id)
{
    $testimonial = Testimonial::findOrFail($id);
    
    // forceDelete() record ko database se hamesha ke liye hata dega
    $testimonial->forceDelete();

    return redirect()->route('admin.testimonials.index')
        ->with('success', 'Testimonial permanently deleted.');
}
}