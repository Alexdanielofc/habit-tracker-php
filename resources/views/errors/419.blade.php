@extends('errors.minimal')

@section('title', 'Sessão expirada')
@section('code', '419')
@section('heading', 'Sua sessão expirou por inatividade')
@section('message', 'Por segurança, o token do formulário expirou após um longo período aberto. Recarregue a página ou entre novamente para continuar.')

@section('actions')
  <a href="{{ url()->previous() ?: url('/login') }}" class="ht-btn-primary">
    Recarregar e Tentar Novamente
  </a>
  <a href="{{ url('/login') }}" class="ht-btn-secondary">
    Ir para o Login
  </a>
@endsection
