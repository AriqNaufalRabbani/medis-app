<template>
  <q-dialog
    :model-value="modelValue"
    @update:model-value="emit('update:modelValue', $event)"
    persistent
  >

    <q-card style="width: 500px; max-width: 90vw; border-radius: 20px;">

      <!-- HEADER -->
      <q-card-section class="row items-center justify-between">
        <div class="text-h6 text-bold full-width text-center">
          TAMBAH PASIEN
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
      <q-card-section class="q-gutter-md">

        <!-- No Rekam Medik (disabled) -->
        <q-input
          label="No. Rekam Medik"
          v-model="noRm"
          filled
          readonly
          dense
          color="grey"
          class="text-grey-7"
        />

        <!-- Nama + NIK -->
        <div class="row q-col-gutter-sm">
          <div class="col-6">
            <q-input
              label="Nama Pasien"
              v-model="form.nama"
              outlined
              dense
              required
            />
          </div>

          <div class="col-6">
            <q-input
              label="NIK"
              v-model="form.nik"
              outlined
              dense
              required
            />
          </div>
          <div class="col-12">
            <!-- Alamat -->
            <q-input
              label="Alamat"
              v-model="form.alamat"
              type="textarea"
              autogrow
              outlined
              dense
              required
              input-style="min-height: 100px;"
            />
          </div>
        </div>

      </q-card-section>

      <!-- SIMPAN -->
      <q-card-section class="flex flex-center q-mt-md">
        <q-btn
          label="SIMPAN"
          color="primary"
          unelevated
          class="q-px-xl"
          style="border-radius: 10px;"
          :loading="loading"
          @click="simpan"
        />
      </q-card-section>

    </q-card>
  </q-dialog>
</template>

<script setup lang="ts">
import { ref, watch } from 'vue';
import { Notify } from 'quasar';
import { useApi } from 'src/composables/useApi';

const props = defineProps({
  modelValue: Boolean
});

const emit = defineEmits(["update:modelValue", "saved"]);

const { api } = useApi();
const loading = ref(false);

// RM otomatis (ditampilkan, dibuat backend)
const noRm = ref("Auto Generate");

const form = ref({
  nama: "",
  nik: "",
  alamat: "",
});

watch(() => props.modelValue, (val) => {
  if (val) {
    form.value = { nama: "", nik: "", alamat: "" };
    noRm.value = "Auto Generate";
  }
});

const simpan = async () => {
  loading.value = true;

  const { res, data } = await api("/pasien/register", {
    method: "POST",
    body: JSON.stringify({
      nama: form.value.nama,
      nik: form.value.nik,
      alamat: form.value.alamat,
    })
  });

  loading.value = false;

  if (!res.ok) {
    Notify.create({
      message: data.message || "Gagal menyimpan pasien",
      color: "red"
    });
    return;
  }

  Notify.create({
    message: "Pasien berhasil ditambahkan",
    color: "green"
  });

  emit("saved");
  emit("update:modelValue", false);
};

const close = () => emit("update:modelValue", false);
</script>
