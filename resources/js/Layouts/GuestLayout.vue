<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-50 dark:bg-gray-900 relative overflow-hidden">
        
        <!-- Background Gradients -->
        <div class="absolute inset-0 z-0 pointer-events-none">
            <div class="absolute -top-40 -right-40 w-96 h-96 rounded-full bg-rose-200/30 blur-3xl"></div>
            <div class="absolute top-40 -left-20 w-72 h-72 rounded-full bg-orange-200/30 blur-3xl"></div>
        </div>

        <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white/80 dark:bg-gray-800/80 backdrop-blur-xl shadow-xl overflow-hidden sm:rounded-3xl relative z-10 border border-gray-100 dark:border-gray-700">
            <div class="flex justify-center mb-8">
                <Link href="/" class="flex items-center gap-2 group">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-rose-500 to-orange-400 flex items-center justify-center text-white font-bold text-2xl group-hover:scale-105 transition-transform">
                        D
                    </div>
                    <span class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-rose-600 to-orange-500">
                        davetlink
                    </span>
                </Link>
            </div>

            <slot />
        </div>
    </div>
</template>
