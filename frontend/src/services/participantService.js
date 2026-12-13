import api from './api';
export const getParticipants = (params = {}, signal) => api.get('/participantes', { params, signal }).then(({ data }) => data.data);
export const getParticipant = (id) => api.get(`/participantes/${id}`).then(({ data }) => data.data);
export const createParticipant = (payload) => api.post('/participantes', payload).then(({ data }) => data.data);
export const getParticipantEnrollments = (id) => api.get(`/participantes/${id}/inscripciones`).then(({ data }) => data.data);
