<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    gift: Object,
});

const categories = ['Mutfak', 'Ev Tekstili', 'Elektronik', 'Dekorasyon', 'Beyaz Eşya', 'Züccaciye', 'Diğer'];

const form = useForm({
    name: props.gift.name,
    category: props.gift.category,
    description: props.gift.description,
    suggested_price: props.gift.suggested_price,
    link: props.gift.link,
    image_url: props.gift.image_url,
    is_active: props.gift.is_active,
    sort_order: props.gift.sort_order,
});

const submit = () => {
    form.put(route('admin.gifts.update', props.gift.id));
};
</script>

<template>
    <Head title="Hediye Düzenle" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Hediye Düzenle 🎁</h2>
                    <p class="text-gray-500 text-sm mt-1">{{ gift.name }}</p>
                </div>
                <Link :href="route('admin.gifts.index')" class="px-4 py-2 bg-gray-100 rounded-lg text-sm font-medium hover:bg-gray-200 transition-colors">
                    ← Geri Dön
                </Link>
            </div>
        </template>

        <div class="py-8">
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white rounded-xl shadow border border-gray-100 p-6">
                    <form @submit.prevent="submit" class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Hediye Adı *</label>
                            <input v-model="form.name" type="text" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                            <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Kategori *</label>
                            <select v-model="form.category" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                                <option v-for="cat in categories" :key="cat" :value="cat">{{ cat }}</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Açıklama</label>
                            <textarea v-model="form.description" rows="3"
                                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 resize-none"></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Önerilen Fiyat (₺)</label>
                            <input v-model="form.suggested_price" type="number" step="0.01" min="0"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Satın Alma Linki</label>
                            <input v-model="form.link" type="url"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Resim URL'si</label>
                            <input v-model="form.image_url" type="url"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Sıralama</label>
                            <input v-model="form.sort_order" type="number" min="0"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                        </div>

                        <div class="flex items-center">
                            <input v-model="form.is_active" type="checkbox" id="is_active"
                                   class="rounded border-gray-300 text-amber-600 focus:ring-amber-500">
                            <label for="is_active" class="ml-2 text-sm text-gray-700">Aktif (sitede göster)</label>
                        </div>

                        <div class="flex gap-3 pt-4">
                            <button type="submit" :disabled="form.processing"
                                    class="flex-1 py-3 bg-amber-600 text-white rounded-lg font-medium hover:bg-amber-700 transition-colors disabled:opacity-50">
                                {{ form.processing ? 'Güncelleniyor...' : 'Güncelle' }}
                            </button>
                            <Link :href="route('admin.gifts.index')"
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
