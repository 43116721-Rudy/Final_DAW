import api from './api';
export const getDashboard = (signal) => api.get('/dashboard', { signal }).then(({ data }) => data.data);
