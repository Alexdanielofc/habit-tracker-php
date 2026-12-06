@extends('errors.minimal')

@section('title', 'Muitas tentativas')
@section('code', '429')
@section('heading', 'Muitas solicitações em sequência')
@section('message', 'Identificamos várias tentativas seguidas em um curto intervalo. Aguarde cerca de 1 minuto antes de tentar novamente.')

@section('actions')
  <a href="{{ url('/login') }}" class="ht-btn-primary">
    Voltar para o Login
  </a>
  <a href="{{ url('/') }}" class="ht-btn-secondary">
    Página Inicial
  </a>
@endsection
