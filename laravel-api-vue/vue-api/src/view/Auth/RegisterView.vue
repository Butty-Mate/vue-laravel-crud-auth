<script setup>
import { useAuthStore } from '@/stores/auth';
import { storeToRefs } from 'pinia';
import { reactive } from 'vue';
const formData = reactive({
    name: '',
    email: '',
    password: '',
    password_confirmation: ''
});
const {errors} = storeToRefs(useAuthStore());
const { authenticate } = useAuthStore();

const errorTranslations = {
  name: 'Név',
  email: 'Email',
  password: 'Jelszó',
  password_confirmation: 'Jelszó megerősítés'
};
</script>

<template>
  <main>
    <h1 class="title">Register new account </h1>
    <form @submit.prevent="authenticate('register', formData);" class="w-1/2 mx-auto space-y-6">
      <div>
        <input type="text" placeholder="Name" v-model="formData.name" class="input-field" />
        <p v-if="errors.name" class="error">{{ errorTranslations.name }}: {{ errors.name[0] }}</p>
      </div>
      <div>
        <input type="email" placeholder="Email" v-model="formData.email" class="input-field" />
        <p v-if="errors.email" class="error">{{ errorTranslations.email }}: {{ errors.email[0] }}</p>
      </div>
      <div>
        <input type="password" placeholder="Password" v-model="formData.password" class="input-field" />
        <p v-if="errors.password" class="error">{{ errorTranslations.password }}: {{ errors.password[0] }}</p>
      </div>
      <div>
        <input type="password" placeholder="Confirm Password" v-model="formData.password_confirmation" class="input-field" />
      </div>
      <button class="primary-btn">Register</button>
    </form>
  </main>
</template>
