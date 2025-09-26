<script setup>
import { Head, useForm, Link } from '@inertiajs/vue3'
import '@scss/login.scss'

const form = useForm({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
})

const submit = () => {
  form.post('/register', {
    onFinish: () => form.reset('password', 'password_confirmation'),
  })
}
</script>

<template>
  <Head title="Créer un compte" />

  <div class="flex h-screen">
    <!-- Colonne gauche -->
    <div class="hidden md:block w-1/2 login-left">
      <div class="login-overlay">
        <h1>
          Fly<span class="text-blue-400">Aura</span>
        </h1>
        <p>Rejoignez-nous et commencez votre voyage ✈️</p>
      </div>
    </div>

    <!-- Colonne droite -->
    <div class="w-full md:w-1/2 flex items-center justify-center bg-gray-100 p-6">
      <div class="w-full max-w-md bg-white p-8 rounded shadow">
        <div class="flex justify-center mb-6">
          <img
            src="https://upload.wikimedia.org/wikipedia/commons/a/ab/Logo_TV_2015.png"
            alt="Logo"
            class="login-logo"
          />
        </div>

        <h2 class="text-2xl font-bold text-center mb-6">Créer un compte</h2>

        <form @submit.prevent="submit">
          <!-- Nom -->
          <div class="mb-4">
            <label class="block text-gray-700 mb-2">Nom</label>
            <input
              v-model="form.name"
              type="text"
              class="w-full border px-4 py-2 rounded"
            />
            <div v-if="form.errors.name" class="text-sm text-red-600 mt-1">
              {{ form.errors.name }}
            </div>
          </div>

          <!-- Email -->
          <div class="mb-4">
            <label class="block text-gray-700 mb-2">Email</label>
            <input
              v-model="form.email"
              type="email"
              class="w-full border px-4 py-2 rounded"
            />
            <div v-if="form.errors.email" class="text-sm text-red-600 mt-1">
              {{ form.errors.email }}
            </div>
          </div>

          <!-- Mot de passe -->
          <div class="mb-4">
            <label class="block text-gray-700 mb-2">Mot de passe</label>
            <input
              v-model="form.password"
              type="password"
              class="w-full border px-4 py-2 rounded"
            />
            <div v-if="form.errors.password" class="text-sm text-red-600 mt-1">
              {{ form.errors.password }}
            </div>
          </div>

          <!-- Confirmation -->
          <div class="mb-4">
            <label class="block text-gray-700 mb-2">Confirmer le mot de passe</label>
            <input
              v-model="form.password_confirmation"
              type="password"
              class="w-full border px-4 py-2 rounded"
            />
          </div>

          <button
            type="submit"
            class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700"
            :disabled="form.processing"
          >
            S'inscrire
          </button>
        </form>

        <!-- Liens -->
        <div class="mt-4 text-center text-sm text-gray-600">
          <span>Déjà un compte ? </span>
          <Link href="/login" class="text-blue-500 hover:underline">Se connecter</Link>
        </div>
      </div>
    </div>
  </div>
</template>
