<!DOCTYPE html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Acceso | Cotizaciones</title>
@vite('resources/css/app.css')</head>
<body class="auth-page"><main class="login-sheet">
<div class="brand"><span class="brand-mark" aria-hidden="true"><i></i><i></i><i></i></span>Cotizaciones</div>
<h1>Iniciar sesión</h1><p>Accede al panel con tu cuenta.</p>
@if($errors->any() || session('error'))<div class="flash-err" role="alert">{{ $errors->first() ?: session('error') }}</div>@endif
<form method="post" action="{{ url('/login') }}">@csrf
<label>Correo electrónico<input type="email" name="email" autocomplete="email" required value="{{ old('email') }}"></label>
<label>Contraseña<input type="password" name="password" autocomplete="current-password" required></label>
<button class="primary" type="submit">Entrar al panel</button></form>
<small>La sesión se cierra por inactividad.</small></main></body></html>
