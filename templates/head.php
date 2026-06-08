<!doctype html>
<html lang="en-IN">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<?php seo_render_meta($page); ?>

<!-- Google Search Console ownership verification -->
<meta name="google-site-verification" content="<?= esc(GSC_VERIFY) ?>" />

<!-- Favicon + PWA -->
<link rel="icon" type="image/png" href="/assets/images/favicon-96.png" sizes="96x96" />
<link rel="icon" type="image/png" href="/assets/images/favicon-48.png" sizes="48x48" />
<link rel="icon" href="/favicon.ico" sizes="any" />
<link rel="apple-touch-icon" href="/assets/images/favicon-192.png" />
<link rel="manifest" href="/site.webmanifest" />

<!-- Preconnect to font origins -->
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />

<!-- Preload main stylesheet for faster first paint -->
<link rel="preload" as="style" href="/style.css" />

<?php
// Preload hero image (above the fold — eager LCP candidate)
if (!empty($page['hero']['image'])):
    $ext = strtolower(pathinfo($page['hero']['image'], PATHINFO_EXTENSION));
    $as_type = ($ext === 'svg') ? 'image/svg+xml' : 'image/' . $ext;
?>
<link rel="preload" as="image" href="<?= esc($page['hero']['image']) ?>" type="<?= esc($as_type) ?>" />
<?php endif; ?>

<!--
  Non-blocking Google Fonts:
  1. rel="preload" queues the font CSS at high priority without blocking render
  2. media="print" + onload trick applies it as a stylesheet once downloaded
  3. <noscript> fallback for no-JS environments
-->
<?php $fonts_url = 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap'; ?>
<link rel="preload" as="style" href="<?= esc($fonts_url) ?>" />
<link rel="stylesheet" href="<?= esc($fonts_url) ?>" media="print" onload="this.media='all'" />
<noscript><link rel="stylesheet" href="<?= esc($fonts_url) ?>" /></noscript>

<!-- Main stylesheet -->
<link rel="stylesheet" href="/style.css" />

<?php schema_render_all($page); ?>

<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','<?= esc(GTM_ID) ?>');</script>
<!-- End Google Tag Manager -->

<!-- Microsoft Clarity -->
<script>(function(c,l,a,r,i,t,y){c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y)})(window,document,"clarity","script","<?= esc(CLARITY_ID) ?>");</script>
</head>
