<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    ArrowRight,
    BarChart3,
    Calculator,
    ClipboardCheck,
    FileSpreadsheet,
    ListChecks,
    Scale,
    SlidersHorizontal,
} from 'lucide-vue-next';
import { computed } from 'vue';

const page = usePage();
const isAuthenticated = computed(() => Boolean(page.props.auth?.user));

const features = [
    {
        title: 'Manajemen Alternatif',
        desc: 'Kelola daftar kandidat atau opsi keputusan dengan kode unik per akun.',
        icon: ListChecks,
    },
    {
        title: 'Manajemen Kriteria & Bobot',
        desc: 'Tentukan kriteria Benefit atau Cost beserta bobot awal dan normalisasi otomatis.',
        icon: SlidersHorizontal,
    },
    {
        title: 'Matriks Penilaian',
        desc: 'Input dan perbarui nilai setiap alternatif terhadap seluruh kriteria secara terstruktur.',
        icon: ClipboardCheck,
    },
    {
        title: 'Perhitungan Otomatis',
        desc: 'Normalisasi matriks keputusan dan kalkulasi nilai preferensi secara akurat di backend.',
        icon: Calculator,
    },
    {
        title: 'Hasil Perangkingan',
        desc: 'Urutan peringkat objektif dari nilai tertinggi hingga terendah lengkap dengan grafik.',
        icon: BarChart3,
    },
    {
        title: 'Laporan PDF & Excel',
        desc: 'Cetak atau unduh laporan lengkap hasil perhitungan dalam format PDF dan XLSX.',
        icon: FileSpreadsheet,
    },
];

const steps = [
    {
        step: '1',
        title: 'Normalisasi Bobot',
        formula: 'wj = Wj / ΣWj',
        desc: 'Setiap bobot awal dibagi dengan total seluruh bobot agar jumlah bobot normalisasi tepat bernilai 1.',
    },
    {
        step: '2',
        title: 'Matriks Keputusan',
        formula: 'X = [xij]',
        desc: 'Menyusun nilai setiap alternatif terhadap masing-masing kriteria yang telah ditentukan.',
    },
    {
        step: '3',
        title: 'Normalisasi Matriks',
        formula: 'rij = xij / max(xij)  |  min(xij) / xij',
        desc: 'Kriteria Benefit dimaksimalkan terhadap nilai tertinggi; kriteria Cost diminimalkan terhadap nilai terendah.',
    },
    {
        step: '4',
        title: 'Nilai Preferensi & Peringkat',
        formula: 'Vi = Σ(wj × rij)',
        desc: 'Menjumlahkan hasil kali bobot normalisasi dengan nilai normalisasi matriks untuk menentukan peringkat akhir.',
    },
];
</script>

<template>
    <div class="min-h-screen bg-zinc-50 text-zinc-900 antialiased">
        <!-- Navbar -->
        <header class="sticky top-0 z-30 border-b border-zinc-200 bg-white/95 backdrop-blur">
            <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6">
                <Link href="/" class="flex items-center gap-2.5 font-semibold tracking-tight text-zinc-900">
                    <span class="flex h-8 w-8 items-center justify-center rounded-md bg-teal-700 text-white">
                        <Scale class="h-4 w-4" :stroke-width="1.75" />
                    </span>
                    <span>SPK Metode SAW</span>
                </Link>

                <nav class="hidden items-center gap-6 text-sm font-medium text-zinc-600 md:flex">
                    <a href="#beranda" class="hover:text-zinc-900">Beranda</a>
                    <a href="#tentang-saw" class="hover:text-zinc-900">Tentang SAW</a>
                    <a href="#fitur" class="hover:text-zinc-900">Fitur</a>
                </nav>

                <div class="flex items-center gap-2.5">
                    <template v-if="isAuthenticated">
                        <Link
                            href="/dashboard"
                            class="inline-flex items-center gap-1.5 rounded-md bg-teal-700 px-3.5 py-2 text-sm font-medium text-white transition-colors hover:bg-teal-800 active:scale-[0.98]"
                        >
                            <span>Buka Dashboard</span>
                            <ArrowRight class="h-4 w-4" />
                        </Link>
                    </template>
                    <template v-else>
                        <Link
                            href="/login"
                            class="rounded-md px-3.5 py-2 text-sm font-medium text-zinc-700 transition-colors hover:bg-zinc-100 hover:text-zinc-900"
                        >
                            Login
                        </Link>
                        <Link
                            href="/register"
                            class="rounded-md bg-teal-700 px-3.5 py-2 text-sm font-medium text-white transition-colors hover:bg-teal-800 active:scale-[0.98]"
                        >
                            Register
                        </Link>
                    </template>
                </div>
            </div>
        </header>

        <!-- Hero Section -->
        <section id="beranda" class="border-b border-zinc-200 bg-white">
            <div class="mx-auto grid max-w-6xl gap-12 px-4 py-16 sm:px-6 lg:grid-cols-12 lg:items-center lg:py-24">
                <div class="lg:col-span-6">
                    <h1 class="text-3xl font-semibold tracking-tight text-zinc-900 sm:text-4xl lg:text-[42px] lg:leading-[1.15]">
                        Sistem Pendukung Keputusan Metode SAW
                    </h1>
                    <p class="mt-4 max-w-xl text-base leading-relaxed text-zinc-600">
                        Platform multi-pengguna untuk menyusun kriteria, menilai alternatif, dan menghitung peringkat keputusan secara matematis menggunakan metode Simple Additive Weighting.
                    </p>
                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <Link
                            :href="isAuthenticated ? '/dashboard' : '/register'"
                            class="inline-flex items-center gap-2 rounded-md bg-teal-700 px-5 py-2.5 text-sm font-medium text-white transition-colors hover:bg-teal-800 active:scale-[0.98]"
                        >
                            <span>Mulai Sekarang</span>
                            <ArrowRight class="h-4 w-4" />
                        </Link>
                        <a
                            href="#tentang-saw"
                            class="inline-flex items-center rounded-md border border-zinc-300 bg-white px-5 py-2.5 text-sm font-medium text-zinc-700 transition-colors hover:bg-zinc-50"
                        >
                            Pelajari Metode SAW
                        </a>
                    </div>
                </div>

                <!-- Analytical Preview Card -->
                <div class="lg:col-span-6">
                    <div class="overflow-hidden rounded-xl border border-zinc-200 bg-zinc-50 p-4 sm:p-5">
                        <div class="mb-3 flex items-center justify-between border-b border-zinc-200 pb-3">
                            <span class="text-xs font-medium text-zinc-500">Simulasi Matriks & Peringkat SAW</span>
                            <span class="rounded bg-teal-50 px-2 py-0.5 text-xs font-medium text-teal-800">Vi = Σ(wj × rij)</span>
                        </div>
                        <div class="overflow-x-auto rounded-lg border border-zinc-200 bg-white">
                            <table class="w-full text-left text-xs">
                                <thead class="border-b border-zinc-200 bg-zinc-50 text-zinc-600">
                                    <tr>
                                        <th class="px-3 py-2.5 font-medium">Peringkat</th>
                                        <th class="px-3 py-2.5 font-medium">Alternatif</th>
                                        <th class="px-3 py-2.5 text-right font-medium">C1 (Cost)</th>
                                        <th class="px-3 py-2.5 text-right font-medium">C2 (Benefit)</th>
                                        <th class="px-3 py-2.5 text-right font-medium">Nilai Vi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-zinc-100 tabular-nums">
                                    <tr class="bg-teal-50/50">
                                        <td class="px-3 py-2.5 font-semibold text-teal-800">#1</td>
                                        <td class="px-3 py-2.5 font-medium text-zinc-900">A3 — Laptop Gamma</td>
                                        <td class="px-3 py-2.5 text-right text-zinc-600">0.667</td>
                                        <td class="px-3 py-2.5 text-right text-zinc-600">1.000</td>
                                        <td class="px-3 py-2.5 text-right font-semibold text-teal-800">0.8200</td>
                                    </tr>
                                    <tr>
                                        <td class="px-3 py-2.5 font-medium text-zinc-500">#2</td>
                                        <td class="px-3 py-2.5 font-medium text-zinc-900">A1 — Laptop Alpha</td>
                                        <td class="px-3 py-2.5 text-right text-zinc-600">0.800</td>
                                        <td class="px-3 py-2.5 text-right text-zinc-600">0.500</td>
                                        <td class="px-3 py-2.5 text-right font-medium text-zinc-900">0.6400</td>
                                    </tr>
                                    <tr>
                                        <td class="px-3 py-2.5 font-medium text-zinc-500">#3</td>
                                        <td class="px-3 py-2.5 font-medium text-zinc-900">A2 — Laptop Beta</td>
                                        <td class="px-3 py-2.5 text-right text-zinc-600">1.000</td>
                                        <td class="px-3 py-2.5 text-right text-zinc-600">0.250</td>
                                        <td class="px-3 py-2.5 text-right font-medium text-zinc-900">0.6250</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section id="fitur" class="mx-auto max-w-6xl px-4 py-16 sm:px-6">
            <div class="max-w-2xl">
                <h2 class="text-2xl font-semibold tracking-tight text-zinc-900">Fitur Utama Sistem</h2>
                <p class="mt-2 text-sm text-zinc-600">
                    Setiap pengguna memiliki ruang kerja terisolasi untuk mengelola data dan perhitungan secara mandiri.
                </p>
            </div>

            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <div
                    v-for="feature in features"
                    :key="feature.title"
                    class="rounded-xl border border-zinc-200 bg-white p-5"
                >
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg border border-zinc-200 bg-zinc-50 text-teal-700">
                        <component :is="feature.icon" class="h-4 w-4" :stroke-width="1.75" />
                    </div>
                    <h3 class="mt-4 text-base font-semibold text-zinc-900">{{ feature.title }}</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-zinc-600">{{ feature.desc }}</p>
                </div>
            </div>
        </section>

        <!-- Tentang SAW Section -->
        <section id="tentang-saw" class="border-t border-zinc-200 bg-white">
            <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6">
                <div class="max-w-2xl">
                    <h2 class="text-2xl font-semibold tracking-tight text-zinc-900">Tahapan Perhitungan Metode SAW</h2>
                    <p class="mt-2 text-sm text-zinc-600">
                        Simple Additive Weighting mencari penjumlahan terbobot dari rating kinerja pada setiap alternatif di semua atribut.
                    </p>
                </div>

                <div class="mt-10 grid gap-5 sm:grid-cols-2">
                    <div
                        v-for="item in steps"
                        :key="item.step"
                        class="rounded-xl border border-zinc-200 bg-zinc-50 p-5"
                    >
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-sm font-semibold text-zinc-900">{{ item.step }}. {{ item.title }}</span>
                            <code class="rounded border border-zinc-200 bg-white px-2 py-0.5 text-xs text-teal-800">{{ item.formula }}</code>
                        </div>
                        <p class="mt-2.5 text-sm leading-relaxed text-zinc-600">{{ item.desc }}</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="border-t border-zinc-200 bg-zinc-50 py-8">
            <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 px-4 text-xs text-zinc-500 sm:flex-row sm:px-6">
                <span>SPK Metode Simple Additive Weighting (SAW)</span>
                <span>Laravel 13 · Vue 3 · Inertia.js</span>
            </div>
        </footer>
    </div>
</template>
