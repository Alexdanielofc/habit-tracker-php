@extends('errors.minimal')

@section('title', 'Página não encontrada')
@section('code', '404')
@section('heading', 'Página não encontrada')
@section('message', 'O endereço que você tentou acessar não existe ou foi movido.')

@section('actions')
  <a href="{{ url('/') }}" class="ht-btn-primary">
    Voltar ao Início
  </a>
  <a href="{{ url('/dashboard/habits') }}" class="ht-btn-secondary">
    Abrir Painel
  </a>
@endsection
