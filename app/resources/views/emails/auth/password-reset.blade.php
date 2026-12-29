@extends('emails.body')

@section('content')
    <h1>Redefinição de senha</h1>
    <p>Olá, {{ $user->name }}.</p>
    <p>Recebemos uma solicitação para redefinir a senha da sua conta.</p>
    <p><a href="{{ $url }}">Redefinir minha senha</a></p>
    <p>Este link expira em {{ $expiration }} minutos. Se você não solicitou a redefinição, ignore este e-mail.</p>
@endsection
