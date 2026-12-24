<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin sign in · {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=nunito:400,600,700,800|quicksand:600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-gradient-to-br from-powder-200 via-powder-50 to-blush-100 px-4 font-sans text-slate-700 antialiased">
    <form method="POST" action="{{ route('admin.login.store') }}" class="card w-full max-w-sm space-y-5 p-8">
        @csrf
        <div class="text-center">
            <p class="font-display text-3xl font-bold text-powder-800">J<span class="text-blush-400">Peps</span></p>
            <p class="mt-1 text-sm text-slate-500">Admin sign in</p>
        </div>
        <div>
            <label for="email" class="field-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="field">
            @error('email') <p class="mt-1 text-xs font-semibold text-blush-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password" class="field-label">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password" class="field">
        </div>
        <label class="flex items-center gap-2 text-sm text-slate-600"><input type="checkbox" name="remember" value="1" class="accent-powder-600"> Keep me signed in</label>
        <button type="submit" class="btn-primary w-full py-3">Sign in</button>
    </form>
</body>
</html>
