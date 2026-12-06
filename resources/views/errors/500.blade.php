@extends('errors.minimal')

@section('title', 'Erro inesperado')
@section('code', '500')
@section('heading', 'Ocorreu uma falha temporária no servidor')
@section('message', 'Não foi possível concluir sua solicitação neste instante. Nenhum dado sensível foi exposto — tente novamente em alguns segundos.')

@section('actions')
  <a href="{{ url('/') }}" class="ht-btn-primary">
    Voltar ao Início
  </a>
@endsection
