<?php

namespace App\Http\Controllers;

use App\Models\InvitationDesign;
use App\Modules\Event\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class InvitationBuilderController extends Controller
{
    /**
     * Check if user owns the event
     */
    private function checkOwnership(Event $event)
    {
        if ($event->user_id !== auth()->id()) {
            abort(403, 'Bu etkinliğe erişim yetkiniz yok.');
        }
    }

    /**
     * Builder index - overview and start
     */
    public function index(Request $request, Event $event)
    {
        $this->checkOwnership($event);
        if ($redirect = $this->ensureBuilderAccess($request, $event)) {
            return $redirect;
        }
        
        $design = $event->design ?? new InvitationDesign();
        
        return Inertia::render('Builder/Index', [
            'event' => $event,
            'design' => $design,
            'hasExistingDesign' => $event->design !== null,
        ]);
    }

    /**
     * Step 1: Theme selection
     */
    public function showThemes(Request $request, Event $event)
    {
        $this->checkOwnership($event);
        if ($redirect = $this->ensureBuilderAccess($request, $event)) {
            return $redirect;
        }

        $design = $event->design ?? new InvitationDesign();
        $planSlug = $request->user()?->plan_slug ?? 'temel';
        
        // Determine which categories to show based on event type
        $categorySlugs = match($event->type) {
            'kina' => ['party'], // Only show party category, will filter to henna themes
            'bekarliga-veda' => ['party'], // Only show party category, will filter to bachelor themes
            default => ['romantic', 'elegant', 'modern', 'bold', 'whimsical'], // Wedding/Engagement themes
        };
        
        // Load themes by category
        $categories = \App\Models\ThemeCategory::whereIn('slug', $categorySlugs)
            ->with(['themes' => function($q) use ($event) {
                $q->active()->orderBy('sort_order');
                
                // Filter party themes by subtype
                if ($event->type === 'kina') {
                    $q->where('slug', 'like', 'henna-%');
                } elseif ($event->type === 'bekarliga-veda') {
                    $q->where('slug', 'like', 'bachelor-%');
                }
            }])
            ->orderBy('sort_order')
            ->get();

        return Inertia::render('Builder/SimpleThemes', [
            'event' => $event,
            'design' => $design,
            'categories' => $categories,
            'themes' => InvitationDesign::$themes, // Keep old for compatibility
            'currentTheme' => $design->theme ?? 'modern',
            'currentThemeId' => $design->theme_id,
        ]);
    }

    public function saveTheme(Request $request, Event $event)
    {
        $this->checkOwnership($event);
        if ($redirect = $this->ensureBuilderAccess($request, $event)) {
            return $redirect;
        }
        
        $validated = $request->validate([
            'theme' => 'nullable|string|in:' . implode(',', array_keys(InvitationDesign::$themes)),
            'theme_id' => 'nullable|exists:themes,id',
        ]);
        
        $design = $event->design ?? new InvitationDesign(['event_id' => $event->id]);
        
        // Support both old theme string and new theme_id
        if (!empty($validated['theme_id'])) {
            $design->theme_id = $validated['theme_id'];
        }
        if (!empty($validated['theme'])) {
            $design->theme = $validated['theme'];
        }
        
        $design->save();
        
        return redirect()->route('builder.colors', $event);
    }

    /**
     * Step 2: Colors and fonts
     */
    public function showColors(Request $request, Event $event)
    {
        $this->checkOwnership($event);
        if ($redirect = $this->ensureBuilderAccess($request, $event)) {
            return $redirect;
        }
        
        $design = $event->design ?? new InvitationDesign();
        
        return Inertia::render('Builder/Colors', [
            'event' => $event,
            'design' => $design,
            'palettes' => InvitationDesign::$colorPalettes,
            'fonts' => InvitationDesign::$fonts,
        ]);
    }

    public function saveColors(Request $request, Event $event)
    {
        $this->checkOwnership($event);
        if ($redirect = $this->ensureBuilderAccess($request, $event)) {
            return $redirect;
        }
        
        $validated = $request->validate([
            'primary_color' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'secondary_color' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'background_color' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'font_family' => 'required|string|in:' . implode(',', array_keys(InvitationDesign::$fonts)),
        ]);
        
        $design = $event->design;
        if (!$design) {
            return redirect()->route('builder.themes', $event);
        }
        
        $design->update($validated);
        
        return redirect()->route('builder.components', $event);
    }

    /**
     * Step 3: Components
     */
    public function showComponents(Request $request, Event $event)
    {
        $this->checkOwnership($event);
        if ($redirect = $this->ensureBuilderAccess($request, $event)) {
            return $redirect;
        }
        
        $design = $event->design;
        if (!$design) {
            return redirect()->route('builder.themes', $event);
        }
        
        return Inertia::render('Builder/Components', [
            'event' => $event,
            'design' => $design,
            'defaultComponents' => InvitationDesign::$defaultComponents,
            'activeComponents' => $design->components ?? InvitationDesign::$defaultComponents,
        ]);
    }

    public function saveComponents(Request $request, Event $event)
    {
        $this->checkOwnership($event);
        if ($redirect = $this->ensureBuilderAccess($request, $event)) {
            return $redirect;
        }
        
        $validated = $request->validate([
            'components' => 'required|array',
        ]);
        
        $design = $event->design;
        
        // Update design components
        $components = array_merge($design->components ?? [], $validated['components']);
        $design->components = $components;
        $design->save();

        // SYNC EVENT FLAGS: Update event flags based on specific components
        // distinct logic for flower_order -> show_flower_section
        // gift_section -> show_gift_section
        if (isset($components['flower_order'])) {
            $event->show_flower_section = (bool) $components['flower_order'];
        }
        if (isset($components['gift_section'])) {
            $event->show_gift_section = (bool) $components['gift_section'];
        }
        $event->save();
        
        return redirect()->route('builder.media', $event);
    }



    /**
     * Step 4: Media upload
     */
    public function showMedia(Request $request, Event $event)
    {
        $this->checkOwnership($event);
        if ($redirect = $this->ensureBuilderAccess($request, $event)) {
            return $redirect;
        }
        
        $design = $event->design;
        if (!$design) {
            return redirect()->route('builder.themes', $event);
        }
        
        return Inertia::render('Builder/Media', [
            'event' => $event,
            'design' => $design,
        ]);
    }

    public function saveMedia(Request $request, Event $event)
    {
        $this->checkOwnership($event);
        if ($redirect = $this->ensureBuilderAccess($request, $event)) {
            return $redirect;
        }
        
        $validated = $request->validate([
            'hero_image' => 'nullable|image|max:5120', // 5MB max
            'gallery_images.*' => 'nullable|image|max:5120',
            'background_music' => 'nullable|mimes:mp3,wav,ogg|max:10240', // 10MB max
            'remove_hero' => 'nullable|boolean',
            'remove_music' => 'nullable|boolean',
        ]);
        
        $design = $event->design;
        if (!$design) {
            if ($request->wantsJson()) {
                 return response()->json(['error' => 'Design not found'], 404);
            }
            return redirect()->route('builder.themes', $event);
        }
        
        // Handle hero image
        if ($request->hasFile('hero_image')) {
            // Delete old image if exists
            if ($design->hero_image) {
                Storage::disk('s3')->delete($design->hero_image);
            }
            $design->hero_image = $request->file('hero_image')->store('invitations/' . $event->id, 's3');
        } elseif ($request->input('remove_hero')) {
            if ($design->hero_image) {
                Storage::disk('s3')->delete($design->hero_image);
            }
            $design->hero_image = null;
        }
        
        // Handle gallery images
        if ($request->hasFile('gallery_images')) {
            $gallery = $design->gallery_images ?? [];
            foreach ($request->file('gallery_images') as $image) {
                $gallery[] = $image->store('invitations/' . $event->id . '/gallery', 's3');
            }
            $design->gallery_images = $gallery;
        }
        
        // Handle background music
        if ($request->hasFile('background_music')) {
            if ($design->background_music) {
                Storage::disk('s3')->delete($design->background_music);
            }
            $design->background_music = $request->file('background_music')->store('invitations/' . $event->id, 's3');
        } elseif ($request->input('remove_music')) {
            if ($design->background_music) {
                Storage::disk('s3')->delete($design->background_music);
            }
            $design->background_music = null;
        }
        
        $design->save();
        
        if ($request->wantsJson()) {
            return response()->json([
                'success' => true, 
                'design' => $design,
                'media' => [
                    'hero_image' => $design->hero_image ? Storage::disk('s3')->url($design->hero_image) : null,
                    'gallery_images' => array_map(fn($img) => Storage::disk('s3')->url($img), $design->gallery_images ?? []),
                    'background_music' => $design->background_music ? Storage::disk('s3')->url($design->background_music) : null,
                ]
            ]);
        }
        
        return redirect()->route('builder.preview', $event);
    }

    /**
     * Step 5: Preview
     */
    public function preview(Request $request, Event $event)
    {
        $this->checkOwnership($event);
        if ($redirect = $this->ensureBuilderAccess($request, $event)) {
            return $redirect;
        }
        
        $design = $event->design;
        if (!$design) {
            return redirect()->route('builder.themes', $event);
        }
        
        // Append URLs for S3
        if ($design->hero_image) {
            $design->hero_image_url = Storage::disk('s3')->url($design->hero_image);
        }
        if ($design->gallery_images) {
            $design->gallery_image_urls = array_map(fn($img) => Storage::disk('s3')->url($img), $design->gallery_images);
        }
        if ($design->background_music) {
            $design->background_music_url = Storage::disk('s3')->url($design->background_music);
        }
        
        return Inertia::render('Builder/Preview', [
            'event' => $event->load('guests', 'giftItems'),
            'design' => $design,
        ]);
    }

    /**
     * Finalize the design
     */
    public function finalize(Request $request, Event $event)
    {
        $this->checkOwnership($event);
        if ($redirect = $this->ensureBuilderAccess($request, $event)) {
            return $redirect;
        }
        
        $design = $event->design;
        if (!$design) {
            return redirect()->route('builder.themes', $event);
        }
        
        return redirect()->route('dashboard')->with('success', 'Davetiyeniz başarıyla oluşturuldu!');
    }

    /**
     * Live Design Studio
     */
    public function studio(Request $request, Event $event)
    {
        $this->checkOwnership($event);
        if ($redirect = $this->ensureStudioAccess($request)) {
            return $redirect;
        }
        
        $design = $event->design ?? new InvitationDesign(['event_id' => $event->id, 'components' => InvitationDesign::$defaultComponents]);
        
        // Fetch themes grouped by category for the sidebar
        $categories = \App\Models\ThemeCategory::with(['themes' => function($q) {
                $q->active()->orderBy('sort_order');
            }])
            ->orderBy('sort_order')
            ->get();
            
        // Append URLs for S3
        if ($design->hero_image) {
            $design->hero_image_url = Storage::disk('s3')->url($design->hero_image);
        }
        if ($design->gallery_images) {
            $design->gallery_image_urls = array_map(fn($img) => Storage::disk('s3')->url($img), $design->gallery_images);
        }
        if ($design->background_music) {
            $design->background_music_url = Storage::disk('s3')->url($design->background_music);
        }
            
        return Inertia::render('Builder/Studio', [
            'event' => $event->load('guests', 'giftItems'),
            'design' => $design,
            'categories' => $categories,
            'palettes' => InvitationDesign::$colorPalettes,
            'fonts' => InvitationDesign::$fonts,
            'currentTheme' => $design->themeModel,
        ]);
    }
    
    /**
     * Patch Update Design (Auto-save)
     */
    public function patchDesign(Request $request, Event $event)
    {
        $this->checkOwnership($event);
        if ($redirect = $this->ensureStudioAccess($request)) {
            return $redirect;
        }
        
        $design = $event->design;
        if (!$design) {
            $design = new InvitationDesign(['event_id' => $event->id]);
        }
        
        // Validate and update only passed fields
        $validated = $request->validate([
            'theme_id' => 'nullable|exists:themes,id',
            'primary_color' => 'nullable|string',
            'secondary_color' => 'nullable|string',
            'background_color' => 'nullable|string',
            'font_family' => 'nullable|string',
            'components' => 'nullable|array',
            'custom_css' => 'nullable|string',
        ]);
        
        $design->fill($validated);
        $design->save();

        // SYNC EVENT FLAGS (Studio Patch)
        if (isset($validated['components'])) {
            $components = $validated['components'];
            $eventUpdated = false;
            
            if (isset($components['flower_order'])) {
                $event->show_flower_section = (bool) $components['flower_order'];
                $eventUpdated = true;
            }
            if (isset($components['gift_section'])) {
                $event->show_gift_section = (bool) $components['gift_section'];
                $eventUpdated = true;
            }
            
            if ($eventUpdated) {
                $event->save();
            }
        }
        
        return response()->json(['success' => true, 'design' => $design]);
    }

    /**
     * Delete gallery image
     */
    public function deleteGalleryImage(Request $request, Event $event)
    {
        $this->checkOwnership($event);
        
        $validated = $request->validate([
            'image_path' => 'required|string',
        ]);
        
        $design = $event->design;
        if (!$design || !$design->gallery_images) {
            return response()->json(['success' => false]);
        }
        
        $gallery = $design->gallery_images;
        $index = array_search($validated['image_path'], $gallery);
        
        if ($index !== false) {
            Storage::disk('s3')->delete($gallery[$index]);
            unset($gallery[$index]);
            $design->gallery_images = array_values($gallery);
            $design->save();
        }
        
        return response()->json(['success' => true]);
    }

    private function ensureStudioAccess(Request $request)
    {
        $user = $request->user();
        if (!$user || $user->plan_slug !== 'ozel-tasarim') {
            return redirect()
                ->route('upgrade')
                ->with('error', 'Studio sadece Özel Tasarım paketinde kullanılabilir.');
        }

        return null;
    }

    private function mapThemeSlug(string $themeSlug): ?string
    {
        return match ($themeSlug) {
            'minimalist' => 'minimal',
            'soft-floral' => 'romantic',
            'classic-palace' => 'classic',
            'boho' => 'bohemian',
            default => null,
        };
    }

    private function ensureBuilderAccess(Request $request, Event $event)
    {
        $planSlug = $request->user()?->plan_slug ?? 'temel';
        if ($planSlug === 'temel') {
            return redirect()
                ->route('events.edit', $event)
                ->with('error', 'Bu adım ücretli paketlerde kullanılabilir.');
        }

        return null;
    }
}
