# Diseño UX/UI

La dirección visual combina portal universitario, agenda editorial y referencias lacustres del altiplano sin presentar el isotipo provisional como escudo oficial.

## Decisiones

- Cabecera azul profundo con marca textual UNALBE, ubicación y lema.
- Navegación horizontal con estado activo y menú colapsable móvil; no hay sidebar permanente.
- Hero asimétrico con SVG original de lago, montañas, sol y trazos geométricos.
- Indicadores en una sola franja dividida, no cuatro tarjetas protagonistas.
- Agenda cronológica como contenido principal y calendario interactivo conectado a fechas de API.
- Tarjetas compactas y tabla alternativa para el módulo de eventos.

## Sistema visual

`#102E40` azul profundo, `#D5AC61` dorado, `#237C78` verde lacustre, `#F5F3ED` marfil, `#172B36` texto y `#E2E8E4` bordes. Los estados tienen texto y punto, no dependen únicamente del color. La tipografía usa Manrope/Arial y Playfair Display/Georgia como respaldo.

## Responsive y accesibilidad

Se incluyen cortes para escritorio, tablet y móvil; las tablas son desplazables internamente, los indicadores pasan a dos columnas, el menú colapsa y los formularios se vuelven de una columna. Hay etiquetas visibles, `aria-label`, roles de carga/error, foco visible, confirmación de eliminación, `prefers-reduced-motion` y vista de impresión.
