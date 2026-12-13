import api from './api';
export const getEvents = (params = {}, signal) => api.get('/eventos', { params, signal }).then(({ data }) => data.data);
export const getEvent = (id) => api.get(`/eventos/${id}`).then(({ data }) => data.data);
export const createEvent = (payload) => api.post('/eventos', payload).then(({ data }) => data.data);
export const updateEvent = (id, payload) => api.put(`/eventos/${id}`, payload).then(({ data }) => data.data);
export const deleteEvent = (id) => api.delete(`/eventos/${id}`);
export const getEventEnrollments = (id, params = {}) => api.get(`/eventos/${id}/inscritos`, { params }).then(({ data }) => data.data);
