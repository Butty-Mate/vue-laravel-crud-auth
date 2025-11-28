<script setup>
import { RouterLink, RouterView } from 'vue-router'
import { useAuthStore } from './stores/auth';

const authStore = useAuthStore
</script>

<template>
  <div>
    <header>
      <nav>
        <RouterLink to="/" class="nav">Home</RouterLink>
        <p v-if="authStore.user" class="text-white" >{{ authStore.user.name }}</p>
        <RouterLink to="/register" class="nav">Register</RouterLink>
      </nav>
    </header>
    <RouterView />
  </div>
</template>

<style scoped>

</style>
