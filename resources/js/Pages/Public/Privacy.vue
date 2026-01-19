<script setup>
import { Head } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
</script>

<template>
    <Head title="Gizlilik Politikası - DavetLink" />

    <PublicLayout>
        <div class="py-20 bg-gradient-to-b from-rose-50 to-white">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <h1 class="text-4xl font-bold text-center mb-4 text-gray-900">Gizlilik Politikası</h1>
                <p class="text-center text-gray-600 mb-12">Son güncelleme: 31 Aralık 2024</p>

                <div class="bg-white rounded-2xl shadow-lg p-8 md:p-12 space-y-8">
                    
                    <section>
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">1. Giriş</h2>
                        <p class="text-gray-700 leading-relaxed">
                            DavetLink olarak kişisel verilerinizin güvenliğini en üst düzeyde tutuyoruz. 
                            Bu gizlilik politikası, 6698 sayılı Kişisel Verilerin Korunması Kanunu (KVKK) kapsamında 
                            kişisel verilerinizin nasıl toplandığını, kullanıldığını ve korunduğunu açıklar.
                        </p>
                    </section>

                    <section>
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">2. Toplanan Veriler</h2>
                        <div class="space-y-4">
                            <div>
                                <h3 class="font-semibold text-gray-900 mb-2">Kayıt Sırasında Toplanan Bilgiler:</h3>
                                <ul class="list-disc list-inside text-gray-700 space-y-1">
                                    <li>Ad ve soyad</li>
                                    <li>Telefon numarası</li>
                                    <li>Email adresi (opsiyonel)</li>
                                    <li>Etkinlik bilgileri (tarih, yer, tip)</li>
                                </ul>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 mb-2">Otomatik Toplanan Bilgiler:</h3>
                                <ul class="list-disc list-inside text-gray-700 space-y-1">
                                    <li>IP adresi</li>
                                    <li>Tarayıcı bilgisi</li>
                                    <li>Cihaz bilgisi</li>
                                    <li>Sayfa görüntüleme istatistikleri</li>
                                </ul>
                            </div>
                        </div>
                    </section>

                    <section>
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">3. Verilerin Kullanım Amaçları</h2>
                        <ul class="list-disc list-inside text-gray-700 space-y-2">
                            <li>Davetiye oluşturma ve yönetme hizmeti sunmak</li>
                            <li>Kullanıcı hesaplarını yönetmek</li>
                            <li>Ödeme işlemlerini gerçekleştirmek</li>
                            <li>Müşteri desteği sağlamak</li>
                            <li>Hizmet kalitesini artırmak</li>
                            <li>Yasal yükümlülükleri yerine getirmek</li>
                        </ul>
                    </section>

                    <section>
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">4. Veri Paylaşımı</h2>
                        <p class="text-gray-700 mb-4">Kişisel verileriniz aşağıdaki durumlar dışında üçüncü kişilerle paylaşılmaz:</p>
                        <ul class="list-disc list-inside text-gray-700 space-y-2">
                            <li><strong>Ödeme İşlemleri:</strong> PayTR ile ödeme işlemleri için gerekli bilgiler paylaşılır</li>
                            <li><strong>SMS Servisi:</strong> OTP doğrulama için NetGSM ile telefon numarası paylaşılır</li>
                            <li><strong>Email Servisi:</strong> Bildirimler için Sender.net ile email adresi paylaşılır</li>
                            <li><strong>Yasal Zorunluluklar:</strong> Mahkeme kararı veya yasal talep durumunda</li>
                        </ul>
                    </section>

                    <section>
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">5. Veri Güvenliği</h2>
                        <p class="text-gray-700 mb-4">Verilerinizin güvenliği için aldığımız önlemler:</p>
                        <ul class="list-disc list-inside text-gray-700 space-y-2">
                            <li>SSL/TLS şifreleme ile güvenli veri iletimi</li>
                            <li>Şifreli veritabanı depolama</li>
                            <li>Düzenli güvenlik güncellemeleri</li>
                            <li>Yetkili personel erişim kontrolü</li>
                            <li>Otomatik yedekleme sistemleri</li>
                        </ul>
                    </section>

                    <section>
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">6. Çerezler (Cookies)</h2>
                        <p class="text-gray-700 mb-4">Sitemizde kullanılan çerezler:</p>
                        <ul class="list-disc list-inside text-gray-700 space-y-2">
                            <li><strong>Oturum Çerezleri:</strong> Giriş durumunuzu korumak için</li>
                            <li><strong>Tercih Çerezleri:</strong> Dil ve tema tercihlerinizi hatırlamak için</li>
                            <li><strong>Analitik Çerezleri:</strong> Site kullanımını analiz etmek için</li>
                        </ul>
                        <p class="text-gray-700 mt-4">Tarayıcı ayarlarınızdan çerezleri devre dışı bırakabilirsiniz.</p>
                    </section>

                    <section>
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">7. KVKK Hakl arınız</h2>
                        <p class="text-gray-700 mb-4">KVKK Madde 11 uyarınca sahip olduğunuz haklar:</p>
                        <ul class="list-disc list-inside text-gray-700 space-y-2">
                            <li>Kişisel verilerinizin işlenip işlenmediğini öğrenme</li>
                            <li>İşlenmişse bilgi talep etme</li>
                            <li>İşlenme amacını ve amacına uygun kullanılıp kullanılmadığını öğrenme</li>
                            <li>Yurt içinde/dışında aktarıldığı üçüncü kişileri bilme</li>
                            <li>Eksik/yanlış işlenmişse düzeltilmesini isteme</li>
                            <li>Silme veya yok edilmesini isteme</li>
                            <li>Üçüncü kişilere bildirilmesini isteme</li>
                            <li>Zarar görmüş ise zararın giderilmesini talep etme</li>
                        </ul>
                    </section>

                    <section>
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">8. Veri Saklama Süresi</h2>
                        <ul class="list-disc list-inside text-gray-700 space-y-2">
                            <li>Aktif hesaplar: Hesap silinene kadar</li>
                            <li>Pasif hesaplar: Son kullanımdan 2 yıl sonra silinir</li>
                            <li>Ödeme kayıtları: Vergi mevzuatı gereği 10 yıl</li>
                            <li>İletişim kayıtları: 1 yıl</li>
                        </ul>
                    </section>

                    <section>
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">9. Çocukların Gizliliği</h2>
                        <p class="text-gray-700">
                            Hizmetlerimiz 18 yaş ve üzeri kullanıcılara yöneliktir. 
                            18 yaş altı bireylerin kişisel verilerini bilerek toplamıyoruz.
                        </p>
                    </section>

                    <section class="bg-gradient-to-r from-rose-50 to-pink-50 p-6 rounded-lg">
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">10. İletişim</h2>
                        <p class="text-gray-700 mb-4">KVKK haklarınızı kullanmak veya sorularınız için:</p>
                        <div class="space-y-2 text-gray-700">
                            <p><strong>Email:</strong> <a href="mailto:kvkk@davetlink.tr" class="text-rose-600 hover:underline">kvkk@davetlink.tr</a></p>
                            <p><strong>Adres:</strong> [Şirket adresi buraya gelecek]</p>
                        </div>
                    </section>

                    <section class="text-sm text-gray-600 border-t pt-6">
                        <p class="mb-2">Bu gizlilik politikası 31 Aralık 2024 tarihinde yayımlanmış olup, gerekli görüldüğünde güncellenebilir. Güncellemeler bu sayfada yayımlanır.</p>
                    </section>

                </div>
            </div>
        </div>
    </PublicLayout>
</template>
