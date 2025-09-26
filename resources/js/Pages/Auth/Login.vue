<script setup>
import { Head, useForm, Link } from '@inertiajs/vue3'
import '@scss/login.scss' // ton fichier SCSS personnalisé

const form = useForm({
  email: '',
  password: '',
  remember: false,
})

const submit = () => {
  form.post('/login', {
    onFinish: () => form.reset('password'),
  })
}
</script>

<template>
  <Head title="Connexion" />

  <div class="flex h-screen">
    <!-- Colonne gauche -->
    <div class="hidden md:block w-1/2 login-left">
      <div class="login-overlay">
        <h1>
          Fly<span class="text-blue-400">Aura</span>
        </h1>
        <p>Travel far, travel wide, travel deep</p>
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

        <h2 class="text-2xl font-bold text-center mb-6">Connexion</h2>

        <form @submit.prevent="submit">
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

          <button
            type="submit"
            class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700"
            :disabled="form.processing"
          >
            Se connecter
          </button>
        </form>

        <!-- Liens -->
        <div class="mt-4 text-center text-sm text-gray-600">
          <Link href="/password-request" class="text-blue-500 hover:underline">
            Mot de passe oublié ?
          </Link>
          <span class="mx-1">|</span>
          <Link href="/register" class="text-blue-500 hover:underline">
            Créer un compte
          </Link>
        </div>
      </div>
    </div>
  </div>
</template>
