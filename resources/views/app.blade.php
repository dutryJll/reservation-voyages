<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlyAura</title>
    @routes {{-- Ziggy : expose les routes à route() côté Vue --}}
    @vite(['resources/css/app.css','resources/js/app.js'])
    @inertiaHead
</head>
<body class="bg-gray-100">

<header class="bg-blue-600 text-white p-4 flex justify-between items-center">
    <h1 class="text-2xl font-bold">FlyAura</h1>
    <nav class="space-x-4">
        <a href="{{ route('home') }}" class="hover:underline">Accueil</a>
        <a href="{{ route('reservations.index') }}" class="hover:underline">Réservations</a>
        <a href="{{ route('register') }}" class="hover:underline">Sign up</a>
    </nav>
</header>

<main class="container mx-auto py-6">
    @inertia
</main>

<footer class="bg-gray-900 text-white text-center py-4 mt-8">
    © {{ date('Y') }} FlyAura. Tous droits réservés.
</footer>

</body>
</html>
