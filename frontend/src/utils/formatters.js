export const formatDate = (value) => value ? new Intl.DateTimeFormat('es-PE', { day: '2-digit', month: 'short', year: 'numeric' }).format(new Date(value.replace(' ', 'T'))) : '—';
export const formatDateLong = (value) => value ? new Intl.DateTimeFormat('es-PE', { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' }).format(new Date(value.replace(' ', 'T'))) : '—';
export const formatTime = (value) => value ? new Intl.DateTimeFormat('es-PE', { hour: '2-digit', minute: '2-digit' }).format(new Date(value.replace(' ', 'T'))) : '—';
export const formatDateTimeInput = (value) => value ? value.replace(' ', 'T').slice(0, 16) : '';
export const occupancy = (event) => Math.min(100, Math.round((Number(event?.inscritos || 0) / Math.max(1, Number(event?.capacidad || 1))) * 100));
export const availableSeats = (event) => Math.max(0, Number(event?.cupos_disponibles ?? Number(event?.capacidad || 0) - Number(event?.inscritos || 0)));
export const initials = (value = '') => value.split(' ').filter(Boolean).slice(0, 2).map((part) => part[0]).join('').toUpperCase();
