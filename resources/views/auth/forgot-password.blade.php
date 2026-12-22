@extends('layouts.auth')

@section('title', 'Mot de passe oublié')
@section('heading', 'Mot de passe oublié ?')
@section('subheading', 'Entrez votre email pour recevoir un lien de réinitialisation.')

@section('form')
<form method="POST" action="{{ route('password.email') }}">
    @csrf

    <div class="mb-5">
        <label class="form-label-itcj">Email</label>
        <input class="form-control form-control-itcj" type="email" name="email"
            value="{{ old('email') }}" autocomplete="email" autofocus required inputmode="email">
    </div>

    <button type="submit" id="btn-submit" class="btn btn-itcj-login w-100 mb-4">
        <span class="indicator-label">Envoyer le lien</span>
        <span class="indicator-progress" style="display: none;">
            Envoi...
            <span class="spinner-border spinner-border-sm ms-2"></span>
        </span>
    </button>

    <div class="text-center">
        <a href="{{ route('login') }}" class="link-itcj fs-7">Retour à la connexion</a>
    </div>
</form>
@endsection
