@extends('layouts.auth')

@section('title', 'Réinitialiser le mot de passe')
@section('heading', 'Nouveau mot de passe')
@section('subheading', 'Entrez votre nouveau mot de passe.')

@section('form')
<form method="POST" action="{{ route('password.update') }}">
    @csrf

    <input type="hidden" name="token" value="{{ $token }}">

    <div class="mb-4">
        <label class="form-label-itcj">Email</label>
        <input class="form-control form-control-itcj" type="email" name="email"
            value="{{ old('email', $email ?? '') }}" autocomplete="email" required inputmode="email">
    </div>

    <div class="mb-4">
        <label class="form-label-itcj">Nouveau mot de passe</label>
        <div class="position-relative">
            <input class="form-control form-control-itcj" type="password" name="password"
                autocomplete="new-password" required style="padding-right: 45px;">
            <button type="button" class="btn btn-sm btn-icon position-absolute end-0 top-50 translate-middle-y me-2"
                onclick="togglePassword(this)" aria-label="Afficher le mot de passe">
                <i class="ki-duotone ki-eye fs-4"><i class="path1"></i><i class="path2"></i><i class="path3"></i></i>
            </button>
        </div>
    </div>

    <div class="mb-4">
        <label class="form-label-itcj">Confirmer le mot de passe</label>
        <div class="position-relative">
            <input class="form-control form-control-itcj" type="password" name="password_confirmation"
                autocomplete="new-password" required style="padding-right: 45px;">
            <button type="button" class="btn btn-sm btn-icon position-absolute end-0 top-50 translate-middle-y me-2"
                onclick="togglePassword(this)" aria-label="Afficher le mot de passe">
                <i class="ki-duotone ki-eye fs-4"><i class="path1"></i><i class="path2"></i><i class="path3"></i></i>
            </button>
        </div>
    </div>

    <button type="submit" id="btn-submit" class="btn btn-itcj-login w-100 mb-4">
        <span class="indicator-label">Réinitialiser le mot de passe</span>
        <span class="indicator-progress" style="display: none;">
            Réinitialisation...
            <span class="spinner-border spinner-border-sm ms-2"></span>
        </span>
    </button>

    <div class="text-center">
        <a href="{{ route('login') }}" class="link-itcj fs-7">Retour à la connexion</a>
    </div>
</form>
@endsection
