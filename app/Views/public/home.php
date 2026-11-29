<?php
// Vista: inicio público (hero con caja de código + secciones informativas). Variables: $site, $icon.
// El resultado se ve en /c/CODIGO (public.js redirige); aquí no se muestran datos de ningún certificado.
$wsp = 'https://wa.me/51989069124?text=' . rawurlencode('Hola, quiero agendar una demo del portal de certificados.');
$qr = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><path d="M14 14h3v3h-3zM18 14h3v7h-7v-3"/></svg>';
$shield = '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" aria-hidden="true"><path d="M12 2 4 5v6c0 5 3.5 9.5 8 11 4.5-1.5 8-6 8-11V5z"/></svg>';
$pulse = '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12h3l2-6 4 12 2-6h7"/></svg>';
$ban = '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M5.6 5.6l12.8 12.8"/></svg>';
$key = '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="8" cy="15" r="4"/><path d="M11 12l9-9M17 6l3 3M15 8l2 2"/></svg>';
?><!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="color-scheme" content="light dark"><script src="assets/<?= h(asset_v('js/theme.js')) ?>"></script>
<meta name="robots" content="noindex"><title>Verificar certificado · <?= h($site) ?></title>
<?php if ($icon): ?><link rel="icon" href="uploads/templates/<?= h($icon) ?>"><?php endif; ?><link rel="stylesheet" href="assets/<?= h(asset_v('css/fonts.css')) ?>"><link rel="stylesheet" href="assets/<?= h(asset_v('css/public.css')) ?>"><link rel="stylesheet" href="assets/<?= h(asset_v('css/home.css')) ?>"></head>
<body class="home">
<header class="h-bar">
  <nav class="h-nav" aria-label="Principal">
    <a class="h-brand" href="./"><span class="mark" aria-hidden="true"><?php if ($icon): ?><img src="uploads/templates/<?= h($icon) ?>" alt="" width="22" height="22"><?php else: ?><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"><path d="M12 2 4 5v6c0 5 3.5 9.5 8 11 4.5-1.5 8-6 8-11V5z"/><path d="m9 12 2 2 4.5-4.5" stroke-linecap="round"/></svg><?php endif; ?></span><?= h($site) ?></a>
    <div class="h-links">
      <a href="#verificar">Verificar</a>
      <a href="#faq">FAQ</a>
      <a class="h-demo" href="<?= h($wsp) ?>" target="_blank" rel="noopener"><span class="h-lg">Agenda una demo</span><span class="h-sm">Demo</span></a>
      <button type="button" id="theme-toggle"><svg class="theme-ico-dark" aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg><svg class="theme-ico-light" aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg><span class="visually-hidden theme-ico-dark">Cambiar a tema oscuro</span><span class="visually-hidden theme-ico-light">Cambiar a tema claro</span></button>
    </div>
  </nav>
</header>
<div class="h-hero">
  <div class="h-intro">
    <p class="h-tag"><?= $shield ?>Plataforma de verificación de credenciales</p>
    <h1>Certificados digitales que se verifican en segundos</h1>
    <p class="h-lead">Ingresa el código que aparece en el documento o escanea su código QR. Confirmamos al instante si es un certificado vigente.</p>
  </div>
  <form id="f" class="h-search" action="cert.php" method="get">
    <label for="code" id="verificar">Código del certificado</label>
    <div class="h-in">
      <input id="code" name="code" maxlength="12" placeholder="Ej: A8F3K1Q2WZ9R" autocomplete="off" autocapitalize="characters" spellcheck="false" required>
      <button type="submit">Verificar</button>
    </div>
    <p class="h-hint"><?= $qr ?>o escanea el código QR impreso en tu certificado</p>
  </form>
</div>

<main>
  <ul class="h-trust" aria-label="Garantías">
    <li><?= $qr ?>Código QR en cada certificado</li>
    <li><?= $pulse ?>Verificación en tiempo real</li>
    <li><?= $key ?>Código único de 12 caracteres</li>
  </ul>

  <section class="h-sec" aria-labelledby="como">
    <h2 id="como">Cómo verificar un certificado</h2>
    <ol class="h-steps">
      <li><h3>Escanea o escribe el código</h3><p>Cada certificado trae un código QR y un código alfanumérico único en la parte inferior del documento.</p></li>
      <li><h3>Consultamos el registro</h3><p>El sistema busca el código en el registro de certificados emitidos, en tiempo real.</p></li>
      <li><h3>Ves el resultado al instante</h3><p>Te mostramos si está vigente o fue revocado, junto con los datos del curso.</p></li>
    </ol>
  </section>

  <section class="h-sec h-alt" aria-labelledby="seg">
    <h2 id="seg">Certificados protegidos contra falsificación</h2>
    <p class="h-sub">Cada certificado emitido en este portal se puede comprobar en línea.</p>
    <div class="h-feats">
      <article><span class="h-ico"><?= $qr ?></span><h3>Código QR único</h3><p>Enlaza directo a la página de verificación de ese certificado.</p></article>
      <article><span class="h-ico"><?= $pulse ?></span><h3>Estado en tiempo real</h3><p>La verificación consulta el registro en el momento, no una copia guardada.</p></article>
      <article><span class="h-ico"><?= $ban ?></span><h3>Revocación inmediata</h3><p>Un certificado revocado deja de figurar como vigente al instante.</p></article>
      <article><span class="h-ico"><?= $key ?></span><h3>Código no adivinable</h3><p>Cada código es único y no sigue un orden secuencial.</p></article>
    </div>
  </section>

  <section class="h-sec" id="faq" aria-labelledby="faq-t">
    <h2 id="faq-t">FAQ</h2>
    <div class="h-faq">
      <details><summary>¿Qué significa que un certificado esté “vigente”?</summary><p>Que fue emitido en este portal y no ha sido revocado.</p></details>
      <details><summary>¿Qué pasa si el código no aparece en el sistema?</summary><p>El portal indica que no encontró ningún registro con ese código: el documento no fue emitido aquí o el código se escribió mal. Revisa que tenga 12 caracteres.</p></details>
      <details><summary>¿Por qué un certificado aparece como “revocado”?</summary><p>La institución puede revocar un certificado emitido por error o por incumplimiento, sin necesidad de retirar el documento físico.</p></details>
      <details><summary>¿Mi institución puede emitir certificados como estos?</summary><p>Sí. <a href="<?= h($wsp) ?>" target="_blank" rel="noopener">Agenda una demo por WhatsApp</a> y te mostramos cómo funciona.</p></details>
    </div>
  </section>
</main>

<footer class="h-foot">
  <nav aria-label="Pie de página"><a href="#verificar">Verificar</a><a href="#faq">FAQ</a><a href="<?= h($wsp) ?>" target="_blank" rel="noopener">Agenda una demo</a></nav>
  <p>© <?= date('Y') ?> <?= h($site) ?> · Portal de verificación de certificados</p>
</footer>
<script src="assets/<?= h(asset_v('js/public.js')) ?>"></script></body></html>
