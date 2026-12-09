<script setup lang="ts">
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
import { Eye, FileDown, FileSpreadsheet } from 'lucide-vue-next';

defineProps<{
    riwayat: {
        data: Array<{
            id: number;
            tanggal_perhitungan: string;
            total_alternatif: number;
            total_kriteria: number;
            details: Array<{
                kode_alternatif: string;
                nama_alternatif: string;
                nilai_preferensi: number;
                peringkat: number;
            }>;
        }>;
    };
}>();
</script>

<template>
    <AppLayout>
        <div class="mb-6">
            <h1 class="text-xl font-semibold text-zinc-900">Laporan Hasil Perhitungan</h1>
            <p class="mt-1 text-sm text-zinc-500">Unduh laporan lengkap dalam format PDF atau Excel, atau tinjau rincian perhitungan.</p>
        </div>

        <div class="overflow-hidden rounded-xl border border-zinc-200 bg-white">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-zinc-200 bg-zinc-50 text-xs font-medium text-zinc-500">
                        <tr>
                            <th class="px-4 py-3">ID</th>
                            <th class="px-4 py-3">Tanggal Perhitungan</th>
                            <th class="px-4 py-3">Peringkat #1</th>
                            <th class="px-4 py-3 text-right">Data</th>
                            <th class="px-4 py-3 text-right">Ekspor & Detail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 tabular-nums">
                        <tr v-for="item in riwayat.data" :key="item.id" class="hover:bg-zinc-50/70">
                            <td class="px-4 py-3 font-mono text-xs font-medium text-zinc-700">#{{ item.id }}</td>
                            <td class="px-4 py-3 text-zinc-700">{{ new Date(item.tanggal_perhitungan).toLocaleString('id-ID') }}</td>
                            <td class="px-4 py-3 font-medium text-zinc-900">
                                <span v-if="item.details[0]">
                                    {{ item.details[0].kode_alternatif }} — {{ item.details[0].nama_alternatif }}
                                    <span class="ml-1 text-xs text-teal-700">({{ Number(item.details[0].nilai_preferensi).toFixed(4) }})</span>
                                </span>
                                <span v-else>-</span>
                            </td>
                            <td class="px-4 py-3 text-right text-xs text-zinc-500">
                                {{ item.total_alternatif }} Alt · {{ item.total_kriteria }} Krit
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <Link
                                        :href="`/perhitungan/${item.id}`"
                                        class="inline-flex items-center gap-1 rounded border border-zinc-300 px-2.5 py-1 text-xs font-medium text-zinc-700 hover:bg-zinc-50"
                                    >
                                        <Eye class="h-3.5 w-3.5" />
                                        <span>Detail</span>
                                    </Link>
                                    <a
                                        :href="`/laporan/${item.id}/pdf`"
                                        class="inline-flex items-center gap-1 rounded border border-zinc-300 px-2.5 py-1 text-xs font-medium text-zinc-700 hover:bg-zinc-50"
                                    >
                                        <FileDown class="h-3.5 w-3.5" />
                                        <span>PDF</span>
                                    </a>
                                    <a
                                        :href="`/laporan/${item.id}/excel`"
                                        class="inline-flex items-center gap-1 rounded bg-teal-700 px-2.5 py-1 text-xs font-medium text-white hover:bg-teal-800"
                                    >
                                        <FileSpreadsheet class="h-3.5 w-3.5" />
                                        <span>Excel</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!riwayat.data.length">
                            <td colspan="5" class="px-4 py-10 text-center text-sm text-zinc-500">
                                Belum ada laporan perhitungan yang tersimpan.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AppLayout>
</template>
