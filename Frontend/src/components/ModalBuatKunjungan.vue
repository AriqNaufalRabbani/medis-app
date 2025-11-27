<template>
  <q-dialog
    :model-value="modelValue"
    @update:model-value="emit('update:modelValue', $event)"
    persistent
  >
    <q-card style="width: 500px; max-width: 90vw; border-radius: 20px;">

      <!-- HEADER -->
      <q-card-section class="relative-position">
        <div class="text-h6 text-bold text-center q-mt-sm">
          BUAT KUNJUNGAN
        </div>

        <q-btn
          icon="close"
          flat
          round
          dense
          class="absolute-top-right q-ma-sm"
          @click="close"
        />
      </q-card-section>

      <!-- FORM -->
      <q-card-section>

        <!-- CARI PASIEN TITLE -->
        <div class="text-subtitle1 text-bold q-mb-sm">
          Cari Pasien
        </div>

        <!-- INPUT NO RM -->
        <q-input
          outlined
          dense
          placeholder="No Rekam Medik"
          v-model="noRm"
        >
          <template #append>
            <q-btn flat label="Cari" @click="cariPasien" class="text-primary" />
          </template>
        </q-input>

        <!-- Divider TIPIS seperti di screenshot -->
        <div class="q-my-md" style="border-bottom: 1px solid #ccc;"></div>

        <!-- DATA PASIEN TITLE -->
        <div class="text-subtitle1 text-bold q-mb-sm">
          Data Pasien
        </div>

        <div class="row q-col-gutter-sm">
          <div class="col-6">
            <q-input
              label="Nama Pasien"
              v-model="pasien.nama"
              disable
              filled
              dense
              input-style="background: #e6e6e6"
            />
          </div>

          <div class="col-6">
            <q-input
              label="NIK"
              v-model="pasien.nik"
              disable
              filled
              dense
              input-style="background: #e6e6e6"
            />
          </div>

          <div class="col-12">
            <q-input
              label="Alamat"
              v-model="pasien.alamat"
              disable
              type="textarea"
              autogrow
              filled
              dense
              input-style="background: #e6e6e6; min-height: 120px;"
            />
          </div>
        </div>

      </q-card-section>

      <!-- BUTTON -->
      <q-card-section class="flex flex-center q-mt-md q-mb-lg">
        <q-btn
          label="BUAT KUNJUNGAN"
          color="primary"
          class="q-px-xl"
          :disable="!pasien.nama"
          :loading="loading"
          style="border-radius: 10px; min-width: 200px;"
          @click="buatKunjungan"
        />
      </q-card-section>

    </q-card>
  </q-dialog>
</template>

<script setup lang="ts">
import { ref } from "vue";
import { Notify } from "quasar";
import { useApi } from "src/composables/useApi";

const props = defineProps({
  modelValue: Boolean
});

const emit = defineEmits(["update:modelValue", "saved"]);
const { api } = useApi();

const noRm = ref("");
const pasien = ref({ nama: "", nik: "", alamat: "" });
const loading = ref(false);

const close = () => emit("update:modelValue", false);

const cariPasien = async () => {
  if (!noRm.value) {
    return Notify.create({ message: "Isi No Rekam Medik", color: "orange" });
  }

  const { res, data } = await api(`/pasien/${noRm.value}`);

  if (!res.ok) {
    pasien.value = { nama: "", nik: "", alamat: "" };
    return Notify.create({ message: "Pasien tidak ditemukan", color: "red" });
  }

  pasien.value = data.pasien;
};

const buatKunjungan = async () => {
  loading.value = true;

  const { res, data } = await api("/kunjungan/create", {
    method: "POST",
    body: JSON.stringify({
      no_rm: noRm.value
    })
  });

  loading.value = false;

  if (!res.ok) {
    return Notify.create({ message: data.message, color: "red" });
  }

  Notify.create({ message: "Kunjungan berhasil dibuat", color: "green" });

  emit("saved");
  close();
};
</script>
