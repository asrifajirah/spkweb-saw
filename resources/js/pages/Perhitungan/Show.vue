<script setup lang="ts">
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
import { ArrowLeft, FileDown, FileSpreadsheet, Printer } from 'lucide-vue-next';

defineProps<{
    hasil: {
        id: number;
        tanggal_perhitungan: string;
        total_alternatif: number;
        total_kriteria: number;
        snapshot_data: {
            kriterias?: Array<{
                id: number;
                kode_kriteria: string;
                nama_kriteria: string;
                bobot_awal: number;
                bobot_normalisasi: number;
                atribut: string;
            }>;
        };
        details: Array<{
            id: number;
            kode_alternatif: string;
            nama_alternatif: string;
            nilai_preferensi: number;
            peringkat: number;
            detail_normalisasi: Array<{
                kode_kriteria: string;
                nilai_asli: number;
                rij: number;
                wj: number;
                terbobot: number;
            }>;
        }>;
    };
}>();

const printPage = () => window.print();
</script>

<template>
    <AppLayout>
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4 print:hidden">
            <div class="flex items-center gap-3">
                <Link href="/perhitungan" class="rounded-md border border-zinc-300 p-2 text-zinc-600 hover:bg-zinc-100">
                    <ArrowLeft class="h-4 w-4" />
                </Link>
                <div>
                    <h1 class="text-xl font-semibold text-zinc-900">Detail Perhitungan #{{ hasil.id }}</h1>
                    <p class="mt-0.5 text-xs text-zinc-500">
                        {{ new Date(hasil.tanggal_perhitungan).toLocaleString('id-ID') }} · {{ hasil.total_alternatif }} Alternatif · {{ hasil.total_kriteria }} Kriteria
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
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

        <div class="space-y-6">
            <section class="rounded-xl border border-zinc-200 bg-white p-5">
                <h2 class="text-base font-semibold text-zinc-900">Hasil Perangkingan & Rincian Perkalian (wj × rij)</h2>
                <div class="mt-3 overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-zinc-200 bg-zinc-50 text-xs font-medium text-zinc-500">
                            <tr>
                                <th class="px-3 py-2.5 w-20">Peringkat</th>
                                <th class="px-3 py-2.5">Alternatif</th>
                                <th class="px-3 py-2.5">Rincian (wj × rij)</th>
                                <th class="px-3 py-2.5 text-right">Total (Vi)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100 tabular-nums">
                            <tr v-for="d in hasil.details" :key="d.id" :class="d.peringkat === 1 ? 'bg-teal-50/40' : ''">
                                <td class="px-3 py-3 font-semibold" :class="d.peringkat === 1 ? 'text-teal-800' : 'text-zinc-700'">
                                    #{{ d.peringkat }}
                                </td>
                                <td class="px-3 py-3 font-medium text-zinc-900">
                                    <span class="font-mono text-xs text-zinc-500">{{ d.kode_alternatif }}</span>
                                    <span class="ml-2">{{ d.nama_alternatif }}</span>
                                </td>
                                <td class="px-3 py-3 text-xs text-zinc-600">
                                    <div class="flex flex-wrap gap-2">
                                        <span
                                            v-for="r in d.detail_normalisasi"
                                            :key="r.kode_kriteria"
                                            class="rounded border border-zinc-200 bg-zinc-50 px-2 py-0.5"
                                        >
                                            {{ r.kode_kriteria }}: {{ Number(r.wj).toFixed(3) }} × {{ Number(r.rij).toFixed(3) }} = {{ Number(r.terbobot).toFixed(4) }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-3 py-3 text-right font-semibold text-zinc-900">
                                    {{ Number(d.nilai_preferensi).toFixed(6) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </AppLayout>
</template>
