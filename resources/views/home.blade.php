@extends('layouts.app')

{{-- ========================================================= --}}
{{-- SEO : titre, description et image de partage              --}}
{{-- ========================================================= --}}
@section('title', "BinB' group — Construction, BTP et informatique à Abidjan")
@section('description', "Entreprise ivoirienne à Abidjan : foncier, construction de bâtiments et de routes, maintenance informatique et services aux entreprises.")
@section('image', asset('assets/images/og-home.jpg'))

@push('preload')
    <link rel="preload" as="image" href="{{ asset('assets/images/hero.webp') }}" media="(min-width: 769px)" fetchpriority="high">
    <link rel="preload" as="image" href="{{ asset('assets/images/hero-mobile.webp') }}" media="(max-width: 768px)" fetchpriority="high">
@endpush

@section('content')
    @include('sections.hero')
    @include('sections.about')
    @include('sections.services')
    @include('sections.values')
    @include('sections.projects')
    @include('sections.earth')
    @include('sections.parteners')
    @include('sections.team')
    @include('sections.contact')
@endsection