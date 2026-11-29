// Redirige a /c/CODIGO al enviar el formulario de la home.
document.getElementById('f')?.addEventListener('submit', e => {
  e.preventDefault();
  const c = e.target.code.value.trim().toUpperCase().replace(/[^A-Z0-9]/g, '');
  if (c) location.href = 'c/' + encodeURIComponent(c);
});

// Enlaces internos del menú (#verificar, #faq): desplazamiento suave sin cambiar la URL. Cambiar el # hacía que
// algunos emuladores (Responsively) recargaran la página. Tras llegar a #verificar deja el cursor en el campo del código.
// shortcut: espera scrollend (o 100 ms sin scroll) porque la promesa de scrollIntoView() resuelve antes de tiempo en el scroll raíz de Chrome; usar la promesa cuando ese bug se corrija.
document.addEventListener('click', e => {
  const a = e.target.closest('a[href^="#"]'), dest = a && document.getElementById(a.getAttribute('href').slice(1));
  if (!dest) return;
  e.preventDefault();
  dest.scrollIntoView({ block: 'start' });
  const input = a.getAttribute('href') === '#verificar' && document.getElementById('code');
  if (!input) return;
  let t;
  const listo = () => { clearTimeout(t); removeEventListener('scrollend', listo); removeEventListener('scroll', espera); input.focus({ preventScroll: true }); };
  const espera = () => { clearTimeout(t); t = setTimeout(listo, 100); };
  addEventListener('scrollend', listo, { once: true });
  addEventListener('scroll', espera, { passive: true });
  t = setTimeout(listo, 100); // ya estaba a la vista: no hay scroll
});
