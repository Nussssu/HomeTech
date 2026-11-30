{{--
  Renders any CMS page: its layout comes from the page template, its content from
  the ordered widgets (sections) saved in the admin.
--}}
@extends($page->template === 'home' ? 'layouts.home' : 'layouts.page')

@php
  $resName = isset($residence) ? $residence['name'] : null;
  $metaTitle = str_replace(
    ['{residence}', '{area}', '{location}'],
    [(string) $resName, (string) ($residence['area'] ?? ''), (string) ($residence['location'] ?? '')],
    (string) ($page->meta_title ?: $page->title . ' — ' . cms('seo.site_name', 'HOME TECH Development Ltd'))
  );
  $metaDesc = $page->meta_description;
  if (isset($residence)) {
    $metaDesc = str_replace(['{residence}', '{tagline}', '{summary}'], [$resName, $residence['tagline'], $residence['summary']], (string) ($metaDesc ?: '{tagline} {summary}'));
  }
  $og = isset($residence) && ! $page->og_image ? $residence['image'] : $page->og_image;
@endphp

@section('title', $metaTitle)
@if ($metaDesc)
  @section('description', $metaDesc)
@endif
@if ($og)
  @section('og_image', $og)
@endif
@if ($page->enquire_href)
  @section('enquire_href', cms_url($page->enquire_href))
@endif

@section('content')
  @foreach ($sections as $section)
    @includeIf('widgets.' . $section->type, ['d' => $section->data ?? [], 'section' => $section])
  @endforeach
@endsection
