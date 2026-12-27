@extends('layouts.app')

@section('title', 'PsaNisit — Cambodian Campus Marketplace')

@section('content')
    @include('home.hero')
    @include('home.campus-bar')
    @include('home.verify-banner')
    @include('home.categories')
    @include('home.campus-market')
    @include('home.free-items')
    @include('home.how-it-works')
    @include('home.trade-safe')
    @include('home.why-psanisit')
    @include('home.faq')
    @include('home.cta-banner')
@endsection
