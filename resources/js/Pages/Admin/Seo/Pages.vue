<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { reactive, watch } from 'vue';

const props = defineProps({
    pages: Array,
});

const forms = reactive({});

const syncForms = () => {
    props.pages.forEach((page) => {
        if (!forms[page.id]) {
            forms[page.id] = useForm({
                slug: page.slug,
                seo_title: page.seo_title,
                seo_description: page.seo_description || '',
                seo_keywords: page.seo_keywords || '',
            });
        } else {
            forms[page.id].slug = page.slug;
            forms[page.id].seo_title = page.seo_title;
            forms[page.id].seo_description = page.seo_description || '';
            forms[page.id].seo_keywords = page.seo_keywords || '';
        }
    });
};

syncForms();

watch(
    () => props.pages,
    () => syncForms(),
    { deep: true }
);

const save = (page) => {
    forms[page.id].put(route('admin.seo-pages.update', page.id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="SEO Ayarları" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">SEO & Slug Yönetimi</h2>
                    <p class="text-gray-500 text-sm mt-1">Landing sayfaları ve tema listeleri için URL ve meta ayarları</p>
                </div>
            </div>
        </template>

        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div class="bg-white shadow-lg rounded-2xl overflow-hidden">
                    <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-indigo-500 to-rose-500 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-xl font-semibold">Sayfa Bazlı SEO Ayarları</h3>
                                <p class="text-white/80 text-sm">Slug değişikliklerinden sonra dahili linkleri kontrol etmeyi unutmayın.</p>
                            </div>
                        </div>
                    </div>

                    <div class="divide-y divide-gray-100">
                        <div v-for="page in pages" :key="page.id" class="p-6 hover:bg-gray-50 transition-colors">
                            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 md:gap-6">
                                <div class="md:col-span-3">
                                    <p class="text-sm font-semibold text-gray-900">{{ page.name }}</p>
                                    <p class="text-xs text-gray-500">{{ page.key }}</p>
                                    <p class="text-xs text-gray-500 mt-2">
                                        URL:
                                        <span class="font-mono text-gray-800">/{{ forms[page.id]?.slug }}</span>
                                    </p>
                                </div>

                                <div class="md:col-span-9 grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Slug</label>
                                        <input
                                            v-model="forms[page.id].slug"
                                            type="text"
                                            class="w-full rounded-lg border-gray-300 focus:border-rose-500 focus:ring-rose-500"
                                            placeholder="ornek-slug"
                                        />
                                        <p class="text-xs text-gray-500 mt-1">Küçük harf ve tire kullanın. Değişiklikler yönlendirme gerektirebilir.</p>
                                        <p v-if="forms[page.id].errors.slug" class="text-red-600 text-xs mt-1">{{ forms[page.id].errors.slug }}</p>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">SEO Başlığı</label>
                                        <input
                                            v-model="forms[page.id].seo_title"
                                            type="text"
                                            class="w-full rounded-lg border-gray-300 focus:border-rose-500 focus:ring-rose-500"
                                            placeholder="Başlık"
                                        />
                                        <p v-if="forms[page.id].errors.seo_title" class="text-red-600 text-xs mt-1">{{ forms[page.id].errors.seo_title }}</p>
                                    </div>

                                    <div class="md:col-span-2">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Meta Açıklama</label>
                                        <textarea
                                            v-model="forms[page.id].seo_description"
                                            rows="3"
                                            class="w-full rounded-lg border-gray-300 focus:border-rose-500 focus:ring-rose-500"
                                            placeholder="Arama motorları için açıklama"
                                        ></textarea>
                                        <p v-if="forms[page.id].errors.seo_description" class="text-red-600 text-xs mt-1">{{ forms[page.id].errors.seo_description }}</p>
                                    </div>

                                    <div class="md:col-span-2 flex flex-col md:flex-row md:items-end gap-3">
                                        <div class="flex-1">
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Anahtar Kelimeler</label>
                                            <input
                                                v-model="forms[page.id].seo_keywords"
                                                type="text"
                                                class="w-full rounded-lg border-gray-300 focus:border-rose-500 focus:ring-rose-500"
                                                placeholder="davet, düğün, nişan..."
                                            />
                                            <p v-if="forms[page.id].errors.seo_keywords" class="text-red-600 text-xs mt-1">{{ forms[page.id].errors.seo_keywords }}</p>
                                        </div>
                                        <button
                                            type="button"
                                            class="inline-flex items-center justify-center px-4 py-2 bg-rose-600 text-white rounded-lg hover:bg-rose-700 transition-colors shadow-sm"
                                            :disabled="forms[page.id].processing"
                                            @click="save(page)"
                                        >
                                            {{ forms[page.id].processing ? 'Kaydediliyor...' : 'Kaydet' }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
