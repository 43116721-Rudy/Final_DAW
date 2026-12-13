import { render, screen } from '@testing-library/react';
import { MemoryRouter } from 'react-router-dom';
import { EventFilters } from '../components/eventos/EventComponents';
import { ParticipantTable } from '../components/participantes/ParticipantComponents';

describe('Tablas y filtros secundarios', () => {
  test('renderiza participantes y filtros de eventos', () => {
    const onChange = jest.fn();
    render(<MemoryRouter><ParticipantTable participants={[{ id_participante: 1, nombres: 'Ana', apellidos: 'Lima', dni: '70000002', tipo_participante: 'Docente', correo: 'ana@example.test', programa_dependencia: 'UNALBE' }]} /><EventFilters filters={{ tipo_evento: '', modalidad: '', estado: '', desde: '', hasta: '' }} onChange={onChange} onReset={jest.fn()} /></MemoryRouter>);
    expect(screen.getByText('Ana Lima')).toBeInTheDocument();
    expect(screen.getByText('Filtrar agenda')).toBeInTheDocument();
  });
});
