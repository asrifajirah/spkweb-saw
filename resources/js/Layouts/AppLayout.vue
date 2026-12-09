<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import {
    BarChart3,
    Calculator,
    CheckCircle2,
    ClipboardCheck,
    FileSpreadsheet,
    LayoutDashboard,
    ListChecks,
    LogOut,
    Menu,
    Scale,
    SlidersHorizontal,
    User,
    X,
    AlertCircle,
} from 'lucide-vue-next';
import { computed, ref } from 'vue';

const page = usePage();
const mobileMenuOpen = ref(false);

const user = computed(() => page.props.auth?.user as { name: string; username: string; email: string } | null);
const flashSuccess = computed(() => (page.props.flash as { success?: string })?.success);
const flashError = computed(() => (page.props.flash as { error?: string })?.error);

const navItems = [
    { label: 'Dashboard', href: '/dashboard', icon: LayoutDashboard, match: '/dashboard' },
    { label: 'Data Alternatif', href: '/alternatif', icon: ListChecks, match: '/alternatif' },
    { label: 'Data Kriteria', href: '/kriteria', icon: SlidersHorizontal, match: '/kriteria' },
    { label: 'Penilaian', href: '/penilaian', icon: ClipboardCheck, match: '/penilaian' },
    { label: 'Perhitungan SAW', href: '/perhitungan', icon: Calculator, match: '/perhitungan' },
    { label: 'Hasil Perangkingan', href: '/perangkingan', icon: BarChart3, match: '/perangkingan' },
    { label: 'Laporan', href: '/laporan', icon: FileSpreadsheet, match: '/laporan' },
];

const isActive = (match: string) => page.url.startsWith(match);

const logout = () => {
    router.post('/logout');
};
</script>

<template>
    <div class="min-h-screen bg-zinc-50 text-zinc-900 antialiased">
        <!-- Mobile Header -->
        <header class="sticky top-0 z-30 flex h-14 items-center justify-between border-b border-zinc-200 bg-white px-4 lg:hidden">
            <Link href="/dashboard" class="flex items-center gap-2.5 font-semibold tracking-tight text-zinc-900">
                <span class="flex h-7 w-7 items-center justify-center rounded-md bg-teal-700 text-white">
                    <Scale class="h-4 w-4" :stroke-width="1.75" />
                </span>
                <span>SPK SAW</span>
            </Link>
            <button
                type="button"
                @click="mobileMenuOpen = !mobileMenuOpen"
                class="rounded-md p-2 text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900"
                aria-label="Toggle menu"
            >
                <X v-if="mobileMenuOpen" class="h-5 w-5" />
                <Menu v-else class="h-5 w-5" />
            </button>
        </header>

        <!-- Mobile Drawer -->
        <div
            v-if="mobileMenuOpen"
            class="fixed inset-0 z-40 bg-zinc-900/30 lg:hidden"
            @click="mobileMenuOpen = false"
        />
        <aside
            :class="[
                'fixed inset-y-0 left-0 z-50 flex w-64 flex-col border-r border-zinc-200 bg-white transition-transform duration-200 ease-out lg:translate-x-0',
                mobileMenuOpen ? 'translate-x-0' : '-translate-x-full',
            ]"
        >
            <div class="flex h-14 items-center gap-2.5 border-b border-zinc-200 px-5">
                <span class="flex h-7 w-7 items-center justify-center rounded-md bg-teal-700 text-white">
                    <Scale class="h-4 w-4" :stroke-width="1.75" />
                </span>
                <span class="text-sm font-semibold tracking-tight text-zinc-900">SPK Metode SAW</span>
            </div>

            <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4">
                <Link
                    v-for="item in navItems"
                    :key="item.href"
                    :href="item.href"
                    @click="mobileMenuOpen = false"
                    :class="[
                        'flex items-center gap-2.5 rounded-md px-3 py-2 text-sm font-medium transition-colors duration-150',
                        isActive(item.match)
                            ? 'bg-teal-50 text-teal-800'
                            : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900',
                    ]"
                >
                    <component
                        :is="item.icon"
                        class="h-4 w-4 shrink-0"
                        :class="isActive(item.match) ? 'text-teal-700' : 'text-zinc-400'"
                        :stroke-width="1.75"
                    />
                    <span>{{ item.label }}</span>
                </Link>
            </nav>

            <div class="border-t border-zinc-200 p-3 space-y-1">
                <Link
                    href="/profil"
                    @click="mobileMenuOpen = false"
                    :class="[
                        'flex items-center gap-2.5 rounded-md px-3 py-2 text-sm font-medium transition-colors duration-150',
                        isActive('/profil')
                            ? 'bg-teal-50 text-teal-800'
                            : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900',
                    ]"
                >
                    <User class="h-4 w-4 shrink-0 text-zinc-400" :stroke-width="1.75" />
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-medium text-zinc-900">{{ user?.name }}</p>
                        <p class="truncate text-xs text-zinc-500">@{{ user?.username }}</p>
                    </div>
                </Link>

                <button
                    type="button"
                    @click="logout"
                    class="flex w-full items-center gap-2.5 rounded-md px-3 py-2 text-sm font-medium text-zinc-600 transition-colors duration-150 hover:bg-red-50 hover:text-red-700 active:scale-[0.98]"
                >
                    <LogOut class="h-4 w-4 shrink-0 text-zinc-400" :stroke-width="1.75" />
                    <span>Logout</span>
                </button>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="lg:pl-64">
            <div class="mx-auto max-w-6xl px-4 py-6 sm:px-6 lg:px-8">
                <!-- Flash Messages -->
                <div
                    v-if="flashSuccess"
                    class="mb-6 flex items-center gap-2.5 rounded-lg border border-teal-200 bg-teal-50 px-4 py-3 text-sm text-teal-900"
                >
                    <CheckCircle2 class="h-4 w-4 shrink-0 text-teal-700" />
                    <span>{{ flashSuccess }}</span>
                </div>

                <div
                    v-if="flashError"
                    class="mb-6 flex items-center gap-2.5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900"
                >
                    <AlertCircle class="h-4 w-4 shrink-0 text-red-700" />
                    <span>{{ flashError }}</span>
                </div>

                <slot />
            </div>
        </main>
    </div>
</template>
