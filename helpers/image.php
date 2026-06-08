<?php
declare(strict_types=1);

/**
 * Render an <img> tag with SEO and performance best practices.
 */
function img_tag(
    string $src,
    string $alt,
    int    $width  = 0,
    int    $height = 0,
    bool   $lazy   = true,
    string $class  = '',
    array  $attrs  = []
): string {
    $a   = [];
    $a[] = 'src="' . esc($src) . '"';
    $a[] = 'alt="' . esc($alt) . '"';
    if ($width)  { $a[] = "width=\"$width\""; }
    if ($height) { $a[] = "height=\"$height\""; }
    $a[] = $lazy ? 'loading="lazy" decoding="async"' : 'loading="eager" decoding="sync"';
    if ($class) { $a[] = 'class="' . esc($class) . '"'; }
    foreach ($attrs as $k => $v) {
        $a[] = esc((string) $k) . '="' . esc((string) $v) . '"';
    }
    return '<img ' . implode(' ', $a) . ' />';
}

/**
 * Render a <picture> with WebP source when a .webp sibling may exist.
 */
function img_picture(
    string $src,
    string $alt,
    int    $width  = 0,
    int    $height = 0,
    bool   $lazy   = true,
    string $class  = ''
): string {
    $webp  = (string) preg_replace('/\.(jpe?g|png)$/i', '.webp', $src);
    $load  = $lazy ? 'loading="lazy" decoding="async"' : 'loading="eager" decoding="sync"';
    $dim   = ($width && $height) ? " width=\"$width\" height=\"$height\"" : '';
    $cls   = $class ? ' class="' . esc($class) . '"' : '';
    $alt_e = esc($alt);
    $src_e = esc($src);
    $w_e   = esc($webp);

    if ($webp !== $src) {
        return "<picture>"
             . "<source srcset=\"$w_e\" type=\"image/webp\" />"
             . "<img src=\"$src_e\" alt=\"$alt_e\"$dim $load$cls />"
             . "</picture>";
    }
    return "<img src=\"$src_e\" alt=\"$alt_e\"$dim $load$cls />";
}
