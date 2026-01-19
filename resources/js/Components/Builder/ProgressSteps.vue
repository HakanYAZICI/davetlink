<script setup>
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    currentStep: {
        type: Number,
        required: true,
    },
    eventId: {
        type: [Number, String],
        required: true,
    },
});

const steps = [
    { num: 1, name: 'Tema', route: 'builder.themes' },
    { num: 2, name: 'Renkler', route: 'builder.colors' },
    { num: 3, name: 'Medya', route: 'builder.media' },
    { num: 4, name: 'Önizleme', route: 'builder.preview' },
];
</script>

<template>
    <div class="bg-white rounded-2xl shadow-sm p-4 mb-6">
        <!-- Mobile: Compact Progress -->
        <div class="md:hidden">
            <div class="flex items-center justify-between mb-2">
                <span class="text-sm font-medium text-gray-600">Adım {{ currentStep }}/4</span>
                <span class="text-sm font-bold text-rose-600">{{ steps[currentStep - 1].name }}</span>
            </div>
            <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                <div 
                    class="h-full bg-gradient-to-r from-rose-500 to-pink-500 rounded-full transition-all duration-300"
                :style="{ width: `${(currentStep / 4) * 100}%` }"
                ></div>
            </div>
        </div>

        <!-- Desktop: Full Steps -->
        <div class="hidden md:flex items-center justify-between">
            <template v-for="(step, index) in steps" :key="step.num">
                <!-- Step Circle -->
                <Link
                    :href="route(step.route, eventId)"
                    :class="[
                        'flex items-center gap-2 group',
                        currentStep >= step.num ? 'cursor-pointer' : 'pointer-events-none'
                    ]"
                >
                    <div 
                        :class="[
                            'w-10 h-10 rounded-full flex items-center justify-center font-bold transition-all',
                            currentStep === step.num 
                                ? 'bg-gradient-to-r from-rose-500 to-pink-500 text-white shadow-lg scale-110' 
                                : currentStep > step.num
                                    ? 'bg-green-500 text-white'
                                    : 'bg-gray-100 text-gray-400'
                        ]"
                    >
                        <svg v-if="currentStep > step.num" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                        </svg>
                        <span v-else>{{ step.num }}</span>
                    </div>
                    <span 
                        :class="[
                            'font-medium transition-colors',
                            currentStep === step.num 
                                ? 'text-rose-600' 
                                : currentStep > step.num
                                    ? 'text-green-600'
                                    : 'text-gray-400'
                        ]"
                    >
                        {{ step.name }}
                    </span>
                </Link>

                <!-- Connector Line -->
                <div 
                    v-if="index < steps.length - 1"
                    :class="[
                        'flex-1 h-1 mx-4 rounded-full transition-all',
                        currentStep > step.num ? 'bg-green-400' : 'bg-gray-100'
                    ]"
                ></div>
            </template>
        </div>
    </div>
</template>
