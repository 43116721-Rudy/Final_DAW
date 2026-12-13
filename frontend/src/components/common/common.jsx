import { useEffect, useRef } from 'react';
import { availableSeats, occupancy } from '../../utils/formatters';

export function StatusBadge({ status }) {
  return <span className={`status-badge status-${String(status).toLowerCase().replaceAll(' ', '-')}`}><span aria-hidden="true" className="status-dot" />{status}</span>;
}

export function CapacityProgress({ event }) {
  const value = occupancy(event);
  return <div className="capacity-progress" aria-label={`${value}% de ocupación`}><div className="capacity-progress__header"><span>{event.inscritos || 0} inscritos</span><strong>{availableSeats(event)} cupos libres</strong></div><div className="progress" role="progressbar" aria-valuenow={value} aria-valuemin="0" aria-valuemax="100"><div className={`progress-bar ${value >= 90 ? 'bg-warning' : 'bg-lake'}`} style={{ width: `${value}%` }} /></div></div>;
}

export function LoadingState({ label = 'Cargando información…' }) { return <div className="state-panel" role="status"><span className="spinner-border spinner-border-sm me-2" />{label}</div>; }
export function EmptyState({ title = 'No hay registros', description = 'Cuando existan datos aparecerán aquí.', action }) { return <div className="state-panel state-panel--empty"><i className="bi bi-inbox" aria-hidden="true" /><h3>{title}</h3><p>{description}</p>{action}</div>; }
export function ErrorState({ message = 'No se pudo cargar la información.', retry }) { return <div className="state-panel state-panel--error" role="alert"><i className="bi bi-exclamation-triangle" aria-hidden="true" /><h3>Algo no salió como esperábamos</h3><p>{message}</p>{retry && <button className="btn btn-outline-primary" onClick={retry}>Intentar nuevamente</button>}</div>; }
export function PageHeader({ eyebrow, title, description, action }) { return <div className="page-heading"><div><p className="eyebrow">{eyebrow}</p><h1>{title}</h1>{description && <p className="page-heading__description">{description}</p>}</div>{action}</div>; }
export function SearchBar({ value, onChange, placeholder = 'Buscar…', label = 'Buscar' }) { return <div className="search-field"><label className="visually-hidden" htmlFor="global-search">{label}</label><i className="bi bi-search" aria-hidden="true" /><input id="global-search" value={value} onChange={(event) => onChange(event.target.value)} placeholder={placeholder} /></div>; }
export function NotificationToast({ message, type = 'success', onClose }) {
  useEffect(() => { if (!message) return undefined; const timeout = window.setTimeout(onClose, 4500); return () => window.clearTimeout(timeout); }, [message, onClose]);
  if (!message) return null;
  return <div className={`toast-notification toast-notification--${type}`} role={type === 'error' ? 'alert' : 'status'}><i className={`bi ${type === 'error' ? 'bi-exclamation-circle' : 'bi-check-circle'}`} aria-hidden="true" /><span>{message}</span><button onClick={onClose} aria-label="Cerrar notificación"><i className="bi bi-x" /></button></div>;
}
export function ConfirmDialog({ open, title, message, confirmLabel = 'Confirmar', onConfirm, onCancel, danger = false }) {
  const cancelRef = useRef(null);
  useEffect(() => { if (open) cancelRef.current?.focus(); }, [open]);
  if (!open) return null;
  return <div className="modal-backdrop-custom" role="presentation"><div className="confirm-dialog" role="dialog" aria-modal="true" aria-labelledby="confirm-title"><div className="confirm-dialog__icon"><i className={`bi ${danger ? 'bi-trash3' : 'bi-question-circle'}`} /></div><h2 id="confirm-title">{title}</h2><p>{message}</p><div className="confirm-dialog__actions"><button ref={cancelRef} className="btn btn-light" onClick={onCancel}>Cancelar</button><button className={`btn ${danger ? 'btn-danger' : 'btn-primary'}`} onClick={onConfirm}>{confirmLabel}</button></div></div></div>;
}
