@extends('errors.minimal')

@section('title', 'Acesso negado')
@section('code', '403')
@section('heading', 'Você não tem permissão para acessar este recurso')
@section('message', 'Esta operação pertence a outra conta ou não está autorizada para o seu perfil atual.')

@section('actions')
  <a href="{{ url('/dashboard/habits') }}" class="ht-btn-primary">
    Ir para Meu Painel
  </a>
  <a href="{{ url('/') }}" class="ht-btn-secondary">
    Página Inicial
  </a>
@endsection
