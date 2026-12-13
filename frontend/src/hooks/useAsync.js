import { useCallback, useEffect, useState } from 'react';

export function useAsync(asyncFunction, dependencies = []) {
  const [state, setState] = useState({ data: null, loading: true, error: null });
  const execute = useCallback(() => {
    const controller = new AbortController();
    setState((current) => ({ ...current, loading: true, error: null }));
    asyncFunction(controller.signal)
      .then((data) => setState({ data, loading: false, error: null }))
      .catch((error) => { if (error.name !== 'CanceledError' && error.name !== 'AbortError') setState({ data: null, loading: false, error }); });
    return () => controller.abort();
  // eslint-disable-next-line react-hooks/exhaustive-deps
  }, dependencies);
  useEffect(() => execute(), [execute]);
  return { ...state, reload: execute };
}
