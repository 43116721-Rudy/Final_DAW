import axios from 'axios';

const api = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL || '/Final_DAW/api',
  timeout: 10000,
  headers: { 'Content-Type': 'application/json; charset=utf-8', Accept: 'application/json' },
});

api.interceptors.response.use((response) => response, (error) => {
  const payload = error.response?.data?.error;
  const normalized = new Error(payload?.message || (error.code === 'ECONNABORTED' ? 'La solicitud tardó demasiado.' : 'No se pudo conectar con la API.'));
  normalized.status = error.response?.status;
  normalized.details = payload?.details || {};
  return Promise.reject(normalized);
});

export default api;
