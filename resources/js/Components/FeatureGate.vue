<script>
/**
 * FeatureGate Component
 * 
 * Wraps content that requires a specific feature.
 * Shows upgrade prompt if user doesn't have access.
 * 
 * Usage:
 * <FeatureGate feature="analytics">
 *   <AnalyticsDashboard />
 * </FeatureGate>
 */
export default {
    name: 'FeatureGate',
    props: {
        feature: {
            type: String,
            required: true
        },
        userPlan: {
            type: String,
            default: 'temel'
        },
        // Feature availability matrix
        features: {
            type: Object,
            default: () => ({
                temel: ['rsvp', 'guest_list', 'photo_upload', 'flower_module'],
                premium: ['rsvp', 'guest_list', 'photo_upload', 'flower_module', 'gift_module', 'analytics', 'subdomain'],
                'ozel-tasarim': ['rsvp', 'guest_list', 'photo_upload', 'flower_module', 'gift_module', 'analytics', 'subdomain', 'custom_domain', 'gallery', 'custom_design'],
            })
        },
        // Show lock icon instead of hiding content
        showLocked: {
            type: Boolean,
            default: true
        }
    },
    computed: {
        hasAccess() {
            const planFeatures = this.features[this.userPlan] || this.features.temel;
            return planFeatures.includes(this.feature);
        },
        requiredPlan() {
            // Find minimum plan that has this feature
            if (this.features.temel.includes(this.feature)) return 'Temel';
            if (this.features.premium.includes(this.feature)) return 'Premium';
            return 'Özel Tasarım';
        }
    }
};
</script>

<template>
    <div>
        <!-- User has access - show content -->
        <slot v-if="hasAccess"></slot>
        
        <!-- User doesn't have access - show locked state -->
        <div v-else-if="showLocked" class="relative">
            <!-- Blurred/locked content preview -->
            <div class="opacity-50 pointer-events-none blur-sm select-none">
                <slot name="preview">
                    <div class="bg-gray-100 rounded-xl p-8 text-center">
                        <div class="text-4xl mb-2">🔒</div>
                        <p class="text-gray-500">Bu özellik kilitli</p>
                    </div>
                </slot>
            </div>
            
            <!-- Upgrade overlay -->
            <div class="absolute inset-0 flex items-center justify-center bg-white/80 backdrop-blur-sm rounded-xl">
                <div class="text-center p-6">
                    <div class="w-16 h-16 mx-auto bg-gradient-to-br from-rose-100 to-pink-100 rounded-full flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">{{ requiredPlan }} Özelliği</h3>
                    <p class="text-gray-500 text-sm mb-4">Bu özelliğe erişmek için planınızı yükseltin</p>
                    <a :href="$page?.props?.ziggy?.url ? '/fiyatlandirma' : '#'" class="inline-flex items-center gap-2 px-6 py-2.5 bg-gradient-to-r from-rose-500 to-pink-600 text-white rounded-full font-medium hover:from-rose-600 hover:to-pink-700 transition-all text-sm">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                        Yükselt
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Hide completely if showLocked is false -->
    </div>
</template>
