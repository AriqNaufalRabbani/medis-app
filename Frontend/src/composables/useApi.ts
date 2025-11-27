export function useApi() {
  const baseUrl = "http://127.0.0.1:8000/api";

  const api = async (url: string, options: RequestInit = {}) => {
    const token = localStorage.getItem("token"); // <-- token selalu fresh

    const headers: any = {
      "Content-Type": "application/json",
      ...(token ? { Authorization: `Bearer ${token}` } : {})
    };

    const res = await fetch(baseUrl + url, {
      ...options,
      headers,
    });

    const data = await res.json();
    return { res, data };
  };

  return { api };
}
