@extends('layouts.app')

@section('title', 'Лента')

@section('content')
  <h1 class="main-title">Лента друзей</h1>

  @include('seasons._grid')
@endsection
