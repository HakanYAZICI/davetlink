<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps({
    event: Object,
    package: Object,
    packages: Array,
});

const selectedPackageSlug = ref(props.package?.slug || props.event.user?.plan_slug || null);

const updateStatus = (status) => {
    router.put(route('admin.events.updateStatus', props.event.id), { status });
};

const updatePackage = () => {
    if (!selectedPackageSlug.value) return;
    router.put(route('admin.events.updatePackage', props.event.id), {
        package_slug: selectedPackageSlug.value,
    });
};

const currentPackageLabel = computed(() => {
    const pkg = props.packages?.find(p => p.slug === selectedPackageSlug.value) || props.package;
    if (!pkg) return selectedPackageSlug.value || 'Belirtilmemiş';
    const priceLabel = Number(pkg.price) > 0 ? `${Number(pkg.price).toFixed(0)}₺` : 'Ücretsiz';
    return `${pkg.name} (${priceLabel})`;
});

const deleteEvent = () => {
    if (confirm(`"${props.event.title}" davetiyesini silmek istediğinize emin misiniz?`)) {
        router.delete(route('admin.events.destroy', props.event.id));
    }
};

const typeLabels = {
    dugun: '💍 Düğün',
    nisan: '💎 Nişan',
    dogum_gunu: '🎂 Doğum Günü',
    'dogum-gunu': '🎂 Doğum Günü',
    sunnet: '🎉 Sünnet',
};

const statusLabels = {
    published: 'Yayında',
    draft: 'Taslak',
    archived: 'Arşivlenmiş',
};
</script>

<template>
    <Head :title="`Davetiye: ${event.title}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">{{ event.title }}</h2>
                    <p class="text-gray-500 text-sm mt-1">Davetiye Detayları</p>
                </div>
                <div class="flex gap-3">
                    <a :href="`/davet/${event.slug}`" target="_blank" class="px-4 py-2 bg-rose-600 text-white rounded-lg text-sm font-medium hover:bg-rose-700 transition-colors">
                        Önizle ↗
                    </a>
                    <Link :href="route('admin.events.index')" class="px-4 py-2 bg-gray-100 rounded-lg text-sm font-medium hover:bg-gray-200 transition-colors">
                        ← Davetiyelere Dön
                    </Link>
                </div>
            </div>
        </template>

        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                
                <!-- Event Info Card -->
                <div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
                    <div class="p-6 bg-gradient-to-r from-rose-500 to-pink-600">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-6">
                                <div class="w-20 h-20 bg-white/20 rounded-2xl flex items-center justify-center text-white text-3xl">
                                    {{ typeLabels[event.type]?.split(' ')[0] || '📧' }}
                                </div>
                                <div class="text-white">
                                    <h3 class="text-2xl font-bold">{{ event.title }}</h3>
                                    <p class="opacity-80">{{ event.slug }}</p>
                                    <div class="flex items-center gap-3 mt-2">
                                        <span class="px-3 py-1 bg-white/20 rounded-full text-sm">
                                            {{ typeLabels[event.type] || event.type }}
                                        </span>
                                        <span :class="{
                                            'bg-green-400/30': event.status === 'published',
                                            'bg-yellow-400/30': event.status === 'draft',
                                            'bg-gray-400/30': event.status === 'archived',
                                        }" class="px-3 py-1 rounded-full text-sm">
                                            {{ statusLabels[event.status] || event.status }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="p-6 grid grid-cols-2 md:grid-cols-4 gap-6">
                        <div>
                            <p class="text-sm text-gray-500">Kullanıcı</p>
                            <p class="font-medium">{{ event.user?.name }}</p>
                            <p class="text-sm text-gray-500">{{ event.user?.email }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Tarih & Saat</p>
                            <p class="font-medium">{{ new Date(event.date).toLocaleDateString('tr-TR') }}</p>
                            <p class="text-sm text-gray-500">{{ event.time }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Misafir Sayısı</p>
                            <p class="font-medium text-2xl">{{ event.guests?.length || 0 }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Fotoğraf Sayısı</p>
                            <p class="font-medium text-2xl">{{ event.photos?.length || 0 }}</p>
                        </div>
                        <div class="col-span-2 md:col-span-1">
                            <p class="text-sm text-gray-500">Paket</p>
                            <p class="font-semibold text-rose-600">{{ currentPackageLabel }}</p>
                            <p class="text-xs text-gray-500 mt-1">Slug: {{ selectedPackageSlug || 'belirtilmemiş' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Package Info -->
                <div class="bg-white rounded-xl shadow border border-gray-100 p-6">
                    <div class="flex flex-wrap items-start gap-4 justify-between">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">🎁 Paket Bilgisi</h3>
                            <p class="text-gray-700 mt-1">
                                Mevcut paket: <span class="font-semibold text-rose-600">{{ currentPackageLabel }}</span>
                            </p>
                            <p class="text-sm text-gray-500">Slug: {{ selectedPackageSlug || 'belirtilmemiş' }}</p>
                        </div>
                        <div class="flex flex-wrap gap-3 items-center">
                            <select
                                v-model="selectedPackageSlug"
                                class="px-4 py-2 border rounded-lg bg-white text-sm focus:ring-2 focus:ring-rose-500"
                            >
                                <option disabled value="">Paket seçin</option>
                                <option v-for="pkg in packages" :key="pkg.id" :value="pkg.slug">
                                    {{ pkg.name }} — {{ Number(pkg.price) > 0 ? `${Number(pkg.price).toFixed(0)}₺` : 'Ücretsiz' }}
                                </option>
                            </select>
                            <button
                                @click="updatePackage"
                                :disabled="!selectedPackageSlug"
                                class="px-4 py-2 bg-rose-600 text-white rounded-lg text-sm font-medium hover:bg-rose-700 transition-colors disabled:opacity-50"
                            >
                                Paketi Güncelle
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Location Info -->
                <div v-if="event.location" class="bg-white rounded-xl shadow border border-gray-100 p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">📍 Konum Bilgisi</h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        <div v-if="event.location.venue">
                            <p class="text-sm text-gray-500">Mekan</p>
                            <p class="font-medium">{{ event.location.venue }}</p>
                        </div>
                        <div v-if="event.location.address">
                            <p class="text-sm text-gray-500">Adres</p>
                            <p class="font-medium">{{ event.location.address }}</p>
                        </div>
                        <div v-if="event.location.city">
                            <p class="text-sm text-gray-500">Şehir</p>
                            <p class="font-medium">{{ event.location.city }}</p>
                        </div>
                    </div>
                </div>

                <!-- Guests List -->
                <div v-if="event.guests?.length" class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100">
                        <h3 class="text-lg font-bold text-gray-900">👥 Misafirler ({{ event.guests.length }})</h3>
                    </div>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">İsim</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Telefon</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kişi Sayısı</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Durum</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <tr v-for="guest in event.guests.slice(0, 20)" :key="guest.id" class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ guest.name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ guest.phone || '-' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ guest.guest_count || 1 }}</td>
                                <td class="px-6 py-4">
                                    <span :class="{
                                        'bg-green-100 text-green-800': guest.status === 'attending',
                                        'bg-red-100 text-red-800': guest.status === 'not_attending',
                                        'bg-gray-100 text-gray-800': guest.status === 'pending',
                                    }" class="px-2 py-1 text-xs font-medium rounded-full">
                                        {{ guest.status === 'attending' ? 'Katılıyor' : guest.status === 'not_attending' ? 'Katılmıyor' : 'Bekliyor' }}
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <div v-if="event.guests.length > 20" class="p-4 bg-gray-50 text-center text-sm text-gray-500">
                        + {{ event.guests.length - 20 }} daha fazla misafir
                    </div>
                </div>

                <!-- Status Actions -->
                <div class="bg-white rounded-xl shadow border border-gray-100 p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Durum Değiştir</h3>
                    <div class="flex flex-wrap gap-3">
                        <button 
                            @click="updateStatus('published')" 
                            :class="event.status === 'published' ? 'bg-green-600' : 'bg-green-100 text-green-700 hover:bg-green-200'"
                            class="px-4 py-2 rounded-lg font-medium transition-colors"
                            :disabled="event.status === 'published'"
                        >
                            ✓ Yayınla
                        </button>
                        <button 
                            @click="updateStatus('draft')" 
                            :class="event.status === 'draft' ? 'bg-yellow-600 text-white' : 'bg-yellow-100 text-yellow-700 hover:bg-yellow-200'"
                            class="px-4 py-2 rounded-lg font-medium transition-colors"
                            :disabled="event.status === 'draft'"
                        >
                            📝 Taslağa Al
                        </button>
                        <button 
                            @click="updateStatus('archived')" 
                            :class="event.status === 'archived' ? 'bg-gray-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                            class="px-4 py-2 rounded-lg font-medium transition-colors"
                            :disabled="event.status === 'archived'"
                        >
                            📦 Arşivle
                        </button>
                        <button @click="deleteEvent" class="px-4 py-2 bg-red-600 text-white rounded-lg font-medium hover:bg-red-700 transition-colors ml-auto">
                            🗑️ Sil
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
