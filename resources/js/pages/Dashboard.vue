<script setup lang="ts">
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
import {
    BarElement,
    CategoryScale,
    Chart as ChartJS,
    LinearScale,
    Tooltip,
} from 'chart.js';
import { BarChart3, Calculator, ClipboardCheck, ListChecks, SlidersHorizontal } from 'lucide-vue-next';
import { onMounted, ref } from 'vue';

ChartJS.register(CategoryScale, LinearScale, BarElement, Tooltip);

interface DetailItem {
    id: number;
    kode_alternatif: string;
    nama_alternatif: string;
    nilai_preferensi: number;
    peringkat: number;
}

const props = defineProps<{
    stats: {
        total_alternatif: number;
        total_kriteria: number;
        total_penilaian: number;
        total_perhitungan: number;
    };
    latestCalculation: {
        id: number;
        tanggal_perhitungan: string;
        details: DetailItem[];
    } | null;
    recentCalculations: Array<{
        id: number;
        tanggal_perhitungan: string;
        total_alternatif: number;
        total_kriteria: number;
    }>;
}>();

const chartCanvas = ref<HTMLCanvasElement | null>(null);

onMounted(() => {
    if (!chartCanvas.value || !props.latestCalculation?.details?.length) return;

    const labels = props.latestCalculation.details.map((d) => `${d.kode_alternatif}`);
    const values = props.latestCalculation.details.map((d) => Number(d.nilai_preferensi));

    new ChartJS(chartCanvas.value, {
        type: 'bar',
        data: {
            labels,
            datasets: [
                {
                    label: 'Nilai Preferensi (Vi)',
                    data: values,
                    backgroundColor: values.map((_, idx) => (idx === 0 ? '#0f766e' : '#a1a1aa')),
                    borderRadius: 6,
                    barThickness: 32,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 1,
                    grid: { color: '#f4f4f5' },
                },
                x: {
                    grid: { display: false },
                },
            },
        },
    });
});
</script>

<template>
    <AppLayout>
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-semibold text-zinc-900">Dashboard</h1>
                <p class="mt-1 text-sm text-zinc-500">Ringkasan data dan hasil perhitungan SAW akun Anda.</p>
            </div>
            <Link
                href="/perhitungan"
                class="inline-flex items-center gap-2 rounded-md bg-teal-700 px-4 py-2 text-sm font-medium text-white hover:bg-teal-800 active:scale-[0.98]"
            >
                <Calculator class="h-4 w-4" />
                <span>Proses Perhitungan</span>
            </Link>
        </div>

        <!-- Stats -->
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl border border-zinc-200 bg-white p-5">
                <div class="flex items-center justify-between text-zinc-500">
                    <span class="text-xs font-medium">Total Alternatif</span>
                    <ListChecks class="h-4 w-4 text-zinc-400" />
                </div>
                <p class="mt-2 text-2xl font-semibold tabular-nums text-zinc-900">{{ stats.total_alternatif }}</p>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-5">
                <div class="flex items-center justify-between text-zinc-500">
                    <span class="text-xs font-medium">Total Kriteria</span>
                    <SlidersHorizontal class="h-4 w-4 text-zinc-400" />
                </div>
                <p class="mt-2 text-2xl font-semibold tabular-nums text-zinc-900">{{ stats.total_kriteria }}</p>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-5">
                <div class="flex items-center justify-between text-zinc-500">
                    <span class="text-xs font-medium">Total Penilaian</span>
                    <ClipboardCheck class="h-4 w-4 text-zinc-400" />
                </div>
                <p class="mt-2 text-2xl font-semibold tabular-nums text-zinc-900">{{ stats.total_penilaian }}</p>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-5">
                <div class="flex items-center justify-between text-zinc-500">
                    <span class="text-xs font-medium">Jumlah Perhitungan</span>
                    <BarChart3 class="h-4 w-4 text-zinc-400" />
                </div>
                <p class="mt-2 text-2xl font-semibold tabular-nums text-zinc-900">{{ stats.total_perhitungan }}</p>
            </div>
        </div>

        <!-- Chart & Recent -->
        <div class="mt-6 grid gap-6 lg:grid-cols-12">
            <div class="rounded-xl border border-zinc-200 bg-white p-6 lg:col-span-7">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-base font-semibold text-zinc-900">Grafik Perangkingan Terakhir</h2>
                    <Link v-if="latestCalculation" :href="`/perhitungan/${latestCalculation.id}`" class="text-xs font-medium text-teal-700 hover:text-teal-800">
                        Lihat rincian
                    </Link>
                </div>
                <div v-if="latestCalculation?.details?.length" class="h-64">
                    <canvas ref="chartCanvas" />
                </div>
                <div v-else class="flex h-64 items-center justify-center rounded-lg border border-dashed border-zinc-200 text-sm text-zinc-500">
                    Belum ada perhitungan yang disimpan.
                </div>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-6 lg:col-span-5">
                <h2 class="text-base font-semibold text-zinc-900">Aktivitas Perhitungan Terbaru</h2>
                <div v-if="recentCalculations.length" class="mt-4 divide-y divide-zinc-100">
                    <Link
                        v-for="item in recentCalculations"
                        :key="item.id"
                        :href="`/perhitungan/${item.id}`"
                        class="flex items-center justify-between py-3 text-sm hover:bg-zinc-50"
                    >
                        <div>
                            <p class="font-medium text-zinc-900">Perhitungan #{{ item.id }}</p>
                            <p class="text-xs text-zinc-500">{{ new Date(item.tanggal_perhitungan).toLocaleString('id-ID') }}</p>
                        </div>
                        <span class="text-xs tabular-nums text-zinc-600">{{ item.total_alternatif }} Alt · {{ item.total_kriteria }} Krit</span>
                    </Link>
                </div>
                <p v-else class="mt-4 text-sm text-zinc-500">Belum ada riwayat perhitungan.</p>
            </div>
        </div>
    </AppLayout>
</template>
