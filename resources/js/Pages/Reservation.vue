<template>
  <AppLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Réservations
      </h2>
    </template>

    <div class="p-6">
      <h2 class="text-2xl font-bold mb-4">Réservez votre prochaine aventure</h2>

      <!-- Formulaire de recherche -->
      <form class="space-y-4 mb-6">
        <input type="text" placeholder="Destination" class="block w-full p-2 border rounded" />
        <input type="date" placeholder="Date de départ" class="block w-full p-2 border rounded" />
        <input type="date" placeholder="Date de retour" class="block w-full p-2 border rounded" />
        <input type="number" placeholder="Nombre de voyageurs" class="block w-full p-2 border rounded" />
        <button type="submit" class="bg-blue-600 text-white p-2 rounded">Rechercher</button>
      </form>

      <!-- Exemple statique -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white p-4 shadow rounded">
          <!-- ⚠️ mets l’image dans /public/images/ -->
          <img src="../../../public/images/voyage1.jpg" alt="Destination" class="w-full h-40 object-cover rounded" />
          <h3 class="mt-2 text-lg font-semibold">Paris</h3>
          <p>Explorez la ville lumière à partir de 499€</p>
        </div>
      </div>

      <!-- Offres dynamiques -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div
          v-for="voyage in voyages"
          :key="voyage.id"
          class="bg-white rounded-lg shadow hover:shadow-lg transition duration-300"
        >
          <!-- ⚠️ Mets tes images dans /public/images et appelle-les avec /images/ -->
          <img
            :src="`/images/${voyage.image}`"
            alt="Image"
            class="w-full h-48 object-cover rounded-t-lg"
          />
          <div class="p-4">
            <h3 class="text-xl font-semibold text-gray-800">{{ voyage.destination }}</h3>
            <p class="text-gray-600 mt-1">
              Du {{ voyage.date_depart }} au {{ voyage.date_retour }} –
              <span class="font-bold text-blue-500">{{ voyage.prix }}€</span>
            </p>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { ref, onMounted } from 'vue'
import axios from 'axios'

const voyages = ref([])

onMounted(async () => {
  try {
    const response = await axios.get('/api/voyages') // Ton API Laravel
    voyages.value = response.data
  } catch (error) {
    console.error('Erreur lors du chargement des voyages :', error)
  }
})
</script>
