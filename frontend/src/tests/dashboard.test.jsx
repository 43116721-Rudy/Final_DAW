import { fireEvent, render, screen } from '@testing-library/react';
import { MemoryRouter } from 'react-router-dom';
import {
  AcademicCalendar,
  AcademicMetrics,
  EditorialHero,
  EventAgenda,
  EventAgendaItem,
  ParticipationSummary,
  RecentActivity,
} from '../components/dashboard/dashboard';

const renderRouter = (ui) => render(<MemoryRouter>{ui}</MemoryRouter>);
const today = new Date();
const date = `${today.getFullYear()}-${String(today.getMonth() + 1).padStart(2, '0')}-${String(today.getDate()).padStart(2, '0')}`;
const event = {
  id_evento: 7,
  nombre: 'Encuentro de prueba',
  tipo_evento: 'Taller',
  estado: 'Programado',
  fecha_inicio: `${date} 10:00:00`,
  lugar: 'Sala 1',
  capacidad: 10,
  inscritos: 9,
};

describe('Componentes del dashboard', () => {
  test('renderiza hero, métricas y agenda con evento', () => {
    renderRouter(<><EditorialHero /><AcademicMetrics metrics={{ eventos_registrados: 4, participantes_registrados: 8, inscripciones_realizadas: 12, proximos_eventos: 2 }} /><EventAgenda events={[event]} /><EventAgendaItem event={event} /></>);
    expect(screen.getByRole('link', { name: /explorar eventos/i })).toBeInTheDocument();
    expect(screen.getByRole('img', { name: /arco de piedra/i })).toHaveAttribute('src', '/Final_DAW/juli.jpg');
    expect(screen.getByText('12')).toBeInTheDocument();
    expect(screen.getAllByText('Encuentro de prueba').length).toBeGreaterThan(0);
    expect(screen.getAllByRole('link', { name: /ver detalle de encuentro/i }).length).toBeGreaterThan(0);
  });

  test('muestra agenda vacía y calendario con navegación y evento seleccionado', () => {
    renderRouter(<><EventAgenda /><AcademicCalendar events={[event]} /></>);
    expect(screen.getByText('Agenda en construcción')).toBeInTheDocument();
    expect(screen.getByText('1 evento')).toBeInTheDocument();
    fireEvent.click(screen.getByRole('button', { name: 'Mes siguiente' }));
    fireEvent.click(screen.getByRole('button', { name: 'Mes anterior' }));
  });

  test('renderiza participación y actividad con datos y estados vacíos', () => {
    renderRouter(<><ParticipationSummary data={[{ tipo: 'Estudiante', total: 3 }, { tipo: 'Docente', total: 1 }]} topEvents={[{ id_evento: 1, nombre: 'Evento destacado', ocupacion: 75 }]} /><RecentActivity activities={[{ id: 1, tipo: 'InscripciÃ³n confirmada', titulo: 'Una inscripción', fecha: `${date} 10:00:00` }, { id: 2, tipo: 'Participante registrado', titulo: 'Una persona', fecha: `${date} 10:00:00` }, { id: 3, tipo: 'Evento creado', titulo: 'Una agenda', fecha: `${date} 10:00:00` }]} /><RecentActivity /></>);
    expect(screen.getByText('Evento destacado')).toBeInTheDocument();
    expect(screen.getByText('InscripciÃ³n confirmada')).toBeInTheDocument();
    expect(screen.getByText('Sin actividad reciente')).toBeInTheDocument();
  });
});
