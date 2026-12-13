import { availableSeats, formatDate, occupancy } from '../utils/formatters';
import { validateDni, validateEmail, validateEventForm, validateParticipantForm } from '../utils/validators';

describe('Reglas de validación y datos', () => {
  test('PU01/PU02 valida DNI de ocho dígitos', () => { expect(validateDni('70000001')).toBe(true); expect(validateDni('123')).toBe(false); expect(validateDni('1234567A')).toBe(false); });
  test('PU03 valida el formato de correo', () => { expect(validateEmail('persona@example.test')).toBe(true); expect(validateEmail('correo-invalido')).toBe(false); });
  test('PU04 detecta campos obligatorios vacíos', () => { expect(Object.keys(validateParticipantForm({ dni: '', nombres: '', apellidos: '', correo: '', telefono: '', tipo_participante: 'Estudiante', programa_dependencia: '' }))).toEqual(expect.arrayContaining(['dni', 'nombres', 'correo'])); });
  test('PU05 valida capacidad positiva y fechas del evento', () => { const base = { nombre: 'Evento', descripcion: 'Descripción', tipo_evento: 'Taller', modalidad: 'Virtual', fecha_inicio: '2027-01-01T10:00', fecha_fin: '2027-01-01T09:00', lugar: 'Sala virtual', organizador: 'UNALBE', capacidad: 0, estado: 'Programado' }; const errors = validateEventForm(base); expect(errors.fecha_fin).toBeTruthy(); expect(errors.capacidad).toBeTruthy(); });
  test('PU06 formatea fechas en español', () => { expect(formatDate('2027-01-15 10:00:00')).toMatch(/15/); });
  test('PU09 calcula cupos y porcentaje sin superar 100', () => { expect(availableSeats({ capacidad: 10, inscritos: 7 })).toBe(3); expect(occupancy({ capacidad: 10, inscritos: 12 })).toBe(100); });
});
