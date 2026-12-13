export const validateDni = (value = '') => /^\d{8}$/.test(value.trim());
export const validateEmail = (value = '') => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value.trim());
export const validateRequired = (values, fields) => fields.reduce((errors, field) => {
  if (!String(values[field] ?? '').trim()) errors[field] = 'Este campo es obligatorio.';
  return errors;
}, {});
export const validateEventForm = (values) => {
  const errors = validateRequired(values, ['nombre', 'descripcion', 'tipo_evento', 'modalidad', 'fecha_inicio', 'fecha_fin', 'lugar', 'organizador', 'capacidad', 'estado']);
  if (values.fecha_inicio && values.fecha_fin && new Date(values.fecha_fin) <= new Date(values.fecha_inicio)) errors.fecha_fin = 'Debe ser posterior a la fecha de inicio.';
  if (values.capacidad !== '' && values.capacidad !== null && values.capacidad !== undefined && (!Number.isInteger(Number(values.capacidad)) || Number(values.capacidad) < 1)) errors.capacidad = 'Ingresa un entero positivo.';
  return errors;
};
export const validateParticipantForm = (values) => {
  const errors = validateRequired(values, ['dni', 'nombres', 'apellidos', 'correo', 'telefono', 'tipo_participante', 'programa_dependencia']);
  if (values.dni && !validateDni(values.dni)) errors.dni = 'El DNI debe contener 8 dígitos.';
  if (values.correo && !validateEmail(values.correo)) errors.correo = 'Ingresa un correo válido.';
  return errors;
};
