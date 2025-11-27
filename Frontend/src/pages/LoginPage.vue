<template>
  <div class="flex flex-center window-height bg-login">
    <q-card flat bordered class="q-pa-xl card-login">
      <div class="text-center text-h5 text-bold q-mb-lg">
        Medsin
      </div>
      <q-form @submit="onLogin" class="q-gutter-md">
        <q-input
          v-model="email"
          label="Email"
          type="email"
          outlined
          :disable="loading"
          required
        />
  
        <q-input
          outlined
          type="password"
          v-model="password"
          label="Password"
        />
  
        <q-btn
          label="Login"
          color="primary"
          class="full-width q-mt-lg"
          @click="onLogin"
        />
      </q-form>
    </q-card>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { useAuth } from 'src/composables/useAuth';

const email = ref('');
const password = ref('');
const router = useRouter();
const { login, loading } = useAuth();

const onLogin = async () => {
  const success = await login(email.value, password.value);

  if (success) {
    router.push('/pasien'); // setelah login masuk ke halaman pasien
  }
};
</script>

<style scoped>
.bg-login {
  background: #006ad4;
}

.card-login {
  width: 350px;
  background: white;
  border-radius: 10px;
}
</style>
