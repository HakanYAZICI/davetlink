<?php

namespace App\Services;

use App\Modules\Event\Models\Event;
use Illuminate\Support\Facades\Storage;

class OgImageService
{
    protected const IMAGE_WIDTH = 1200;
    protected const IMAGE_HEIGHT = 630;
    protected const STORAGE_PATH = 'og-images';

    /**
     * Generate OG image for an event
     */
    public function generateForEvent(Event $event): string
    {
        // Check if image exists and event data hasn't changed
        if ($this->shouldUseExisting($event)) {
            return $this->getPublicUrl($event->og_image_path);
        }

        // Create image using GD
        $image = imagecreatetruecolor(self::IMAGE_WIDTH, self::IMAGE_HEIGHT);
        
        // Add gradient background based on event type
        $this->addBackground($image, $event->type);
        
        // Add event details
        $this->addEventType($image, $event->type);
        $this->addTitle($image, $event->title);
        $this->addDate($image, $event);
        $this->addBranding($image);
        
        // Save image
        $filename = $this->generateFilename($event);
        $path = self::STORAGE_PATH . '/' . $filename;
        
        // Ensure directory exists
        $fullPath = storage_path('app/public/' . self::STORAGE_PATH);
        if (!file_exists($fullPath)) {
            mkdir($fullPath, 0755, true);
        }
        
        // Save as PNG
        $savePath = storage_path('app/public/' . $path);
        imagepng($image, $savePath, 9);
        imagedestroy($image);
        
        // Update event record
        $event->update(['og_image_path' => $path]);
        
        return $this->getPublicUrl($path);
    }

    /**
     * Check if existing image should be used
     */
    protected function shouldUseExisting(Event $event): bool
    {
        if (!$event->og_image_path) {
            return false;
        }

        if (!Storage::disk('public')->exists($event->og_image_path)) {
            return false;
        }

        return true;
    }

    /**
     * Add gradient background
     */
    protected function addBackground($image, string $eventType): void
    {
        // Color schemes for different event types (RGB)
        $colors = [
            'dugun' => ['start' => [253, 244, 245], 'end' => [232, 213, 215]], // Soft pink/cream
            'nisan' => ['start' => [255, 245, 247], 'end' => [229, 212, 232]], // Light purple/pink
            'sunnet' => ['start' => [240, 249, 255], 'end' => [219, 234, 254]], // Light blue
            'dogum_gunu' => ['start' => [255, 251, 235], 'end' => [254, 243, 199]], // Light yellow
            'kina' => ['start' => [254, 242, 242], 'end' => [254, 202, 202]], // Warm red/pink
            'bekarliga_veda' => ['start' => [245, 243, 255], 'end' => [237, 233, 254]], // Lavender
        ];

        $colorScheme = $colors[$eventType] ?? ['start' => [248, 250, 252], 'end' => [226, 232, 240]];
        
        // Create vertical gradient
        for ($y = 0; $y < self::IMAGE_HEIGHT; $y++) {
            $ratio = $y / self::IMAGE_HEIGHT;
            
            $r = (int)($colorScheme['start'][0] + ($colorScheme['end'][0] - $colorScheme['start'][0]) * $ratio);
            $g = (int)($colorScheme['start'][1] + ($colorScheme['end'][1] - $colorScheme['start'][1]) * $ratio);
            $b = (int)($colorScheme['start'][2] + ($colorScheme['end'][2] - $colorScheme['start'][2]) * $ratio);
            
            $color = imagecolorallocate($image, $r, $g, $b);
            imagefilledrectangle($image, 0, $y, self::IMAGE_WIDTH, $y, $color);
        }
    }

    /**
     * Add event type label
     */
    protected function addEventType($image, string $eventType): void
    {
        $labels = [
            'dugun' => 'DÜĞÜN DAVETİYESİ',
            'nisan' => 'NİŞAN DAVETİYESİ',
            'sunnet' => 'SÜNNET DAVETİYESİ',
            'dogum_gunu' => 'DOĞUM GÜNÜ DAVETİYESİ',
            'kina' => 'KINA GECESİ DAVETİYESİ',
            'bekarliga_veda' => 'BEKARLIĞA VEDA DAVETİYESİ',
        ];

        $label = $labels[$eventType] ?? 'DAVETİYE';
        
        // Gray color for label
        $textColor = imagecolorallocate($image, 100, 116, 139); // #64748b
        
        $this->drawCenteredText($image, $label, 28, 120, $textColor);
    }

    /**
     * Add event title
     */
    protected function addTitle($image, string $title): void
    {
        // Wrap long titles
        $wrappedTitle = $this->wrapText($title, 30);
        $lines = explode("\n", $wrappedTitle);
        
        // Dark slate color for title
        $textColor = imagecolorallocate($image, 30, 41, 59); // #1e293b
        
        // Calculate starting Y position (centered around 300)
        $lineHeight = 85;
        $totalHeight = count($lines) * $lineHeight;
        $startY = 300 - ($totalHeight / 2) + ($lineHeight / 2);
        
        foreach ($lines as $index => $line) {
            $y = (int)($startY + ($index * $lineHeight));
            $this->drawCenteredText($image, $line, 64, $y, $textColor);
        }
    }

    /**
     * Add event date
     */
    protected function addDate($image, Event $event): void
    {
        $formattedDate = $this->formatDate($event->date);
        $formattedTime = $this->formatTime($event->time);
        
        // Medium slate color for date
        $textColor = imagecolorallocate($image, 71, 85, 105); // #475569
        
        $this->drawCenteredText($image, $formattedDate, 32, 480, $textColor);
        $this->drawCenteredText($image, "Saat " . $formattedTime, 28, 525, $textColor);
    }

    /**
     * Add branding
     */
    protected function addBranding($image): void
    {
        // Light slate color for branding
        $textColor = imagecolorallocate($image, 148, 163, 184); // #94a3b8
        
        $this->drawCenteredText($image, 'davetlink.tr', 20, 580, $textColor);
    }

    /**
     * Draw centered text
     */
    protected function drawCenteredText($image, string $text, int $fontSize, int $y, $color): void
    {
        // Use built-in font for now (we'll add TTF support later if needed)
        $font = 5; // Built-in large font
        
        // For built-in fonts, calculate width manually
        $textWidth = imagefontwidth($font) * strlen($text);
        $x = (self::IMAGE_WIDTH - $textWidth) / 2;
        
        imagestring($image, $font, (int)$x, $y - 10, $text, $color);
    }

    /**
     * Format date in Turkish
     */
    protected function formatDate($date): string
    {
        $d = new \DateTime($date);
        $months = ['Ocak', 'Subat', 'Mart', 'Nisan', 'Mayis', 'Haziran', 
                   'Temmuz', 'Agustos', 'Eylul', 'Ekim', 'Kasim', 'Aralik'];
        $days = ['Pazar', 'Pazartesi', 'Sali', 'Carsamba', 'Persembe', 'Cuma', 'Cumartesi'];
        
        return sprintf('%d %s %d, %s', 
            $d->format('d'),
            $months[(int)$d->format('n') - 1],
            $d->format('Y'),
            $days[(int)$d->format('w')]
        );
    }

    /**
     * Format time
     */
    protected function formatTime($time): string
    {
        if (is_string($time) && strpos($time, 'T') !== false) {
            return substr(explode('T', $time)[1], 0, 5);
        }
        
        if ($time instanceof \DateTime) {
            return $time->format('H:i');
        }
        
        return substr((string)$time, 0, 5);
    }

    /**
     * Wrap text to multiple lines
     */
    protected function wrapText(string $text, int $maxLength): string
    {
        if (mb_strlen($text) <= $maxLength) {
            return $text;
        }

        $words = explode(' ', $text);
        $lines = [];
        $currentLine = '';

        foreach ($words as $word) {
            if (mb_strlen($currentLine . ' ' . $word) <= $maxLength) {
                $currentLine .= ($currentLine ? ' ' : '') . $word;
            } else {
                if ($currentLine) {
                    $lines[] = $currentLine;
                }
                $currentLine = $word;
            }
        }

        if ($currentLine) {
            $lines[] = $currentLine;
        }

        // Limit to 2 lines for title
        return implode("\n", array_slice($lines, 0, 2));
    }

    /**
     * Generate filename for event
     */
    protected function generateFilename(Event $event): string
    {
        return sprintf('event-%d-%s.png', $event->id, md5($event->updated_at));
    }

    /**
     * Get public URL for image
     */
    protected function getPublicUrl(string $path): string
    {
        return asset('storage/' . $path);
    }

    /**
     * Delete OG image for event
     */
    public function deleteForEvent(Event $event): void
    {
        if ($event->og_image_path && Storage::disk('public')->exists($event->og_image_path)) {
            Storage::disk('public')->delete($event->og_image_path);
            $event->update(['og_image_path' => null]);
        }
    }
}
