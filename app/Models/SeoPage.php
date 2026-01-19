<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SeoPage extends Model
{
    protected $fillable = [
        'key',
        'name',
        'slug',
        'seo_title',
        'seo_description',
        'seo_keywords',
    ];

    /**
     * Default definitions for landing and theme pages.
     */
    public static function defaults(): array
    {
        return [
            'landing.wedding' => [
                'name' => 'Düğün Davetiyesi Landing',
                'slug' => 'dugun-davetiyesi',
                'seo_title' => 'Düğün Davetiyesi Oluştur - Davetlink',
                'seo_description' => 'Dakikalar içinde modern, mobil uyumlu ve QR kodlu düğün davetiyesi oluşturun. LCV takibi, fotoğraf albümü ve onlarca tema.',
                'seo_keywords' => 'dijital düğün davetiyesi, online davetiye, qr kod davetiye',
            ],
            'landing.engagement' => [
                'name' => 'Nişan Davetiyesi Landing',
                'slug' => 'nisan-davetiyesi',
                'seo_title' => 'Nişan Davetiyesi Oluştur - Davetlink',
                'seo_description' => 'Nişan gününüz için kişiselleştirilebilir dijital davetiyeler. QR kod, konum, LCV takibi ve paylaşım seçenekleri.',
                'seo_keywords' => 'nişan davetiyesi, dijital nişan kartı, online davetiye',
            ],
            'landing.birthday' => [
                'name' => 'Doğum Günü Davetiyesi Landing',
                'slug' => 'dogum-gunu-davetiyesi',
                'seo_title' => 'Doğum Günü Davetiyesi Oluştur - Davetlink',
                'seo_description' => 'Eğlenceli ve renkli doğum günü davetiyeleri. Misafirlerinizi tek tıkla davet edin, LCV yanıtlarını takip edin.',
                'seo_keywords' => 'doğum günü davetiyesi, dijital davetiye, online doğum günü kartı',
            ],
            'landing.circumcision' => [
                'name' => 'Sünnet Davetiyesi Landing',
                'slug' => 'sunnet-davetiyesi',
                'seo_title' => 'Sünnet Düğünü Davetiyesi Oluştur - Davetlink',
                'seo_description' => 'Modern ve geleneksel temalarla sünnet düğünü davetiyeleri. QR kod, konum ve albüm özellikleriyle eksiksiz bir deneyim.',
                'seo_keywords' => 'sünnet davetiyesi, online sünnet kartı, dijital davetiye',
            ],
            'landing.henna' => [
                'name' => 'Kına Davetiyesi Landing',
                'slug' => 'kina-davetiyesi',
                'seo_title' => 'Kına Gecesi Davetiyesi Oluştur - Davetlink',
                'seo_description' => 'Geleneksel ve modern kına gecesi davetiyeleri. Kına temaları, QR kodlu paylaşım ve LCV takibi tek platformda.',
                'seo_keywords' => 'kına davetiyesi, kina gecesi davetiyesi, dijital kına kartı',
            ],
            'landing.bachelor' => [
                'name' => 'Bekarlığa Veda Davetiyesi Landing',
                'slug' => 'bekarliga-veda-davetiyesi',
                'seo_title' => 'Bekarlığa Veda Partisi Davetiyesi Oluştur - Davetlink',
                'seo_description' => 'Parti havasını yansıtan dijital davetiyeler. Neon, tropik ve şık temalarla QR kodlu paylaşım ve katılım takibi.',
                'seo_keywords' => 'bekarlığa veda davetiyesi, bachelor party, dijital davetiye',
            ],
            'designs.list' => [
                'name' => 'Tasarımlar Listesi',
                'slug' => 'tasarimlar',
                'seo_title' => 'Davetiye Tasarımları - Davetlink',
                'seo_description' => 'Düğün, nişan, kına ve bekarlığa veda için onlarca dijital davetiye tasarımını keşfedin. Önizleyin ve hemen kullanın.',
                'seo_keywords' => 'davetiye tasarımları, online davetiye temaları, dijital davetiye',
            ],
            'designs.wedding_engagement' => [
                'name' => 'Nişan & Düğün Temaları',
                'slug' => 'online-nisan-ve-dugun-davetiyeleri',
                'seo_title' => 'Online Nişan ve Düğün Davetiyeleri - Davetlink',
                'seo_description' => 'Nişan ve düğünler için premium dijital davetiye temaları. Klasik, modern, romantik ve boho seçeneklerini inceleyin.',
                'seo_keywords' => 'düğün davetiyesi temaları, nişan davetiyesi, online düğün davetiyesi',
            ],
            'designs.party' => [
                'name' => 'Kına & Bekarlığa Veda Temaları',
                'slug' => 'online-bekarliga-veda-ve-kina-gecesi-davetiyeleri',
                'seo_title' => 'Online Bekarlığa Veda ve Kına Gecesi Davetiyeleri - Davetlink',
                'seo_description' => 'Kına gecesi ve bekarlığa veda partileri için dijital davetiye şablonları. Neon, geleneksel ve lüks temaları keşfedin.',
                'seo_keywords' => 'kına davetiyesi temaları, bekarlığa veda davetiyesi, dijital kına davetiyesi',
            ],
        ];
    }

    /**
     * Ensure defaults are present in the database.
     */
    public static function syncDefaults(): void
    {
        foreach (self::defaults() as $key => $data) {
            self::firstOrCreate(['key' => $key], $data);
        }

        self::clearCache();
    }

    /**
     * Get SEO data for a given key with defaults if missing.
     */
    public static function forKey(string $key): self
    {
        $page = self::where('key', $key)->first();

        if ($page) {
            return $page;
        }

        $default = self::defaults()[$key] ?? null;

        return new self(array_merge(['key' => $key], $default ?? []));
    }

    /**
     * Map of pages for frontend usage (links + meta).
     */
    public static function mapForFrontend(): array
    {
        if (!Schema::hasTable('seo_pages')) {
            return [];
        }

        return Cache::remember('seo_pages_map', 300, function () {
            return self::query()
                ->select('key', 'name', 'slug', 'seo_title', 'seo_description', 'seo_keywords')
                ->get()
                ->mapWithKeys(fn ($page) => [
                    $page->key => [
                        'name' => $page->name,
                        'slug' => $page->slug,
                        'title' => $page->seo_title,
                        'description' => $page->seo_description,
                        'keywords' => $page->seo_keywords,
                    ],
                ])
                ->toArray();
        });
    }

    /**
     * Clear the cached frontend map.
     */
    public static function clearCache(): void
    {
        Cache::forget('seo_pages_map');
    }
}
