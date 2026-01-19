<script setup>
import { Head } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
</script>

<template>
    <Head title="Kullanım Koşulları - DavetLink" />

    <PublicLayout>
        <div class="py-20 bg-gradient-to-b from-rose-50 to-white">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <h1 class="text-4xl font-bold text-center mb-4 text-gray-900">Kullanım Koşulları</h1>
                <p class="text-center text-gray-600 mb-12">Son güncelleme: 31 Aralık 2024</p>

                <div class="bg-white rounded-2xl shadow-lg p-8 md:p-12 space-y-8">
                    
                    <section>
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">1. Genel Hükümler</h2>
                        <p class="text-gray-700 leading-relaxed mb-4">
                            DavetLink platformunu kullanarak aşağıdaki kullanım koşullarını kabul etmiş sayılırsınız. 
                            Bu koşulları kabul etmiyorsanız lütfen platformu kullanmayınız.
                        </p>
                        <p class="text-gray-700">
                            DavetLink, dijital davetiye oluşturma ve yönetme hizmeti sunan bir platformdur.
                        </p>
                    </section>

                    <section>
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">2. Hizmet Kapsamı</h2>
                        <ul class="list-disc list-inside text-gray-700 space-y-2">
                            <li>Dijital davetiye oluşturma ve özelleştirme</li>
                            <li>RSVP (davetli yanıtı) toplama ve yönetimi</li>
                            <li>Fotoğraf albümü paylaşımı</li>
                            <li>Hediye listesi ve çiçek siparişi modülleri</li>
                            <li>Etkinlik analitikleri (seçili paketlerde)</li>
                            <li>Özel tasarım hizmeti (özel tasarım paketinde)</li>
                        </ul>
                    </section>

                    <section>
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">3. Üyelik ve Hesap</h2>
                        <div class="space-y-3 text-gray-700">
                            <p><strong>3.1.</strong> Platformu kullanabilmek için hesap oluşturmanız gerekmektedir.</p>
                            <p><strong>3.2.</strong> Hesap oluştururken verdiğiniz bilgilerin doğru ve güncel olması zorunludur.</p>
                            <p><strong>3.3.</strong> Hesap güvenliğinden siz sorumlusunuz. Şifrenizi kimseyle paylaşmayınız.</p>
                            <p><strong>3.4.</strong> 18 yaş altı kullanıcılar veli/vasi izni ile hizmeti kullanabilir.</p>
                            <p><strong>3.5.</strong> Bir kişiye bir hesap açma hakkı verilir. Birden fazla hesap açılamaz.</p>
                        </div>
                    </section>

                    <section>
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">4. Kullanıcı Yükümlülükleri</h2>
                        <p class="text-gray-700 mb-3">Kullanıcılar aşağıdaki durumlarda bulunmamayı kabul eder:</p>
                        <ul class="list-disc list-inside text-gray-700 space-y-2">
                            <li>Yasalara aykırı içerik yayınlama</li>
                            <li>Başkalarının fikri mülkiyet haklarını ihlal etme</li>
                            <li>Spam, reklam veya istenmeyen içerik gönderme</li>
                            <li>Platform güvenliğini tehlikeye atma</li>
                            <li>Sahte veya yanıltıcı bilgi paylaşma</li>
                            <li>Başkalarının hesaplarına yetkisiz erişim</li>
                        </ul>
                    </section>

                    <section>
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">5. Fikri Mülkiyet Hakları</h2>
                        <div class="space-y-3 text-gray-700">
                            <p><strong>5.1.</strong> Platform ve içeriği (tasarımlar, logolar, metin) DavetLink'in mülkiyetindedir.</p>
                            <p><strong>5.2.</strong> Kullanıcılar yükledikleri içerik (fotoğraf, metin) üzerinde mülkiyet haklarını korurlar.</p>
                            <p><strong>5.3.</strong> Yüklenen içeriğin platform üzerinde görüntülenmesi için DavetLink'e lisans verilmiş sayılır.</p>
                            <p><strong>5.4.</strong> Platform içeriğinin izinsiz kopyalanması, dağıtılması yasaktır.</p>
                        </div>
                    </section>

                    <section>
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">6. Paketler ve Ödeme</h2>
                        <div class="space-y-3 text-gray-700">
                            <p><strong>6.1.</strong> Hizmetlerimiz farklı paket seçenekleriyle sunulmaktadır.</p>
                            <p><strong>6.2.</strong> Paket fiyatları ve özellikleri web sitesinde belirtilmiştir.</p>
                            <p><strong>6.3.</strong> Ödemeler kredi kartı veya havale/EFT ile yapılabilir.</p>
                            <p><strong>6.4.</strong> Fiyatlar değiştirilebilir, ancak satın alımlar eski fiyattan geçerlidir.</p>
                            <p><strong>6.5.</strong> İptal ve iade koşulları ayrı bir politikada belirtilmiştir.</p>
                        </div>
                    </section>

                    <section>
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">7. Özel Tasarım Paketi</h2>
                        <div class="bg-amber-50 border-l-4 border-amber-500 p-4">
                            <p class="text-amber-900 mb-2"><strong>Özel tasarım paketi hizmet içeriklidir:</strong></p>
                            <ul class="list-disc list-inside text-amber-800 space-y-1">
                                <li>Tasarım çalışması başladıktan sonra iptal edilemez</li>
                                <li>İlk tasarım sunumu sonrası revizyon hakkı vardır</li>
                                <li>Teslim süresi 7-14 iş günüdür</li>
                                <li>Tasarım üzerinde mülkiyet hakları müşteriye aittir</li>
                            </ul>
                        </div>
                    </section>

                    <section>
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">8. Hizmet Kesintileri</h2>
                        <p class="text-gray-700">
                            DavetLink, bakım, güncelleme veya teknik sorunlar nedeniyle hizmeti geçici olarak durdurma hakkını saklı tutar. 
                            Bu durumlardan kaynaklanan zararlardan sorumlu değildir.
                        </p>
                    </section>

                    <section>
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">9. Hesap İptali</h2>
                        <p class="text-gray-700 mb-3">DavetLink aşağıdaki durumlarda hesabınızı askıya alabilir veya iptal edebilir:</p>
                        <ul class="list-disc list-inside text-gray-700 space-y-2">
                            <li>Kullanım koşullarının ihlali</li>
                            <li>Yasadışı faaliyet tespit</li>
                            <li>Uzun süreli pasif hesap (2 yıl+)</li>
                            <li>Güvenlik riski oluşturma</li>
                        </ul>
                    </section>

                    <section>
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">10. Sorumluluk Sınırlaması</h2>
                        <ul class="list-disc list-inside text-gray-700 space-y-2">
                            <li>Platform "olduğu gibi" sunulmaktadır</li>
                            <li>Hizmet kesintilerinden dolayı dolaylı zararlar tazmin edilmez</li>
                            <li>Kullanıcı içeriklerinden DavetLink sorumlu değildir</li>
                            <li>Üçüncü taraf servislerin (PayTR, NetGSM) hatalarından sorumlu değiliz</li>
                        </ul>
                    </section>

                    <section>
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">11. Değişiklikler</h2>
                        <p class="text-gray-700">
                            DavetLink bu kullanım koşullarını dilediği zaman değiştirme hakkını saklı tutar. 
                            Değişiklikler bu sayfada yayımlanır ve yayım tarihinden itibaren geçerlidir.
                        </p>
                    </section>

                    <section>
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">12. Uygulanacak Hukuk</h2>
                        <p class="text-gray-700">
                            Bu sözleşme Türkiye Cumhuriyeti kanunlarına tabidir. 
                            Uyuşmazlıklar İstanbul Mahkemeleri ve İcra Daireleri'nde çözüme kavuşturulur.
                        </p>
                    </section>

                    <section class="bg-gradient-to-r from-rose-50 to-pink-50 p-6 rounded-lg">
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">13. İletişim</h2>
                        <p class="text-gray-700 mb-4">Sorularınız için:</p>
                        <div class="space-y-2 text-gray-700">
                            <p><strong>Email:</strong> <a href="mailto:destek@davetlink.tr" class="text-rose-600 hover:underline">destek@davetlink.tr</a></p>
                            <p><strong>İletişim:</strong> <a href="/iletisim" class="text-rose-600 hover:underline">davetlink.tr/iletisim</a></p>
                        </div>
                    </section>

                </div>
            </div>
        </div>
    </PublicLayout>
</template>
