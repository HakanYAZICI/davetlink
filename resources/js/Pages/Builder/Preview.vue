<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import ProgressSteps from '@/Components/Builder/ProgressSteps.vue';
import { ref, computed, onMounted, onUnmounted } from 'vue';

const props = defineProps({
    event: Object,
    design: Object,
});

const viewMode = ref('mobile'); // mobile, desktop

const form = useForm({});

const finalize = () => {
    form.post(route('builder.finalize', props.event.id));
};

// Get hero image URL
const heroImageUrl = computed(() => {
    if (props.design?.hero_image_url) {
        return props.design.hero_image_url;
    }
    // Legacy support or fallback
    if (props.design?.hero_image) {
        // If no URL provided but path exists (shouldn't happen with updated controller), assume local? 
        // Or check if starts with http
        if (props.design.hero_image.startsWith('http')) return props.design.hero_image;
        return `/storage/${props.design.hero_image}`;
    }
    return null;
});

// Theme data for preview styling
const themeStyles = {
    modern: { headerBg: 'bg-gray-900', accentGradient: 'from-gray-800 to-gray-900' },
    classic: { headerBg: 'bg-amber-700', accentGradient: 'from-amber-600 to-amber-700' },
    minimal: { headerBg: 'bg-gray-800', accentGradient: 'from-gray-700 to-gray-800' },
    romantic: { headerBg: 'bg-rose-500', accentGradient: 'from-rose-400 to-rose-500' },
    elegant: { headerBg: 'bg-purple-700', accentGradient: 'from-purple-600 to-purple-700' },
    bohemian: { headerBg: 'bg-green-600', accentGradient: 'from-green-500 to-green-600' },
};

const currentTheme = computed(() => themeStyles[props.design?.theme] || themeStyles.romantic);

// Format date for preview
const formattedDate = computed(() => {
    if (!props.event.date) return '';
    const date = new Date(props.event.date);
    const months = ['Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran', 'Temmuz', 'Ağustos', 'Eylül', 'Ekim', 'Kasım', 'Aralık'];
    return `${date.getDate()} ${months[date.getMonth()]} ${date.getFullYear()}`;
});

// Active components
const hasComponent = (key) => {
    return props.design?.components?.[key] ?? true;
};
</script>

<template>
    <Head :title="`Önizleme - ${event.title}`" />

    <AuthenticatedLayout>
        <div class="min-h-screen bg-gray-100 py-8">
            <div class="max-w-6xl mx-auto px-4">
                <!-- Progress Steps -->
                <ProgressSteps :current-step="5" :event-id="event.id" class="mb-8" />

                <!-- Header -->
                <div class="text-center mb-6">
                    <div class="text-5xl mb-4">👀</div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Önizleme</h1>
                    <p class="text-gray-600">Davetiyenizin son halini kontrol edin</p>
                </div>

                <!-- View Mode Toggle -->
                <div class="flex justify-center gap-2 mb-6">
                    <button 
                        @click="viewMode = 'mobile'"
                        :class="[
                            'px-4 py-2 rounded-lg font-medium transition-colors',
                            viewMode === 'mobile' ? 'bg-rose-500 text-white' : 'bg-white text-gray-600'
                        ]"
                    >
                        📱 Mobil
                    </button>
                    <button 
                        @click="viewMode = 'desktop'"
                        :class="[
                            'px-4 py-2 rounded-lg font-medium transition-colors',
                            viewMode === 'desktop' ? 'bg-rose-500 text-white' : 'bg-white text-gray-600'
                        ]"
                    >
                        🖥️ Masaüstü
                    </button>
                </div>

                <!-- Preview Container -->
                <div class="flex justify-center mb-8">
                    <div 
                        :class="[
                            'bg-white rounded-3xl shadow-2xl overflow-hidden transition-all duration-300',
                            viewMode === 'mobile' ? 'w-[375px]' : 'w-full max-w-2xl'
                        ]"
                        :style="{ minHeight: '600px' }"
                    >
                        <!-- Preview Content -->
                        <div 
                            class="min-h-full"
                            :style="{ backgroundColor: design?.background_color || '#fdf2f8' }"
                        >
                            <!-- Hero Section -->
                            <div class="relative aspect-[4/5] overflow-hidden">
                                <div 
                                    v-if="heroImageUrl"
                                    class="absolute inset-0 bg-cover bg-center"
                                    :style="{ backgroundImage: `url(${heroImageUrl})` }"
                                ></div>
                                <div 
                                    v-else
                                    class="absolute inset-0 bg-gradient-to-br"
                                    :class="currentTheme.accentGradient"
                                ></div>
                                
                                <!-- Overlay -->
                                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
                                
                                <!-- Content -->
                                <div class="absolute bottom-0 left-0 right-0 p-6 text-white text-center">
                                    <p class="text-xs uppercase tracking-widest mb-2 text-white/70">
                                        {{ event.type === 'dugun' ? 'Düğün Davetiyesi' : event.type === 'nisan' ? 'Nişan Davetiyesi' : 'Özel Davetiye' }}
                                    </p>
                                    <h1 
                                        class="text-3xl font-bold mb-2"
                                        :style="{ fontFamily: design?.font_family || 'Inter' }"
                                    >
                                        {{ event.title }}
                                    </h1>
                                    <p class="text-white/80">{{ formattedDate }}</p>
                                </div>
                            </div>

                            <!-- Content Sections -->
                            <div class="p-4 space-y-4">
                                <!-- Countdown -->
                                <div 
                                    v-if="hasComponent('countdown')"
                                    class="p-4 rounded-xl text-white text-center"
                                    :style="{ backgroundColor: design?.primary_color || '#f43f5e' }"
                                >
                                    <p class="text-sm uppercase tracking-wider mb-2 text-white/80">Etkinliğe Kalan</p>
                                    <div class="flex justify-center gap-4">
                                        <div v-for="n in ['120', '14', '32', '45']" :key="n" class="bg-white/20 rounded-lg p-2 w-14">
                                            <div class="text-xl font-bold">{{ n }}</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Location -->
                                <div 
                                    v-if="hasComponent('location_map') && event.location"
                                    class="bg-white rounded-xl p-4 shadow-sm"
                                >
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">📍</div>
                                        <div>
                                            <p class="font-bold text-gray-900">{{ event.location?.name || 'Mekan' }}</p>
                                            <p class="text-gray-500 text-sm">{{ event.location?.address || 'Adres' }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- RSVP Preview -->
                                <div 
                                    v-if="hasComponent('rsvp_form')"
                                    class="bg-white rounded-xl p-4 shadow-sm"
                                >
                                    <h3 class="font-bold text-gray-900 text-center mb-3">Katılım Durumu</h3>
                                    <div class="grid grid-cols-3 gap-2">
                                        <div class="text-center p-2 border-2 rounded-lg border-green-500 bg-green-50">
                                            <div>✅</div>
                                            <div class="text-xs">Geliyorum</div>
                                        </div>
                                        <div class="text-center p-2 border-2 rounded-lg border-gray-200">
                                            <div>❌</div>
                                            <div class="text-xs">Gelemiyorum</div>
                                        </div>
                                        <div class="text-center p-2 border-2 rounded-lg border-gray-200">
                                            <div>🤔</div>
                                            <div class="text-xs">Belki</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Gift Section Preview -->
                                <div 
                                    v-if="hasComponent('gift_section')"
                                    class="bg-white rounded-xl p-4 shadow-sm text-center"
                                >
                                    <h3 class="font-bold text-gray-900 mb-2">Hediye & Çiçek</h3>
                                    <div class="flex justify-center gap-4 text-sm text-gray-500">
                                        <span>💳 IBAN</span>
                                        <span>🎁 Liste</span>
                                        <span>💐 Çiçek</span>
                                    </div>
                                </div>

                                <!-- Share Buttons -->
                                <div 
                                    v-if="hasComponent('share_buttons')"
                                    class="flex justify-center gap-2"
                                >
                                    <div class="w-10 h-10 rounded-full bg-green-500"></div>
                                    <div class="w-10 h-10 rounded-full bg-blue-600"></div>
                                    <div class="w-10 h-10 rounded-full bg-gray-800"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Edit Links -->
                <div class="max-w-lg mx-auto mb-8">
                    <p class="text-center text-gray-500 text-sm mb-4">Değişiklik yapmak ister misiniz?</p>
                    <div class="flex flex-wrap justify-center gap-2">
                        <Link :href="route('builder.themes', event.id)" class="px-4 py-2 text-sm bg-white rounded-full text-gray-600 hover:bg-gray-50">🎨 Tema</Link>
                        <Link :href="route('builder.colors', event.id)" class="px-4 py-2 text-sm bg-white rounded-full text-gray-600 hover:bg-gray-50">🌈 Renkler</Link>
                        <Link :href="route('builder.media', event.id)" class="px-4 py-2 text-sm bg-white rounded-full text-gray-600 hover:bg-gray-50">📸 Medya</Link>
                    </div>
                </div>

                <!-- Finalize Button -->
                <div class="max-w-lg mx-auto">
                    <div class="flex gap-4">
                        <Link
                            :href="route('builder.media', event.id)"
                            class="flex-1 py-4 bg-gray-200 text-gray-700 rounded-xl font-bold text-center hover:bg-gray-300 transition-colors"
                        >
                            ← Geri
                        </Link>
                        <button
                            @click="finalize"
                            :disabled="form.processing"
                            class="flex-[2] py-4 bg-gradient-to-r from-green-500 to-emerald-500 text-white rounded-xl font-bold text-lg disabled:opacity-50 hover:shadow-lg active:scale-[0.98] transition-all"
                        >
                            ✓ Tamamla ve Yayınla
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
