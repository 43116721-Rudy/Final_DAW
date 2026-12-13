import { render, screen } from '@testing-library/react';
import userEvent from '@testing-library/user-event';
import { MemoryRouter } from 'react-router-dom';
import { ConfirmDialog, EmptyState, ErrorState, LoadingState } from '../components/common/common';
import { EventCard, EventForm, EventTable } from '../components/eventos/EventComponents';
import { EnrollmentTable, ParticipantForm } from '../components/participantes/ParticipantComponents';

const event = { id_evento: 1, nombre: 'Foro de conocimiento', descripcion: 'Una experiencia académica.', tipo_evento: 'Conferencia', modalidad: 'Presencial', fecha_inicio: '2027-01-15 10:00:00', fecha_fin: '2027-01-15 12:00:00', lugar: 'Auditorio', organizador: 'UNALBE', capacidad: 30, estado: 'Programado', inscritos: 4, cupos_disponibles: 26 };
const renderRouter = (ui) => render(<MemoryRouter>{ui}</MemoryRouter>);

describe('Componentes de interfaz', () => {
  test('PC01 renderiza EventCard con datos y acción', () => { renderRouter(<EventCard event={event} />); expect(screen.getByText('Foro de conocimiento')).toBeInTheDocument(); expect(screen.getByRole('link', { name: /ver detalle/i })).toBeInTheDocument(); });
  test('PC02 renderiza EventTable', () => { renderRouter(<EventTable events={[event]} />); expect(screen.getByRole('table')).toBeInTheDocument(); expect(screen.queryByText('Auditorio')).not.toBeInTheDocument(); expect(screen.getByText('Conferencia')).toBeInTheDocument(); });
  test('PC03 muestra validación de EventForm', async () => { const user = userEvent.setup(); renderRouter(<EventForm onSubmit={jest.fn()} />); await user.click(screen.getByRole('button', { name: /guardar evento/i })); expect(screen.getAllByText('Este campo es obligatorio.').length).toBeGreaterThan(3); });
  test('PC04 envía EventForm válido', async () => { const user = userEvent.setup(); const onSubmit = jest.fn(); renderRouter(<EventForm onSubmit={onSubmit} />); await user.type(screen.getByLabelText('Nombre del evento'), 'Taller de prueba'); await user.type(screen.getByLabelText('Descripción'), 'Descripción de prueba'); await user.type(screen.getByLabelText('Inicio'), '2027-01-15T10:00'); await user.type(screen.getByLabelText('Fin'), '2027-01-15T12:00'); await user.type(screen.getByLabelText('Lugar o plataforma'), 'Sala 1'); await user.type(screen.getByLabelText('Organizador o responsable'), 'UNALBE'); await user.click(screen.getByRole('button', { name: /guardar evento/i })); expect(onSubmit).toHaveBeenCalled(); });
  test('PC06 controla diálogo de confirmación', async () => { const user = userEvent.setup(); const confirm = jest.fn(); renderRouter(<ConfirmDialog open title="Confirmar" message="¿Continuar?" onConfirm={confirm} onCancel={jest.fn()} />); await user.click(screen.getByRole('button', { name: /confirmar/i })); expect(confirm).toHaveBeenCalled(); });
  test('PC07 muestra carga, vacío y error accesibles', () => { render(<><LoadingState /><EmptyState /><ErrorState message="Fallo de API" /></>); expect(screen.getByRole('status')).toBeInTheDocument(); expect(screen.getByText('Fallo de API')).toBeInTheDocument(); });
  test('PC09 valida ParticipantForm', async () => { const user = userEvent.setup(); renderRouter(<ParticipantForm onSubmit={jest.fn()} />); await user.type(screen.getByLabelText('DNI'), '123'); await user.click(screen.getByRole('button', { name: /registrar participante/i })); expect(screen.getByText('El DNI debe contener 8 dígitos.')).toBeInTheDocument(); });
  test('PC10 muestra relación de inscritos', () => { renderRouter(<EnrollmentTable enrollments={[{ id_inscripcion: 1, nombres: 'María', apellidos: 'Quispe', dni: '70000001', tipo_participante: 'Estudiante', correo: 'maria@example.test', fecha_inscripcion: '2027-01-01' }]} />); expect(screen.getByText('María Quispe')).toBeInTheDocument(); });
});
