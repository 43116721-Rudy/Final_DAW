import { fireEvent, render, screen } from '@testing-library/react';
import {
  CapacityProgress,
  ConfirmDialog,
  EmptyState,
  ErrorState,
  LoadingState,
  NotificationToast,
  PageHeader,
  SearchBar,
  StatusBadge,
} from '../components/common/common';

describe('Componentes comunes', () => {
  test('renderiza estado, capacidad, encabezado y búsqueda', () => {
    const onChange = jest.fn();
    render(<><StatusBadge status="En curso" /><CapacityProgress event={{ capacidad: 10, inscritos: 2 }} /><LoadingState label="Cargando" /><EmptyState title="Vacío" /><ErrorState message="Fallo" /><PageHeader eyebrow="Sección" title="Título" description="Descripción" /><SearchBar value="" onChange={onChange} /></>);
    fireEvent.change(screen.getByRole('textbox'), { target: { value: 'foro' } });
    expect(onChange).toHaveBeenCalledWith('foro');
    expect(screen.getByRole('progressbar')).toHaveAttribute('aria-valuenow', '20');
    expect(screen.getByText('Vacío')).toBeInTheDocument();
    expect(screen.getByText('Fallo')).toBeInTheDocument();
  });

  test('muestra errores con reintento, notificación y diálogo de peligro', () => {
    const retry = jest.fn();
    const close = jest.fn();
    const confirm = jest.fn();
    const cancel = jest.fn();
    render(<><ErrorState message="Error recuperable" retry={retry} /><NotificationToast message="Guardado" onClose={close} /><ConfirmDialog open title="Borrar" message="¿Continuar?" danger onConfirm={confirm} onCancel={cancel} /></>);
    fireEvent.click(screen.getByRole('button', { name: /intentar nuevamente/i }));
    fireEvent.click(screen.getByRole('button', { name: /cerrar notificaci/i }));
    fireEvent.click(screen.getByRole('button', { name: /cancelar/i }));
    fireEvent.click(screen.getByRole('button', { name: /confirmar/i }));
    expect(retry).toHaveBeenCalled();
    expect(close).toHaveBeenCalled();
    expect(cancel).toHaveBeenCalled();
    expect(confirm).toHaveBeenCalled();
  });
});
