<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    brand: '',
    code: '',
    sku: '',
    price: '',
    reference_price: '',
    description: '',
    image_url: '',
    images: '',
    stock_quantity: 0,
    is_active: true,
    sort_order: '',
});

const submit = () => {
    form.post(route('admin.flowers.store'));
};
</script>

<template>
    <Head title="Yeni Çiçek Ekle" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Yeni Çiçek Ekle 🌸</h2>
                    <p class="text-gray-500 text-sm mt-1">Çiçek siparişlerinde gösterilecek yeni ürün ekleyin</p>
                </div>
                <Link :href="route('admin.flowers.index')" class="px-4 py-2 bg-gray-100 rounded-lg text-sm font-medium hover:bg-gray-200 transition-colors">
                    ← Geri Dön
                </Link>
            </div>
        </template>

        <div class="py-8">
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white rounded-xl shadow border border-gray-100 p-6">
                    <form @submit.prevent="submit" class="space-y-6">
                        <!-- Name -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Ürün Adı *</label>
                            <input v-model="form.name" type="text" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500"
                                   placeholder="Örn: Gül Buketi">
                            <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p>
                        </div>

                        <!-- Brand -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Marka</label>
                            <input v-model="form.brand" type="text"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500"
                                   placeholder="Örn: Interflora">
                            <p v-if="form.errors.brand" class="mt-1 text-sm text-red-600">{{ form.errors.brand }}</p>
                        </div>

                        <!-- Code -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Ürün Kodu *</label>
                            <input v-model="form.code" type="text" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500 font-mono"
                                   placeholder="Örn: GUEL-001">
                            <p class="mt-1 text-xs text-gray-500">Benzersiz bir kod olmalı</p>
                            <p v-if="form.errors.code" class="mt-1 text-sm text-red-600">{{ form.errors.code }}</p>
                        </div>

                        <!-- SKU -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">SKU</label>
                            <input v-model="form.sku" type="text"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500 font-mono"
                                   placeholder="Örn: INT-RB-001">
                            <p class="mt-1 text-xs text-gray-500">Tedarikçi ürün kodu (opsiyonel)</p>
                            <p v-if="form.errors.sku" class="mt-1 text-sm text-red-600">{{ form.errors.sku }}</p>
                        </div>

                        <!-- Price -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Fiyat (₺) *</label>
                            <input v-model="form.price" type="number" step="0.01" min="0" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500"
                                   placeholder="350.00">
                            <p v-if="form.errors.price" class="mt-1 text-sm text-red-600">{{ form.errors.price }}</p>
                        </div>

                        <!-- Reference Price -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Referans Fiyat (₺)</label>
                            <input v-model="form.reference_price" type="number" step="0.01" min="0"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500"
                                   placeholder="450.00">
                            <p class="mt-1 text-xs text-gray-500">Piyasa fiyatı (indirim göstermek için)</p>
                            <p v-if="form.errors.reference_price" class="mt-1 text-sm text-red-600">{{ form.errors.reference_price }}</p>
                        </div>

                        <!-- Description -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Açıklama</label>
                            <textarea v-model="form.description" rows="3"
                                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500 resize-none"
                                      placeholder="Ürün açıklaması..."></textarea>
                            <p v-if="form.errors.description" class="mt-1 text-sm text-red-600">{{ form.errors.description }}</p>
                        </div>

                        <!-- Image URL -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Resim URL'si</label>
                            <input v-model="form.image_url" type="url"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500"
                                   placeholder="https://example.com/image.jpg">
                            <p class="mt-1 text-xs text-gray-500">Çiçeğin görselinin URL'si</p>
                            <p v-if="form.errors.image_url" class="mt-1 text-sm text-red-600">{{ form.errors.image_url }}</p>
                        </div>

                        <!-- Images (Multiple) -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Görseller (JSON Array)</label>
                            <textarea v-model="form.images" rows="3"
                                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500 resize-none font-mono text-sm"
                                      placeholder='["https://example.com/img1.jpg", "https://example.com/img2.jpg"]'></textarea>
                            <p class="mt-1 text-xs text-gray-500">JSON array formatında URL listesi</p>
                            <p v-if="form.errors.images" class="mt-1 text-sm text-red-600">{{ form.errors.images }}</p>
                        </div>

                        <!-- Stock -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Stok Adedi</label>
                            <input v-model="form.stock_quantity" type="number" min="0"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500"
                                   placeholder="50">
                            <p v-if="form.errors.stock_quantity" class="mt-1 text-sm text-red-600">{{ form.errors.stock_quantity }}</p>
                        </div>

                        <!-- Sort Order -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Sıralama</label>
                            <input v-model="form.sort_order" type="number" min="0"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500"
                                   placeholder="Otomatik">
                            <p class="mt-1 text-xs text-gray-500">Boş bırakırsanız otomatik sıralanır</p>
                        </div>

                        <!-- Active -->
                        <div class="flex items-center">
                            <input v-model="form.is_active" type="checkbox" id="is_active"
                                   class="rounded border-gray-300 text-rose-600 focus:ring-rose-500">
                            <label for="is_active" class="ml-2 text-sm text-gray-700">Aktif (site de göster)</label>
                        </div>

                        <!-- Buttons -->
                        <div class="flex gap-3 pt-4">
                            <button type="submit" :disabled="form.processing"
                                    class="flex-1 py-3 bg-rose-600 text-white rounded-lg font-medium hover:bg-rose-700 transition-colors disabled:opacity-50">
                                {{ form.processing ? 'Kaydediliyor...' : 'Kaydet' }}
                            </button>
                            <Link :href="route('admin.flowers.index')"
                                  class="px-6 py-3 bg-gray-100 text-gray-700 rounded-lg font-medium hover:bg-gray-200 transition-colors text-center">
                                İptal
                            </Link>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
