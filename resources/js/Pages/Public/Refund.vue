<script setup>
import { Head } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
</script>

<template>
    <Head title="İptal ve İade Politikası - DavetLink" />

    <PublicLayout>
        <div class="py-20 bg-gradient-to-b from-rose-50 to-white">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <h1 class="text-4xl font-bold text-center mb-4 text-gray-900">İptal ve İade Politikası</h1>
                <p class="text-center text-gray-600 mb-12">Son güncelleme: 31 Aralık 2024</p>

                <div class="bg-white rounded-2xl shadow-lg p-8 md:p-12 space-y-8">
                    
                    <!-- Genel Bilgiler -->
                    <section>
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">1. Genel Bilgiler</h2>
                        <p class="text-gray-700 leading-relaxed mb-4">
                            DavetLink, 6502 sayılı Tüketicinin Korunması Hakkında Kanun kapsamında tüketici haklarınızı korumaktadır. 
                            Bu politika, dijital içerik ve hizmet satışlarımız için geçerli iptal ve iade koşullarını açıklar.
                        </p>
                    </section>

                    <!-- Cayma Hakkı -->
                    <section>
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">2. Cayma Hakkı (14 Gün)</h2>
                        
                        <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-4">
                            <h3 class="font-bold text-green-900 mb-2">✓ Cayma Hakkı Olan Paketler</h3>
                            <p class="text-green-800 mb-2"><strong>Temel</strong> ve <strong>Premium</strong> paketler için:</p>
                            <ul class="list-disc list-inside text-green-800 space-y-1">
                                <li>Satın alma tarihinden itibaren 14 gün içinde cayma hakkınız vardır</li>
                                <li>Hiçbir gerekçe göstermeden iptal edebilirsiniz</li>
                                <li>Ödediğiniz tutar 14 iş günü içinde iade edilir</li>
                            </ul>
                        </div>

                        <div class="bg-amber-50 border-l-4 border-amber-500 p-4">
                            <h3 class="font-bold text-amber-900 mb-2">⚠️ Cayma Hakkı Olmayan Paket</h3>
                            <p class="text-amber-800 mb-2"><strong>Özel Tasarım</strong> paketi için:</p>
                            <ul class="list-disc list-inside text-amber-800 space-y-1">
                                <li>Bu paket <strong>hizmet içeriği</strong> barındırmaktadır</li>
                                <li>Tasarım çalışması başladıktan sonra cayma hakkı <strong>kullanılamaz</strong></li>
                                <li>6502 sayılı Kanun Madde 15/1-ğ uyarınca, tüketicinin istekleri doğrultusunda hazırlanan kişiye özel mal veya hizmetlerde cayma hakkı yoktur</li>
                            </ul>
                        </div>
                    </section>

                    <!-- İade Koşulları -->
                    <section>
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">3. İade Koşulları</h2>
                        
                        <h3 class="font-semibold text-gray-900 mb-2">Temel ve Premium Paketler İçin:</h3>
                        <ul class="list-disc list-inside text-gray-700 space-y-2 mb-4">
                            <li>İade talebinizi <a href="/iletisim" class="text-rose-600 hover:underline">iletişim formumuzdan</a> veya <strong>destek@davetlink.tr</strong> adresinden bildirebilirsiniz</li>
                            <li>Sipariş numaranızı ve kayıtlı email adresinizi belirtmelisiniz</li>
                            <li>İade talebiniz onaylandıktan sonra ödeme yönteminize göre iade işlemi başlatılır</li>
                            <li>Kredi kartı ödemelerinde banka süreçlerine göre 2-4 hafta sürebilir</li>
                            <li>Havale/EFT ödemelerinde IBAN bilgilerinizi paylaşmanız gerekir</li>
                        </ul>

                        <h3 class="font-semibold text-gray-900 mb-2">Özel Tasarım Paketi İçin:</h3>
                        <ul class="list-disc list-inside text-gray-700 space-y-2">
                            <li>Tasarım çalışması başlamadan önce iptal edilebilir - <strong>%100 iade</strong></li>
                            <li>İlk tasarım sunumu yapıldıktan sonra iptal edilemez</li>
                            <li>Memnun kalmamanız durumunda revizyon hakkınız vardır</li>
                            <li>Özel talep ve değişiklikler için ek ücret alınmaz</li>
                        </ul>
                    </section>

                    <!-- İade Süreci -->
                    <section>
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">4. İade Süreci</h2>
                        <div class="grid md:grid-cols-4 gap-4">
                            <div class="text-center p-4 bg-rose-50 rounded-lg">
                                <div class="text-3xl font-bold text-rose-600 mb-2">1</div>
                                <p class="text-sm text-gray-700">İade talebinde bulunun</p>
                            </div>
                            <div class="text-center p-4 bg-rose-50 rounded-lg">
                                <div class="text-3xl font-bold text-rose-600 mb-2">2</div>
                                <p class="text-sm text-gray-700">Talebiniz değerlendirilir (1-2 iş günü)</p>
                            </div>
                            <div class="text-center p-4 bg-rose-50 rounded-lg">
                                <div class="text-3xl font-bold text-rose-600 mb-2">3</div>
                                <p class="text-sm text-gray-700">İade onayı tarafınıza bildirilir</p>
                            </div>
                            <div class="text-center p-4 bg-rose-50 rounded-lg">
                                <div class="text-3xl font-bold text-rose-600 mb-2">4</div>
                                <p class="text-sm text-gray-700">Ödeme iadeniz yapılır (14 iş günü)</p>
                            </div>
                        </div>
                    </section>

                    <!-- İstisna Durumlar -->
                    <section>
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">5. İade Edilemeyen Durumlar</h2>
                        <div class="bg-red-50 border-l-4 border-red-500 p-4">
                            <ul class="list-disc list-inside text-red-800 space-y-2">
                                <li>14 günlük cayma hakkı süresi geçtikten sonra</li>
                                <li>Özel tasarım paketi için tasarım çalışması başladıktan sonra</li>
                                <li>Davetiye linki misafirlerle paylaşıldıktan ve RSVP alındıktan sonra</li>
                                <li>Kullanıcı hatası veya kötü niyetli kullanım tespit edildiğinde</li>
                            </ul>
                        </div>
                    </section>

                    <!-- Ek Hizmetler -->
                    <section>
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">6. Ek Hizmetler ve Ürünler</h2>
                        <ul class="list-disc list-inside text-gray-700 space-y-2">
                            <li><strong>Domain (alan adı) satışları:</strong> Kayıt işlemi tamamlandıktan sonra iade edilemez</li>
                            <li><strong>Çiçek siparişleri:</strong> Kargoya verildikten sonra iptal edilemez</li>
                            <li><strong>Eklenti/Addon satışları:</strong> Aktif edildikten sonra iade edilemez</li>
                        </ul>
                    </section>

                    <!-- İletişim -->
                    <section class="bg-gradient-to-r from-rose-50 to-pink-50 p-6 rounded-lg">
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">7. İletişim</h2>
                        <p class="text-gray-700 mb-4">İade ve iptal işlemleri için bizimle iletişime geçin:</p>
                        <div class="space-y-2 text-gray-700">
                            <p><strong>Email:</strong> <a href="mailto:destek@davetlink.tr" class="text-rose-600 hover:underline">destek@davetlink.tr</a></p>
                            <p><strong>İletişim Formu:</strong> <a href="/iletisim" class="text-rose-600 hover:underline">davetlink.tr/iletisim</a></p>
                            <p><strong>Çalışma Saatleri:</strong> Hafta içi 09:00 - 18:00</p>
                        </div>
                    </section>

                    <!-- Yasal Dayanak -->
                    <section class="text-sm text-gray-600 border-t pt-6">
                        <p class="mb-2"><strong>Yasal Dayanak:</strong></p>
                        <ul class="list-disc list-inside space-y-1">
                            <li>6502 sayılı Tüketicinin Korunması Hakkında Kanun</li>
                            <li>Mesafeli Sözleşmeler Yönetmeliği</li>
                            <li>Elektronik Ticarette Hizmet Sağlayıcı ve Aracı Hizmet Sağlayıcılar Hakkında Yönetmelik</li>
                        </ul>
                    </section>

                </div>
            </div>
        </div>
    </PublicLayout>
</template>
