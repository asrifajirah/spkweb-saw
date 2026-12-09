<script setup lang="ts">
import AppLayout from '@/Layouts/AppLayout.vue';
import { router, useForm } from '@inertiajs/vue3';
import { CheckCircle2, AlertCircle, Pencil, Trash2, X } from 'lucide-vue-next';
import { ref } from 'vue';

interface Alternatif {
    id: number;
    kode_alternatif: string;
    nama_alternatif: string;
}

interface Kriteria {
    id: number;
    kode_kriteria: string;
    nama_kriteria: string;
    atribut: 'benefit' | 'cost';
}

const props = defineProps<{
    alternatifs: Alternatif[];
    kriterias: Kriteria[];
    matrix: Record<number, Record<number, number>>;
    isComplete: boolean;
}>();

const modalOpen = ref(false);
const selectedAlt = ref<Alternatif | null>(null);

const form = useForm<{
    alternatif_id: number | null;
    nilai: Record<number, number | string>;
}>({
    alternatif_id: null,
    nilai: {},
});

const openInput = (alt: Alternatif) => {
    selectedAlt.value = alt;
    form.alternatif_id = alt.id;
    const values: Record<number, number | string> = {};
    for (const k of props.kriterias) {
        values[k.id] = props.matrix[alt.id]?.[k.id] ?? '';
    }
    form.nilai = values;
    form.clearErrors();
    modalOpen.value = true;
};

const submit = () => {
    form.post('/penilaian', {
        onSuccess: () => (modalOpen.value = false),
    });
};

const clearAlt = (alt: Alternatif) => {
    if (confirm(`Hapus seluruh nilai untuk ${alt.kode_alternatif} — ${alt.nama_alternatif}?`)) {
        router.delete(`/penilaian/${alt.id}`);
    }
};
</script>

<template>
    <AppLayout>
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-semibold text-zinc-900">Penilaian Alternatif (Matriks Keputusan)</h1>
                <p class="mt-1 text-sm text-zinc-500">Input nilai setiap alternatif terhadap seluruh kriteria sebelum melakukan perhitungan SAW.</p>
            </div>
            <div
                :class="[
                    'inline-flex items-center gap-2 rounded-md border px-3 py-1.5 text-xs font-medium',
                    isComplete
                        ? 'border-teal-200 bg-teal-50 text-teal-800'
                        : 'border-amber-200 bg-amber-50 text-amber-800',
                ]"
            >
                <CheckCircle2 v-if="isComplete" class="h-4 w-4" />
                <AlertCircle v-else class="h-4 w-4" />
                <span>{{ isComplete ? 'Matriks penilaian lengkap' : 'Penilaian belum lengkap' }}</span>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl border border-zinc-200 bg-white">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-zinc-200 bg-zinc-50 text-xs font-medium text-zinc-500">
                        <tr>
                            <th class="px-4 py-3">Alternatif</th>
                            <th v-for="k in kriterias" :key="k.id" class="px-4 py-3 text-right">
                                <div>{{ k.kode_kriteria }}</div>
                                <div class="font-normal text-zinc-400">{{ k.nama_kriteria }}</div>
                            </th>
                            <th class="px-4 py-3 text-right w-28">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 tabular-nums">
                        <tr v-for="alt in alternatifs" :key="alt.id" class="hover:bg-zinc-50/70">
                            <td class="px-4 py-3">
                                <span class="font-mono text-xs font-semibold text-zinc-900">{{ alt.kode_alternatif }}</span>
                                <span class="ml-2 font-medium text-zinc-800">{{ alt.nama_alternatif }}</span>
                            </td>
                            <td v-for="k in kriterias" :key="k.id" class="px-4 py-3 text-right text-zinc-700">
                                <span v-if="matrix[alt.id]?.[k.id] !== undefined">{{ matrix[alt.id][k.id] }}</span>
                                <span v-else class="text-xs text-red-500">Kosong</span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex items-center gap-1">
                                    <button
                                        type="button"
                                        @click="openInput(alt)"
                                        class="rounded p-1.5 text-zinc-500 hover:bg-zinc-100 hover:text-zinc-900"
                                        aria-label="Input nilai"
                                    >
                                        <Pencil class="h-4 w-4" />
                                    </button>
                                    <button
                                        type="button"
                                        @click="clearAlt(alt)"
                                        class="rounded p-1.5 text-zinc-500 hover:bg-red-50 hover:text-red-700"
                                        aria-label="Hapus nilai"
                                    >
                                        <Trash2 class="h-4 w-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!alternatifs.length || !kriterias.length">
                            <td :colspan="kriterias.length + 2" class="px-4 py-10 text-center text-sm text-zinc-500">
                                Pastikan data alternatif dan kriteria sudah tersedia.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Input Nilai -->
        <div v-if="modalOpen && selectedAlt" class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-900/40 p-4">
            <div class="w-full max-w-md rounded-xl border border-zinc-200 bg-white p-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-semibold text-zinc-900">
                        Penilaian: {{ selectedAlt.kode_alternatif }} — {{ selectedAlt.nama_alternatif }}
                    </h2>
                    <button type="button" @click="modalOpen = false" class="rounded p-1 text-zinc-400 hover:text-zinc-700">
                        <X class="h-4 w-4" />
                    </button>
                </div>

                <form @submit.prevent="submit" class="mt-4 space-y-3">
                    <div v-for="k in kriterias" :key="k.id">
                        <label class="flex items-center justify-between text-sm font-medium text-zinc-700">
                            <span>{{ k.kode_kriteria }} — {{ k.nama_kriteria }}</span>
                            <span class="text-xs font-normal text-zinc-400">{{ k.atribut }}</span>
                        </label>
                        <input
                            v-model.number="form.nilai[k.id]"
                            type="number"
                            step="any"
                            min="0"
                            required
                            class="mt-1 block w-full rounded-md border border-zinc-300 px-3 py-2 text-sm tabular-nums focus:border-teal-700 focus:outline-none focus:ring-1 focus:ring-teal-700"
                        />
                    </div>

                    <div class="flex justify-end gap-2 pt-3">
                        <button
                            type="button"
                            @click="modalOpen = false"
                            class="rounded-md border border-zinc-300 px-4 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-50"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="rounded-md bg-teal-700 px-4 py-2 text-sm font-medium text-white hover:bg-teal-800 disabled:opacity-50 active:scale-[0.98]"
                        >
                            Simpan Penilaian
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>
