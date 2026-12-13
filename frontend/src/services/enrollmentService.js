import api from './api';
export const getEnrollments = (eventId) => api.get('/inscripciones', { params: eventId ? { evento: eventId } : {} }).then(({ data }) => data.data);
export const createEnrollment = (payload) => api.post('/inscripciones', payload).then(({ data }) => data.data);
