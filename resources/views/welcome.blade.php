@extends('layouts.app')

@section('title', 'Sienative Digital Indonesia | IT Consultant & Managed Service Provider')
@section('meta-description', 'Sienative Digital Indonesia adalah mitra IT end-to-end untuk bisnis Anda: managed network, cloud AWS/GCP, DevOps, server management, web & mobile app, dan IT support retainer. Layanan remote & onsite di seluruh Indonesia.')
@section('og-title', 'Sienative Digital Indonesia | IT Consultant & Managed Service Provider')
@section('og-description', 'Sienative Digital Indonesia adalah mitra IT end-to-end untuk bisnis Anda: managed network, cloud AWS/GCP, DevOps, server management, web & mobile app, dan IT support retainer.')

@section('content')
    @include('sections.hero')
    @include('sections.clients')
    @include('sections.about')
    @include('sections.services')
    @include('sections.process')
    @include('sections.products')
    @include('sections.testimonials')
    @include('sections.why-us')
    @include('sections.faq')
    @include('sections.cta')
@endsection
