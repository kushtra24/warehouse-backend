<p>Hallo {{ $user->name }},</p>
<p>Ihr Konto wurde erstellt. Bitte klicken Sie auf den untenstehenden Link, um Ihr Passwort festzulegen:</p>
<p><a href="{{ rtrim(env('FRONTEND_URL', 'http://localhost:3000'), '/') . '/de/auth/setPassword?token=' . $token . '&email=' . urlencode($user->email) }}">Passwort festlegen</a></p>
<p>Wenn Sie dies nicht angefordert haben, ignorieren Sie bitte diese E-Mail.</p>
