<template>
  <router-view></router-view> <!-- si tu utilises Vue Router -->
  <!-- ou pour Inertia : <component :is="component" :key="key" v-bind="props" /> -->
</template>

<script>
export default {
  name: 'App',
};
</script>
