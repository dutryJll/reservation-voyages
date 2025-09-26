<template>
  <div class="min-h-screen bg-gray-100">
    <!--  Barre de navigation -->
    <header class="bg-blue-600 text-white p-4 flex justify-between items-center">
      <h1 class="text-2xl font-bold">🌍 MonAppVoyage</h1>
      <nav class="space-x-4">
        <Link href="/" class="hover:underline">Accueil</Link>
        <Link href="/reservations" class="hover:underline">Réservations</Link>
        <Link href="/profile" class="hover:underline">Profil</Link>
        <form method="POST" action="/logout" @submit.prevent="$event.target.submit()" class="inline">
          <button type="submit" class="hover:underline">Déconnexion</button>
        </form>
      </nav>
    </header>

    <!--  Contenu dynamique -->
    <main class="p-6">
      <slot />
    </main>
  </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
</script>
