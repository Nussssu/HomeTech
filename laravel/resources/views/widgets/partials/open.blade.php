{{--
  Opening <section> tag for widgets that use the shared wrapper fields.
  @param array  $d      widget data (background, anchor, no_top_padding)
  @param string $class  base classes (default "section")
  @param ?string $label aria-label
--}}
@php
  $bg = $d['background'] ?? '';
  $isDark = $bg === 'bg-obsidian' || ! empty($forceDark);
  $classes = trim(($class ?? 'section') . ' ' . $bg);
@endphp
<section class="{{ $classes }}" @if (($d['anchor'] ?? '') !== '') id="{{ $d['anchor'] }}" @endif data-header="{{ $isDark ? 'dark' : 'light' }}" @if (! empty($d['no_top_padding'])) style="padding-top: 0" @endif @isset($label) aria-label="{{ $label }}" @endisset>
