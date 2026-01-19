<?php

namespace App\Modules\Event\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PhotoController extends Controller
{
    public function index()
    {
        $event = auth()->user()->events()->firstOrFail();
        
        $photos = $event->photos()->latest()->get()->map(function($photo) {
            $photo->url = \Illuminate\Support\Facades\Storage::disk('s3')->url($photo->path);
            return $photo;
        });
        
        return \Inertia\Inertia::render('Album/Index', [
            'event' => $event,
            'photos' => $photos,
        ]);
    }

    public function store(Request $request)
    {
        $event = auth()->user()->events()->firstOrFail();

        $request->validate([
            'photo' => 'required|image|max:10240', // 10MB max
            'caption' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('photos', 's3');

            $event->photos()->create([
                'user_id' => auth()->id(),
                'path' => $path,
                'caption' => $request->input('caption'),
                'is_approved' => true,
            ]);
        }

        return redirect()->back()->with('success', 'Fotoğraf yüklendi.');
    }

    public function destroy($id)
    {
        $photo = \App\Modules\Event\Models\Photo::findOrFail($id);
        
        if ($photo->event->user_id !== auth()->id()) {
            abort(403);
        }

        // storage delete logic here (omitted for MVP speed)
        $photo->delete();

        return redirect()->back()->with('success', 'Fotoğraf silindi.');
    }

    /**
     * Public album index for guests
     */
    public function publicIndex($slug)
    {
        $event = \App\Modules\Event\Models\Event::where('slug', $slug)->firstOrFail();
        
        $photos = $event->photos()->where('is_approved', true)->latest()->get()->map(function($photo) {
            $photo->url = \Illuminate\Support\Facades\Storage::disk('s3')->url($photo->path);
            return $photo;
        });
        
        return \Inertia\Inertia::render('Album/Public', [
            'event' => $event,
            'photos' => $photos,
        ]);
    }

    /**
     * Public photo upload for guests
     */
    public function publicStore(Request $request, $slug)
    {
        $event = \App\Modules\Event\Models\Event::where('slug', $slug)->firstOrFail();

        $request->validate([
            'photo' => 'required|image|max:10240',
            'guest_name' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('photos', 's3');

            $event->photos()->create([
                'user_id' => null,
                'path' => $path,
                'caption' => $request->input('guest_name'),
                'is_approved' => false, // Requires host approval
            ]);
        }

        return redirect()->back()->with('success', 'Fotoğraf gönderildi, host onayından sonra görünecek.');
    }
}
