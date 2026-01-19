<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    eventTypes: Object,
});

const form = useForm({
    title: '',
    type: 'dugun',
    date: '',
    time: '',
    customer_name: '',
    customer_phone: '',
    location_name: '',
    location_address: '',
    special_message: '',
});

const submit = () => {
    form.post(route('dealer.invitations.store'));
};

const getTypeIcon = (type) => {
    const icons = { dugun: '💒', nisan: '💍', dogum_gunu: '🎂', sunnet: '🎉' };
    return icons[type] || '🎊';
};
</script>

<template>
    <Head title="Müşteri için Davetiye Oluştur" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-4">
                <Link :href="route('dealer.invitations')" class="p-2 hover:bg-gray-100 rounded-xl transition-colors">
                    <svg class="w-5 h-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </Link>
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Müşteri için Ücretsiz Davetiye</h2>
                    <p class="text-gray-500 text-sm mt-1">Müşterinize ücretsiz dijital davetiye oluşturun</p>
                </div>
            </div>
        </template>

        <div class="py-8">
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
                <!-- Info Banner -->
                <div class="bg-gradient-to-r from-green-500 to-emerald-600 rounded-2xl p-6 mb-6 text-white">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <span class="text-2xl">🎁</span>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg">Ücretsiz Davetiye Avantajı</h3>
                            <p class="text-white/80 text-sm mt-1">
                                Müşterilerinize ücretsiz dijital davetiye sunun. Davetiyenin altında şirket adınız görünecektir.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                    <form @submit.prevent="submit" class="space-y-6">
                        <!-- Event Type -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-3">Etkinlik Tipi *</label>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                <button 
                                    v-for="(label, key) in eventTypes" :key="key"
                                    type="button"
                                    @click="form.type = key"
                                    class="p-4 rounded-xl border-2 transition-all text-center"
                                    :class="form.type === key 
                                        ? 'border-rose-500 bg-rose-50' 
                                        : 'border-gray-200 hover:border-rose-300'"
                                >
                                    <span class="text-2xl block mb-1">{{ getTypeIcon(key) }}</span>
                                    <span class="text-sm font-medium text-gray-900">{{ label }}</span>
                                </button>
                            </div>
                        </div>

                        <!-- Title -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Davetiye Başlığı *</label>
                            <input 
                                v-model="form.title"
                                type="text" 
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-rose-500 focus:ring-2 focus:ring-rose-100"
                                placeholder="Örn: Ahmet & Ayşe Düğün Davetiyesi"
                            />
                            <p v-if="form.errors.title" class="text-red-500 text-sm mt-1">{{ form.errors.title }}</p>
                        </div>

                        <!-- Customer Info -->
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Müşteri Adı *</label>
                                <input 
                                    v-model="form.customer_name"
                                    type="text" 
                                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-rose-500 focus:ring-2 focus:ring-rose-100"
                                    placeholder="Ahmet Yılmaz"
                                />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Müşteri Telefonu</label>
                                <input 
                                    v-model="form.customer_phone"
                                    type="tel" 
                                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-rose-500 focus:ring-2 focus:ring-rose-100"
                                    placeholder="0532 123 45 67"
                                />
                            </div>
                        </div>

                        <!-- Date & Time -->
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Tarih *</label>
                                <input 
                                    v-model="form.date"
                                    type="date" 
                                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-rose-500 focus:ring-2 focus:ring-rose-100"
                                />
                                <p v-if="form.errors.date" class="text-red-500 text-sm mt-1">{{ form.errors.date }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Saat *</label>
                                <input 
                                    v-model="form.time"
                                    type="time" 
                                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-rose-500 focus:ring-2 focus:ring-rose-100"
                                />
                            </div>
                        </div>

                        <!-- Location -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Mekan Adı</label>
                            <input 
                                v-model="form.location_name"
                                type="text" 
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-rose-500 focus:ring-2 focus:ring-rose-100"
                                placeholder="Örn: Grand Salon"
                            />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Adres</label>
                            <textarea 
                                v-model="form.location_address"
                                rows="2"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-rose-500 focus:ring-2 focus:ring-rose-100 resize-none"
                                placeholder="Tam adres..."
                            ></textarea>
                        </div>

                        <!-- Special Message -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Özel Mesaj</label>
                            <textarea 
                                v-model="form.special_message"
                                rows="3"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-rose-500 focus:ring-2 focus:ring-rose-100 resize-none"
                                placeholder="Davetiyede görünecek özel mesaj..."
                            ></textarea>
                        </div>

                        <!-- Submit -->
                        <button 
                            type="submit"
                            :disabled="form.processing"
                            class="w-full py-4 bg-gradient-to-r from-rose-500 to-pink-500 text-white rounded-xl font-bold text-lg hover:from-rose-600 hover:to-pink-600 transition-all disabled:opacity-50"
                        >
                            {{ form.processing ? 'Oluşturuluyor...' : 'Davetiyeyi Oluştur' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
