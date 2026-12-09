<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Aqua Manager' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900 antialiased min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <div class="text-center mb-6">
            <div class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-sky-600 text-white font-bold mb-2">AM</div>
            <h1 class="text-xl font-bold text-slate-900">Aqua Manager</h1>
        </div>
        {{ $slot }}
    </div>
</body>
</html>
