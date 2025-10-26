@extends('layouts.front')
@section('title', 'Home')
@section('content')
@include('front.home.sections.hero')
@include('front.home.sections.top')
@include('front.home.sections.about')
@include('front.home.sections.brand')
@include('front.home.sections.blog')
@endsection

