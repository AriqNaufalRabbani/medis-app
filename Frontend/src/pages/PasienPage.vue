<template>
  <div class="window-height bg-blue flex flex-center">
    <div class="content-box">
      <!-- Logo -->
      <div class="text-center text-h4 text-bold q-mb-lg">
        Med<span style="color: #00c853">s</span>in
      </div>

      <!-- Tombol -->
      <div class="row q-gutter-sm q-mb-md">
        <q-btn color="primary" label="Tambah Pasien" class="btn-large" unelevated
        @click="showAdd = true" />

        <q-btn color="green" label="Buat Kunjungan" class="btn-large" unelevated
        @click="showVisit = true" />
      </div>

      <!-- Tabel -->
      <q-table :rows="rows" row-key="id" :columns="columns" flat bordered 
        separator="horizontal" class="q-mt-md" />
    </div>
  </div>
  <ModalTambahPasien v-model="showAdd"
      @saved="loadPasien" />
  <ModalBuatKunjungan v-model="showVisit"
      @saved="loadPasien" />
</template>

<script setup lang="ts">
import type { QTableColumn } from 'quasar';
import { Notify } from 'quasar';
import { ref, onMounted } from "vue";
import { useApi } from "src/composables/useApi";
import ModalTambahPasien from 'src/components/ModalTambahPasien.vue';
import ModalBuatKunjungan from 'src/components/ModalBuatKunjungan.vue';

interface PasienData {
  no_rm: string;
  nama: string;
  nik: string;
  alamat: string;
  kunjungan: number;
}

const showAdd = ref(false);
const showVisit = ref(false);

const { api } = useApi();
const rows = ref([]);

// tabel columns
const columns: QTableColumn[] = [
  { name: "no_rm", label: "NO REKAM MEDIK", field: "no_rm", align: "left" },
  { name: "nama", label: "NAMA PASIEN", field: "nama", align: "left" },
  { name: "nik", label: "NIK", field: "nik", align: "left" },
  { name: "alamat", label: "ALAMAT", field: "alamat", align: "left" },
  { name: "kunjungan_count", label: "JML KUNJUNGAN", field: "kunjungan_count", align: "center" }
];

const loadPasien = async () => {
  const { res, data } = await api("/kunjungan/list");

  if (!res.ok) {
    Notify.create({
      message: "Gagal memuat data pasien",
      color: "red"
    });
    return;
  }

  rows.value = data;
};

onMounted(() => {
  loadPasien();
});

</script>

<style scoped>
.bg-blue {
  background: #005bd4;
}

.content-box {
  width: 80%;
  max-width: 1100px;
  background: white;
  padding: 40px;
  border-radius: 20px;
  min-height: 80%;
}

.btn-large {
  padding: 10px 20px;
  font-weight: bold;
}
</style>
