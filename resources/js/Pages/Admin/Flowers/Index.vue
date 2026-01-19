<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

const props = defineProps({
    flowers: Array,
});

const deleteFlower = (flower) => {
    if (confirm(`${flower.name} çiçeğini silmek istediğinize emin misiniz?`)) {
        router.delete(route('admin.flowers.destroy', flower.id));
    }
};
</script>

<template>
    <Head title="Çiçek Ürünleri" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Çi çek Ürünleri 🌸</h2>
                    <p class="text-gray-500 text-sm mt-1">Çiçek siparişlerinde gösterilecek ürünleri yönetin</p>
                </div>
                <div class="flex gap-2">
                    <Link :href="route('admin.flowers.create')" class="px-4 py-2 bg-rose-600 text-white rounded-lg text-sm font-medium hover:bg-rose-700 transition-colors">
                        + Yeni Çiçek Ekle
                    </Link>
                    <Link :href="route('admin.dashboard')" class="px-4 py-2 bg-gray-100 rounded-lg text-sm font-medium hover:bg-gray-200 transition-colors">
                        ← Dashboard
                    </Link>
                </div>
            </div>
        </template>

        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                
                <!-- Table -->
                <div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sıra</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ürün</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kod</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fiyat</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Durum</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-for="flower in flowers" :key="flower.id" class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ flower.sort_order }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <img v-if="flower.image_url" :src="flower.image_url" :alt="flower.name" class="w-10 h-10 rounded object-cover">
                                        <div v-else class="w-10 h-10 bg-rose-100 rounded flex items-center justify-center text-rose-600 text-xl">
                                            🌸
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">{{ flower.name }}</p>
                                            <p v-if="flower.description" class="text-xs text-gray-500">{{ flower.description.substring(0, 50) }}...</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-mono">
                                    {{ flower.code }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-semibold">
                                    {{ flower.price }}₺
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span :class="flower.is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'" 
                                          class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full">
                                        {{ flower.is_active ? 'Aktif' : 'Pasif' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex justify-end gap-2">
                                        <Link :href="route('admin.flowers.edit', flower.id)" 
                                              class="text-blue-600 hover:text-blue-900">Düzenle</Link>
                                        <button @click="deleteFlower(flower)" 
                                                class="text-red-600 hover:text-red-900">Sil</button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="!flowers.length">
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                    <div class="text-4xl mb-2">🌸</div>
                                    <p>Henüz hiç çiçek ürünü eklenmemiş.</p>
                                    <Link :href="route('admin.flowers.create')" class="text-rose-600 hover:text-rose-700 font-medium mt-2 inline-block">
                                        İlk ürünü ekle →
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
