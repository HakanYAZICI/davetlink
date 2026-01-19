<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const props = defineProps({
    gifts: Array,
});

const selectedCategory = ref('');

const categories = computed(() => {
    const cats = [...new Set(props.gifts.map(g => g.category))];
    return cats.sort();
});

const filteredGifts = computed(() => {
    if (!selectedCategory.value) return props.gifts;
    return props.gifts.filter(g => g.category === selectedCategory.value);
});

const deleteGift = (gift) => {
    if (confirm(`${gift.name} hediye şablonunu silmek istediğinize emin misiniz?`)) {
        router.delete(route('admin.gifts.destroy', gift.id));
    }
};
</script>

<template>
    <Head title="Hediye Şablonları" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Hediye Şablonları 🎁</h2>
                    <p class="text-gray-500 text-sm mt-1">Hediye önerileri sayfasında gösterilecek şablonları yönetin</p>
                </div>
                <div class="flex gap-2">
                    <Link :href="route('admin.gifts.create')" class="px-4 py-2 bg-amber-600 text-white rounded-lg text-sm font-medium hover:bg-amber-700 transition-colors">
                        + Yeni Hediye Ekle
                    </Link>
                    <Link :href="route('admin.dashboard')" class="px-4 py-2 bg-gray-100 rounded-lg text-sm font-medium hover:bg-gray-200 transition-colors">
                        ← Dashboard
                    </Link>
                </div>
            </div>
        </template>

        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                
                <!-- Filter -->
                <div class="mb-4 bg-white rounded-lg shadow p-4 border border-gray-100">
                    <div class="flex items-center gap-4">
                        <label class="text-sm font-medium text-gray-700">Kategori:</label>
                        <select v-model="selectedCategory" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                            <option value="">Tümü</option>
                            <option v-for="cat in categories" :key="cat" :value="cat">{{ cat }}</option>
                        </select>
                        <span class="text-sm text-gray-500">{{ filteredGifts.length }} sonuç</span>
                    </div>
                </div>

                <!-- Table -->
                <div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sıra</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hediye</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fiyat</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Durum</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-for="gift in filteredGifts" :key="gift.id" class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ gift.sort_order }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <img v-if="gift.image_url" :src="gift.image_url" :alt="gift.name" class="w-10 h-10 rounded object-cover">
                                        <div v-else class="w-10 h-10 bg-amber-100 rounded flex items-center justify-center text-amber-600 text-xl">
                                            🎁
                                        </div>
                                        <div class="max-w-md">
                                            <p class="text-sm font-medium text-gray-900">{{ gift.name }}</p>
                                            <p v-if="gift.description" class="text-xs text-gray-500">{{ gift.description.substring(0, 60) }}...</p>
                                            <a v-if="gift.link" :href="gift.link" target="_blank" class="text-xs text-blue-600 hover:text-blue-800">Link →</a>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-800">
                                        {{ gift.category }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <span v-if="gift.suggested_price" class="font-semibold">~{{ gift.suggested_price }}₺</span>
                                    <span v-else class="text-gray-400">-</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span :class="gift.is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'" 
                                          class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full">
                                        {{ gift.is_active ? 'Aktif' : 'Pasif' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex justify-end gap-2">
                                        <Link :href="route('admin.gifts.edit', gift.id)" 
                                              class="text-blue-600 hover:text-blue-900">Düzenle</Link>
                                        <button @click="deleteGift(gift)" 
                                                class="text-red-600 hover:text-red-900">Sil</button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="!gifts.length">
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                    <div class="text-4xl mb-2">🎁</div>
                                    <p>Henüz hiç hediye şablonu eklenmemiş.</p>
                                    <Link :href="route('admin.gifts.create')" class="text-amber-600 hover:text-amber-700 font-medium mt-2 inline-block">
                                        İlk şablonu ekle →
                                    </Link>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
