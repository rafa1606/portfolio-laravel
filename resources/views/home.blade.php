@extends('layouts.app')

@section('title', 'Rafa | Software Engineer')

@section('content')
    @include('home.hero')
    @include('home.about')
    @include('home.featured')
    @include('home.skills')
    @include('home.experience')
    @include('home.contact')
@endsection
