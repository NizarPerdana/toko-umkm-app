@extends('layouts.app')
@section('title', $title)
@section('content')
<div class="card mx-auto my-12 max-w-lg text-center"><h1>{{ $title }}</h1><p class="my-4">{{ $message }}</p><a class="btn btn-primary" href="{{ route('home') }}">Ke beranda</a></div>
@endsection
