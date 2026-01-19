<script setup>
import { ref } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import NavLink from '@/Components/NavLink.vue';
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue';
import { Link, router } from '@inertiajs/vue3';

const showingNavigationDropdown = ref(false);
const stopImpersonation = () => {
    router.post(route('impersonation.stop'));
};
</script>

<template>
    <div>
        <div class="min-h-screen bg-gradient-to-br from-gray-50 via-rose-50 to-purple-50">
            <div
                v-if="$page.props.auth.impersonating"
                class="bg-amber-100 text-amber-900 px-4 py-2 text-sm border-b border-amber-200"
            >
                <div class="mx-auto max-w-7xl flex items-center justify-between gap-4">
                    <div class="font-medium">
                        Kullanıcı görünümündesiniz
                        <span v-if="$page.props.auth.impersonator" class="font-normal">
                            — Admin: {{ $page.props.auth.impersonator.name }}
                        </span>
                    </div>
                    <button
                        @click="stopImpersonation"
                        class="px-3 py-1.5 rounded-lg bg-amber-200 text-amber-900 font-semibold hover:bg-amber-300 transition-colors"
                    >
                        Admin'e Dön
                    </button>
                </div>
            </div>
            <nav class="bg-white/80 backdrop-blur-xl border-b border-white/20 shadow-lg shadow-purple-100/50 sticky top-0 z-50">
                <!-- Primary Navigation Menu -->
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="flex h-16 justify-between">
                        <div class="flex">
                            <!-- Logo -->
                            <div class="flex shrink-0 items-center">
                                <Link :href="$page.props.auth.roles.includes('admin') ? route('admin.dashboard') : ($page.props.auth.roles.includes('dealer') ? route('dealer.dashboard') : route('dashboard'))">
                                    <ApplicationLogo
                                        class="block h-9 w-auto fill-current text-gray-800"
                                    />
                                </Link>
                            </div>

                            <!-- Navigation Links -->
                            <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                                
                                <!-- Admin Menu -->
                                <template v-if="$page.props.auth.roles.includes('admin')">
                                    <NavLink :href="route('admin.dashboard')" :active="route().current('admin.dashboard')">
                                        Dashboard
                                    </NavLink>
                                    <NavLink :href="route('admin.products.index')" :active="route().current('admin.products.*')">
                                        Paketler
                                    </NavLink>
                                    <NavLink :href="route('admin.flowers.index')" :active="route().current('admin.flowers.*')">
                                        🌸 Çiçekler
                                    </NavLink>
                                    <NavLink :href="route('admin.gifts.index')" :active="route().current('admin.gifts.*')">
                                        🎁 Hediyeler
                                    </NavLink>
                                    <NavLink :href="route('admin.flower-orders.index')" :active="route().current('admin.flower-orders.*')">
                                        📦 Siparişler
                                    </NavLink>
                                    <NavLink :href="route('admin.users.index')" :active="route().current('admin.users.*')">
                                        Kullanıcılar
                                    </NavLink>
                                    <NavLink :href="route('admin.dealers.index')" :active="route().current('admin.dealers.*')">
                                        Bayiler
                                    </NavLink>
                                    <NavLink :href="route('admin.events.index')" :active="route().current('admin.events.*')">
                                        Etkinlikler
                                    </NavLink>
                                    <NavLink :href="route('admin.seo-pages.index')" :active="route().current('admin.seo-pages.*')">
                                        SEO
                                    </NavLink>
                                    <NavLink :href="route('admin.partner-applications.index')" :active="route().current('admin.partner-applications.*')">
                                        Başvurular
                                    </NavLink>
                                </template>

                                <!-- Dealer Menu -->
                                <template v-else-if="$page.props.auth.roles.includes('dealer')">
                                    <NavLink :href="route('dealer.dashboard')" :active="route().current('dealer.dashboard')">
                                        Bayi Paneli
                                    </NavLink>
                                    <NavLink :href="route('dealer.invitations')" :active="route().current('dealer.invitations.*')">
                                        Davetiyeler
                                    </NavLink>
                                    <NavLink :href="route('dealer.sales')" :active="route().current('dealer.sales.*')">
                                        Satışlar
                                    </NavLink>
                                    <NavLink :href="route('dealer.payouts')" :active="route().current('dealer.payouts.*')">
                                        Ödemeler
                                    </NavLink>
                                </template>

                                <!-- Regular User Menu -->
                                <template v-else>
                                    <NavLink :href="route('dashboard')" :active="route().current('dashboard')">
                                        Dashboard
                                    </NavLink>
                                    <NavLink :href="route('events.create')" :active="route().current('events.create')">
                                        Etkinlik Oluştur
                                    </NavLink>
                                    <NavLink :href="route('guests.index')" :active="route().current('guests.index')">
                                        Davetliler
                                    </NavLink>
                                    <NavLink :href="route('billing.pricing')" :active="route().current('billing.pricing')" class="!text-transparent !bg-clip-text !bg-gradient-to-r !from-rose-500 !to-pink-500 !font-bold hover:!from-rose-600 hover:!to-pink-600">
                                        ⭐ Paket Yükselt
                                    </NavLink>
                                    <NavLink :href="route('album.index')" :active="route().current('album.index')">
                                        Düğün Albümü
                                    </NavLink>
                                    <NavLink :href="route('gifts.index')" :active="route().current('gifts.index')">
                                        Hediye & Takı
                                    </NavLink>
                                </template>
                            </div>
                        </div>

                        <div class="hidden sm:ms-6 sm:flex sm:items-center">
                            <!-- Settings Dropdown -->
                            <div class="relative ms-3">
                                <Dropdown align="right" width="48">
                                    <template #trigger>
                                        <span class="inline-flex rounded-md">
                                            <button
                                                type="button"
                                                class="inline-flex items-center gap-2 rounded-2xl border border-transparent bg-gradient-to-r from-rose-500 to-pink-500 px-4 py-2 text-sm font-bold leading-4 text-white transition-all duration-300 hover:shadow-lg hover:shadow-rose-200 hover:scale-105 focus:outline-none"
                                            >
                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                                </svg>
                                                {{ $page.props.auth.user.name }}

                                                <svg
                                                    class="-me-0.5 ms-2 h-4 w-4"
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    viewBox="0 0 20 20"
                                                    fill="currentColor"
                                                >
                                                    <path
                                                        fill-rule="evenodd"
                                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                        clip-rule="evenodd"
                                                    />
                                                </svg>
                                            </button>
                                        </span>
                                    </template>

                                    <template #content>
                                        <DropdownLink
                                            :href="route('profile.edit')"
                                        >
                                            Profile
                                        </DropdownLink>
                                        <DropdownLink
                                            :href="route('logout')"
                                            method="post"
                                            as="button"
                                        >
                                            Log Out
                                        </DropdownLink>
                                    </template>
                                </Dropdown>
                            </div>
                        </div>

                        <!-- Hamburger -->
                        <div class="-me-2 flex items-center sm:hidden">
                            <button
                                @click="
                                    showingNavigationDropdown =
                                        !showingNavigationDropdown
                                "
                                class="inline-flex items-center justify-center rounded-md p-2 text-gray-400 transition duration-150 ease-in-out hover:bg-gray-100 hover:text-gray-500 focus:bg-gray-100 focus:text-gray-500 focus:outline-none"
                            >
                                <svg
                                    class="h-6 w-6"
                                    stroke="currentColor"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        :class="{
                                            hidden: showingNavigationDropdown,
                                            'inline-flex':
                                                !showingNavigationDropdown,
                                        }"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M4 6h16M4 12h16M4 18h16"
                                    />
                                    <path
                                        :class="{
                                            hidden: !showingNavigationDropdown,
                                            'inline-flex':
                                                showingNavigationDropdown,
                                        }"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"
                                    />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Responsive Navigation Menu -->
                <div :class="{ block: showingNavigationDropdown, hidden: !showingNavigationDropdown }" class="sm:hidden">
                    <div class="space-y-1 pb-3 pt-2">
                        <!-- Admin Menu -->
                        <template v-if="$page.props.auth.roles.includes('admin')">
                            <ResponsiveNavLink :href="route('admin.dashboard')" :active="route().current('admin.dashboard')">
                                Dashboard
                            </ResponsiveNavLink>
                            <ResponsiveNavLink :href="route('admin.products.index')" :active="route().current('admin.products.*')">
                                Paketler
                            </ResponsiveNavLink>
                            <ResponsiveNavLink :href="route('admin.flowers.index')" :active="route().current('admin.flowers.*')">
                                🌸 Çiçekler
                            </ResponsiveNavLink>
                            <ResponsiveNavLink :href="route('admin.gifts.index')" :active="route().current('admin.gifts.*')">
                                🎁 Hediyeler
                            </ResponsiveNavLink>
                            <ResponsiveNavLink :href="route('admin.flower-orders.index')" :active="route().current('admin.flower-orders.*')">
                                📦 Siparişler
                            </ResponsiveNavLink>
                            <ResponsiveNavLink :href="route('admin.users.index')" :active="route().current('admin.users.*')">
                                Kullanıcılar
                            </ResponsiveNavLink>
                            <ResponsiveNavLink :href="route('admin.dealers.index')" :active="route().current('admin.dealers.*')">
                                Bayiler
                            </ResponsiveNavLink>
                            <ResponsiveNavLink :href="route('admin.events.index')" :active="route().current('admin.events.*')">
                                Etkinlikler
                            </ResponsiveNavLink>
                            <ResponsiveNavLink :href="route('admin.seo-pages.index')" :active="route().current('admin.seo-pages.*')">
                                SEO
                            </ResponsiveNavLink>
                        </template>

                        <!-- Dealer Menu -->
                        <template v-else-if="$page.props.auth.roles.includes('dealer')">
                            <ResponsiveNavLink :href="route('dealer.dashboard')" :active="route().current('dealer.dashboard')">
                                Bayi Paneli
                            </ResponsiveNavLink>
                            <ResponsiveNavLink :href="route('dealer.invitations')" :active="route().current('dealer.invitations.*')">
                                Davetiyeler
                            </ResponsiveNavLink>
                            <ResponsiveNavLink :href="route('dealer.sales')" :active="route().current('dealer.sales.*')">
                                Satışlar
                            </ResponsiveNavLink>
                            <ResponsiveNavLink :href="route('dealer.payouts')" :active="route().current('dealer.payouts.*')">
                                Ödemeler
                            </ResponsiveNavLink>
                        </template>

                        <!-- Regular User Menu -->
                        <template v-else>
                            <ResponsiveNavLink :href="route('dashboard')" :active="route().current('dashboard')">
                                Dashboard
                            </ResponsiveNavLink>
                            <ResponsiveNavLink :href="route('events.create')" :active="route().current('events.create')">
                                Etkinlik Oluştur
                            </ResponsiveNavLink>
                            <ResponsiveNavLink :href="route('guests.index')" :active="route().current('guests.index')">
                                Davetliler
                            </ResponsiveNavLink>
                            <ResponsiveNavLink :href="route('billing.pricing')" :active="route().current('billing.pricing')">
                                Paket Yükselt
                            </ResponsiveNavLink>
                        </template>
                    </div>

                    <!-- Responsive Settings Options -->
                    <div
                        class="border-t border-gray-200 pb-1 pt-4"
                    >
                        <div class="px-4">
                            <div
                                class="text-base font-medium text-gray-800"
                            >
                                {{ $page.props.auth.user.name }}
                            </div>
                            <div class="text-sm font-medium text-gray-500">
                                {{ $page.props.auth.user.email }}
                            </div>
                        </div>

                        <div class="mt-3 space-y-1">
                            <ResponsiveNavLink :href="route('profile.edit')">
                                Profile
                            </ResponsiveNavLink>
                            <ResponsiveNavLink
                                :href="route('logout')"
                                method="post"
                                as="button"
                            >
                                Log Out
                            </ResponsiveNavLink>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Page Heading -->
            <header
                class="bg-white/60 backdrop-blur-xl shadow-lg shadow-purple-100/50 border-b border-white/20"
                v-if="$slots.header"
            >
                <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                    <slot name="header" />
                </div>
            </header>

            <!-- Page Content -->
            <main>
                <slot />
            </main>
        </div>
    </div>
</template>>
