<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gallery;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function deleteGallery($id)
{
    $image = Gallery::findOrFail($id);

    // Delete image file from storage
    Storage::disk('public')->delete($image->image);

    // Delete DB record
    $image->delete();

    return back()->with('success', 'Image deleted successfully');
}
    public function index()
    {
        return view('admin.dashboard');
    }

    public function uploadBanner(Request $request)
    {
        $request->validate([
            'banner' => 'required|image|max:2048'
        ]);

        $request->file('banner')->storeAs(
            'banner',
            'banner.jpg',
            'public'
        );

        return back()->with('success', 'Banner uploaded');
    }

    public function uploadGallery(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:2048'
        ]);

        $path = $request->file('image')->store('gallery', 'public');

        Gallery::create([
            'image' => $path
        ]);

        return back()->with('success', 'Gallery image uploaded');
    }
}
