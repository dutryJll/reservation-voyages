<template>
  <div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Liste des voyages</h1>
    <ul>
      <li v-for="voyage in voyages" :key="voyage.id">
        {{ voyage.nom }} — {{ voyage.prix }}€
      </li>
    </ul>
  </div>
</template>

<script setup>
defineProps({
  voyages: Array
})
</script>
