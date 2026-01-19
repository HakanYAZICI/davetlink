<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('seo_pages', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('seo_title');
            $table->text('seo_description')->nullable();
            $table->string('seo_keywords')->nullable();
            $table->timestamps();
        });

        $now = now();

        $pages = [
            [
                'key' => 'landing.wedding',
                'name' => 'Düğün Davetiyesi Landing',
                'slug' => 'dugun-davetiyesi',
                'seo_title' => 'Düğün Davetiyesi Oluştur - Davetlink',
                'seo_description' => 'Dakikalar içinde modern, mobil uyumlu ve QR kodlu düğün davetiyesi oluşturun. LCV takibi, fotoğraf albümü ve onlarca tema.',
                'seo_keywords' => 'dijital düğün davetiyesi, online davetiye, qr kod davetiye',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key' => 'landing.engagement',
                'name' => 'Nişan Davetiyesi Landing',
                'slug' => 'nisan-davetiyesi',
                'seo_title' => 'Nişan Davetiyesi Oluştur - Davetlink',
                'seo_description' => 'Nişan gününüz için kişiselleştirilebilir dijital davetiyeler. QR kod, konum, LCV takibi ve paylaşım seçenekleri.',
                'seo_keywords' => 'nişan davetiyesi, dijital nişan kartı, online davetiye',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key' => 'landing.birthday',
                'name' => 'Doğum Günü Davetiyesi Landing',
                'slug' => 'dogum-gunu-davetiyesi',
                'seo_title' => 'Doğum Günü Davetiyesi Oluştur - Davetlink',
                'seo_description' => 'Eğlenceli ve renkli doğum günü davetiyeleri. Misafirlerinizi tek tıkla davet edin, LCV yanıtlarını takip edin.',
                'seo_keywords' => 'doğum günü davetiyesi, dijital davetiye, online doğum günü kartı',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key' => 'landing.circumcision',
                'name' => 'Sünnet Davetiyesi Landing',
                'slug' => 'sunnet-davetiyesi',
                'seo_title' => 'Sünnet Düğünü Davetiyesi Oluştur - Davetlink',
                'seo_description' => 'Modern ve geleneksel temalarla sünnet düğünü davetiyeleri. QR kod, konum ve albüm özellikleriyle eksiksiz bir deneyim.',
                'seo_keywords' => 'sünnet davetiyesi, online sünnet kartı, dijital davetiye',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key' => 'landing.henna',
                'name' => 'Kına Davetiyesi Landing',
                'slug' => 'kina-davetiyesi',
                'seo_title' => 'Kına Gecesi Davetiyesi Oluştur - Davetlink',
                'seo_description' => 'Geleneksel ve modern kına gecesi davetiyeleri. Kına temaları, QR kodlu paylaşım ve LCV takibi tek platformda.',
                'seo_keywords' => 'kına davetiyesi, kina gecesi davetiyesi, dijital kına kartı',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key' => 'landing.bachelor',
                'name' => 'Bekarlığa Veda Davetiyesi Landing',
                'slug' => 'bekarliga-veda-davetiyesi',
                'seo_title' => 'Bekarlığa Veda Partisi Davetiyesi Oluştur - Davetlink',
                'seo_description' => 'Parti havasını yansıtan dijital davetiyeler. Neon, tropik ve şık temalarla QR kodlu paylaşım ve katılım takibi.',
                'seo_keywords' => 'bekarlığa veda davetiyesi, bachelor party, dijital davetiye',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key' => 'designs.list',
                'name' => 'Tasarımlar Listesi',
                'slug' => 'tasarimlar',
                'seo_title' => 'Davetiye Tasarımları - Davetlink',
                'seo_description' => 'Düğün, nişan, kına ve bekarlığa veda için onlarca dijital davetiye tasarımını keşfedin. Önizleyin ve hemen kullanın.',
                'seo_keywords' => 'davetiye tasarımları, online davetiye temaları, dijital davetiye',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key' => 'designs.wedding_engagement',
                'name' => 'Nişan & Düğün Temaları',
                'slug' => 'online-nisan-ve-dugun-davetiyeleri',
                'seo_title' => 'Online Nişan ve Düğün Davetiyeleri - Davetlink',
                'seo_description' => 'Nişan ve düğünler için premium dijital davetiye temaları. Klasik, modern, romantik ve boho seçeneklerini inceleyin.',
                'seo_keywords' => 'düğün davetiyesi temaları, nişan davetiyesi, online düğün davetiyesi',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key' => 'designs.party',
                'name' => 'Kına & Bekarlığa Veda Temaları',
                'slug' => 'online-bekarliga-veda-ve-kina-gecesi-davetiyeleri',
                'seo_title' => 'Online Bekarlığa Veda ve Kına Gecesi Davetiyeleri - Davetlink',
                'seo_description' => 'Kına gecesi ve bekarlığa veda partileri için dijital davetiye şablonları. Neon, geleneksel ve lüks temaları keşfedin.',
                'seo_keywords' => 'kına davetiyesi temaları, bekarlığa veda davetiyesi, dijital kına davetiyesi',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('seo_pages')->insert($pages);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seo_pages');
    }
};
