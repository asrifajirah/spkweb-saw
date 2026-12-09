<script setup lang="ts">
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { Award, FileDown, FileSpreadsheet, Printer, Search } from 'lucide-vue-next';
import { ref, watch } from 'vue';

const props = defineProps<{
    hasil: {
        id: number;
        tanggal_perhitungan: string;
        details: Array<{
            id: number;
            kode_alternatif: string;
            nama_alternatif: string;
            nilai_preferensi: number;
            peringkat: number;
        }>;
    } | null;
    filters: { search: string };
}>();

const search = ref(props.filters.search);
let timer: ReturnType<typeof setTimeout>;
watch(search, (val) => {
    clearTimeout(timer);
    timer = setTimeout(() => {
        router.get('/perangkingan', { search: val }, { preserveState: true, replace: true });
    }, 300);
});

const rankBadgeClass = (rank: number) => {
    if (rank === 1) return 'bg-teal-700 text-white';
    if (rank === 2) return 'bg-zinc-800 text-white';
    if (rank === 3) return 'bg-zinc-200 text-zinc-800';
    return 'bg-zinc-100 text-zinc-600';
};

const printPage = () => window.print();
</script>

<template>
    <AppLayout>
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4 print:hidden">
            <div>
                <h1 class="text-xl font-semibold text-zinc-900">Hasil Perangkingan</h1>
                <p class="mt-1 text-sm text-zinc-500">Urutan peringkat alternatif berdasarkan perhitungan SAW terakhir.</p>
            </div>
            <div v-if="hasil" class="flex flex-wrap items-center gap-2">
                <button
                    type="button"
                    @click="printPage"
                    class="inline-flex items-center gap-1.5 rounded-md border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-700 hover:bg-zinc-50"
                >
                    <Printer class="h-4 w-4" />
                    <span>Cetak</span>
                </button>
                <a
                    :href="`/laporan/${hasil.id}/pdf`"
                    class="inline-flex items-center gap-1.5 rounded-md border border-zinc-300 bg-white px-3 py-2 text-xs font-medium text-zinc-700 hover:bg-zinc-50"
                >
                    <FileDown class="h-4 w-4" />
                    <span>Export PDF</span>
                </a>
                <a
                    :href="`/laporan/${hasil.id}/excel`"
                    class="inline-flex items-center gap-1.5 rounded-md bg-teal-700 px-3 py-2 text-xs font-medium text-white hover:bg-teal-800"
                >
                    <FileSpreadsheet class="h-4 w-4" />
                    <span>Export Excel</span>
                </a>
            </div>
        </div>

        <div v-if="hasil">
            <div class="mb-4 flex items-center justify-between gap-4 print:hidden">
                <div class="relative w-full max-w-xs">
                    <Search class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400" />
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Cari kode atau nama alternatif"
                        class="block w-full rounded-md border border-zinc-300 bg-white py-2 pl-9 pr-3 text-sm focus:border-teal-700 focus:outline-none focus:ring-1 focus:ring-teal-700"
                    />
                </div>
                <Link :href="`/perhitungan/${hasil.id}`" class="text-xs font-medium text-teal-700 hover:text-teal-800">
                    Lihat detail perhitungan
                </Link>
            </div>

            <div class="overflow-hidden rounded-xl border border-zinc-200 bg-white">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-zinc-200 bg-zinc-50 text-xs font-medium text-zinc-500">
                        <tr>
                            <th class="px-4 py-3 w-28">Peringkat</th>
                            <th class="px-4 py-3 w-32">Kode</th>
                            <th class="px-4 py-3">Nama Alternatif</th>
                            <th class="px-4 py-3 text-right w-44">Nilai Preferensi (Vi)</th>
                            <th class="px-4 py-3 w-36">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 tabular-nums">
                        <tr v-for="row in hasil.details" :key="row.id" :class="row.peringkat === 1 ? 'bg-teal-50/40' : ''">
                            <td class="px-4 py-3">
                                <span :class="['inline-flex items-center gap-1 rounded px-2.5 py-0.5 text-xs font-semibold', rankBadgeClass(row.peringkat)]">
                                    <Award v-if="row.peringkat <= 3" class="h-3.5 w-3.5" />
                                    <span>#{{ row.peringkat }}</span>
                                </span>
                            </td>
                            <td class="px-4 py-3 font-mono text-xs text-zinc-700">{{ row.kode_alternatif }}</td>
                            <td class="px-4 py-3 font-medium text-zinc-900">{{ row.nama_alternatif }}</td>
                            <td class="px-4 py-3 text-right font-semibold text-zinc-900">{{ Number(row.nilai_preferensi).toFixed(6) }}</td>
                            <td class="px-4 py-3 text-xs text-zinc-600">
                                {{ row.peringkat === 1 ? 'Rekomendasi Terbaik' : `Peringkat ${row.peringkat}` }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div v-else class="rounded-xl border border-dashed border-zinc-300 bg-white p-10 text-center text-sm text-zinc-500">
            Belum ada hasil perangkingan. Silakan jalankan perhitungan di menu
            <Link href="/perhitungan" class="font-medium text-teal-700 hover:underline">Perhitungan SAW</Link>.
        </div>
    </AppLayout>
</template>
