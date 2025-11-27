import { ref } from 'vue';
import { useQuasar } from 'quasar';

export function useAuth() {
  const $q = useQuasar();
  const loading = ref(false);

  const login = async (email: string, password: string) => {
    try {
      loading.value = true;

      const res = await fetch("http://127.0.0.1:8000/api/login", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ email, password }),
      });

      const data = await res.json();

      if (!res.ok) {
        $q.notify({
          message: data.message || "Login gagal",
          color: "red",
          icon: "warning",
        });
        return false;
      }

      // Simpan token ke localStorage
      localStorage.setItem("token", data.token);
      localStorage.setItem("user", JSON.stringify(data.user));

      $q.notify({
        message: "Login berhasil!",
        color: "green",
        icon: "check",
      });

      return true;

    } catch (err) {
      console.error(err);
      $q.notify({
        message: "Terjadi kesalahan jaringan",
        color: "red",
        icon: "error",
      });
      return false;
    } finally {
      loading.value = false;
    }
  };

  return {
    loading,
    login,
  };
}
