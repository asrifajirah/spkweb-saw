<script setup lang="ts">
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { AlertCircle, Calculator, Save } from 'lucide-vue-next';
import { ref } from 'vue';

defineProps<{
    preview: {
        kriterias: Array<{
            id: number;
            kode_kriteria: string;
            nama_kriteria: string;
            bobot_awal: number;
            bobot_normalisasi: number;
            atribut: 'benefit' | 'cost';
        }>;
        alternatifs: Array<{
            id: number;
            kode_alternatif: string;
            nama_alternatif: string;
        }>;
        total_bobot_awal: number;
        matriks_keputusan: Record<number, Record<number, number>>;
        min_max: Record<number, { max: number; min: number }>;
        matriks_normalisasi: Record<number, Record<number, number>>;
        ranking: Array<{
            alternatif_id: number;
            kode_alternatif: string;
            nama_alternatif: string;
            nilai_preferensi: number;
            peringkat: number;
        }>;
    } | null;
    calculationError: string | null;
    riwayat: Array<{
        id: number;
        tanggal_perhitungan: string;
        total_alternatif: number;
        total_kriteria: number;
    }>;
}>();

const processing = ref(false);

const runAndSave = () => {
    processing.value = true;
    router.post('/perhitungan', {}, {
        onFinish: () => {
            processing.value = false;
        },
    });
};
</script>

<template>
    <AppLayout>
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-semibold text-zinc-900">Proses Perhitungan SAW</h1>
                <p class="mt-1 text-sm text-zinc-500">Tahapan perhitungan Simple Additive Weighting dari data terbaru Anda.</p>
            </div>
            <button
                v-if="preview"
                type="button"
                :disabled="processing"
                @click="runAndSave"
                class="inline-flex items-center gap-2 rounded-md bg-teal-700 px-4 py-2 text-sm font-medium text-white hover:bg-teal-800 disabled:opacity-50 active:scale-[0.98]"
            >
                <Save class="h-4 w-4" />
                <span>{{ processing ? 'Menyimpan...' : 'Hitung & Simpan Hasil' }}</span>
            </button>
        </div>

        <div v-if="calculationError" class="rounded-xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-900">
            <div class="flex items-start gap-3">
                <AlertCircle class="mt-0.5 h-5 w-5 shrink-0 text-amber-700" />
                <div>
                    <p class="font-semibold">Perhitungan belum dapat dijalankan</p>
                    <p class="mt-1">{{ calculationError }}</p>
                </div>
            </div>
        </div>

        <div v-else-if="preview" class="space-y-6">
            <!-- 1 & 2. Bobot Kriteria & Normalisasi Bobot -->
            <section class="rounded-xl border border-zinc-200 bg-white p-5">
                <h2 class="text-base font-semibold text-zinc-900">1. Data Bobot & Normalisasi Bobot (wj = Wj / ΣWj)</h2>
                <div class="mt-3 overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-zinc-200 bg-zinc-50 text-xs font-medium text-zinc-500">
                            <tr>
                                <th class="px-3 py-2.5">Kode</th>
                                <th class="px-3 py-2.5">Nama Kriteria</th>
                                <th class="px-3 py-2.5">Atribut</th>
                                <th class="px-3 py-2.5 text-right">Bobot Awal (Wj)</th>
                                <th class="px-3 py-2.5 text-right">Bobot Normalisasi (wj)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100 tabular-nums">
                            <tr v-for="k in preview.kriterias" :key="k.id">
                                <td class="px-3 py-2.5 font-mono text-xs font-medium">{{ k.kode_kriteria }}</td>
                                <td class="px-3 py-2.5">{{ k.nama_kriteria }}</td>
                                <td class="px-3 py-2.5 capitalize">{{ k.atribut }}</td>
                                <td class="px-3 py-2.5 text-right">{{ k.bobot_awal }}</td>
                                <td class="px-3 py-2.5 text-right font-medium text-teal-800">{{ k.bobot_normalisasi.toFixed(6) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- 3 & 4. Matriks Keputusan & Min/Max -->
            <section class="rounded-xl border border-zinc-200 bg-white p-5">
                <h2 class="text-base font-semibold text-zinc-900">2. Matriks Keputusan (X) & Nilai Maksimum / Minimum</h2>
                <div class="mt-3 overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-zinc-200 bg-zinc-50 text-xs font-medium text-zinc-500">
                            <tr>
                                <th class="px-3 py-2.5">Alternatif</th>
                                <th v-for="k in preview.kriterias" :key="k.id" class="px-3 py-2.5 text-right">{{ k.kode_kriteria }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100 tabular-nums">
                            <tr v-for="alt in preview.alternatifs" :key="alt.id">
                                <td class="px-3 py-2.5 font-medium">{{ alt.kode_alternatif }} — {{ alt.nama_alternatif }}</td>
                                <td v-for="k in preview.kriterias" :key="k.id" class="px-3 py-2.5 text-right">
                                    {{ preview.matriks_keputusan[alt.id][k.id] }}
                                </td>
                            </tr>
                        </tbody>
                        <tfoot class="border-t border-zinc-200 bg-zinc-50 text-xs font-semibold tabular-nums">
                            <tr>
                                <td class="px-3 py-2 text-zinc-600">Nilai Maksimum (max)</td>
                                <td v-for="k in preview.kriterias" :key="k.id" class="px-3 py-2 text-right text-zinc-900">
                                    {{ preview.min_max[k.id].max }}
                                </td>
                            </tr>
                            <tr>
                                <td class="px-3 py-2 text-zinc-600">Nilai Minimum (min)</td>
                                <td v-for="k in preview.kriterias" :key="k.id" class="px-3 py-2 text-right text-zinc-900">
                                    {{ preview.min_max[k.id].min }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </section>

            <!-- 5. Matriks Normalisasi -->
            <section class="rounded-xl border border-zinc-200 bg-white p-5">
                <h2 class="text-base font-semibold text-zinc-900">3. Matriks Normalisasi (R = [rij])</h2>
                <p class="mt-1 text-xs text-zinc-500">Benefit: rij = xij / max(xij) · Cost: rij = min(xij) / xij</p>
                <div class="mt-3 overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-zinc-200 bg-zinc-50 text-xs font-medium text-zinc-500">
                            <tr>
                                <th class="px-3 py-2.5">Alternatif</th>
                                <th v-for="k in preview.kriterias" :key="k.id" class="px-3 py-2.5 text-right">{{ k.kode_kriteria }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100 tabular-nums">
                            <tr v-for="alt in preview.alternatifs" :key="alt.id">
                                <td class="px-3 py-2.5 font-medium">{{ alt.kode_alternatif }} — {{ alt.nama_alternatif }}</td>
                                <td v-for="k in preview.kriterias" :key="k.id" class="px-3 py-2.5 text-right">
                                    {{ preview.matriks_normalisasi[alt.id][k.id].toFixed(4) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- 6 & 7. Preferensi & Hasil Akhir -->
            <section class="rounded-xl border border-zinc-200 bg-white p-5">
                <h2 class="text-base font-semibold text-zinc-900">4. Nilai Preferensi (Vi = Σ(wj × rij)) & Peringkat</h2>
                <div class="mt-3 overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-zinc-200 bg-zinc-50 text-xs font-medium text-zinc-500">
                            <tr>
                                <th class="px-3 py-2.5 w-24">Peringkat</th>
                                <th class="px-3 py-2.5 w-28">Kode</th>
                                <th class="px-3 py-2.5">Nama Alternatif</th>
                                <th class="px-3 py-2.5 text-right">Nilai Preferensi (Vi)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100 tabular-nums">
                            <tr v-for="row in preview.ranking" :key="row.alternatif_id" :class="row.peringkat === 1 ? 'bg-teal-50/50' : ''">
                                <td class="px-3 py-2.5 font-semibold" :class="row.peringkat === 1 ? 'text-teal-800' : 'text-zinc-700'">
                                    #{{ row.peringkat }}
                                </td>
                                <td class="px-3 py-2.5 font-mono text-xs">{{ row.kode_alternatif }}</td>
                                <td class="px-3 py-2.5 font-medium text-zinc-900">{{ row.nama_alternatif }}</td>
                                <td class="px-3 py-2.5 text-right font-semibold" :class="row.peringkat === 1 ? 'text-teal-800' : 'text-zinc-900'">
                                    {{ row.nilai_preferensi.toFixed(6) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <!-- Riwayat -->
        <div v-if="riwayat.length" class="mt-6 rounded-xl border border-zinc-200 bg-white p-5">
            <h2 class="text-base font-semibold text-zinc-900">Riwayat Perhitungan Tersimpan</h2>
            <div class="mt-3 divide-y divide-zinc-100">
                <Link
                    v-for="item in riwayat"
                    :key="item.id"
                    :href="`/perhitungan/${item.id}`"
                    class="flex items-center justify-between py-2.5 text-sm hover:bg-zinc-50"
                >
                    <span class="font-medium text-zinc-900">Perhitungan #{{ item.id }}</span>
                    <span class="text-xs text-zinc-500">{{ new Date(item.tanggal_perhitungan).toLocaleString('id-ID') }}</span>
                </Link>
            </div>
        </div>
    </AppLayout>
</template>
