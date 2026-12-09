@extends('layouts.app')

@section('title', 'KAMASAN ART — Pusat Seni Wayang Klasik & Warisan Budaya')

@section('content')
    <x-home.hero />

    <div class="km-home-batik-bg">
        <x-home.about-preview />
        <x-home.featured-products />
        <x-home.heritage />
        <x-home.gallery-preview />
        <x-home.cta />
    </div>
@endsection
