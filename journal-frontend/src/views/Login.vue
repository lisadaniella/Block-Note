<script setup>
import { ref } from 'vue';
import api from '../plugins/axios.js';
import imageUrl from '@/assets/images/femme-cahier.jpg';
import { useRouter } from 'vue-router'; 

const router = useRouter(); //  Initialisation du router

const name = ref('');
const email = ref('');
const password = ref('');
const message = ref('');
const messageClass = ref('');
const showPassword = ref(false);
const submitting = ref(false);

const togglePassword = () => (showPassword.value = !showPassword.value);

const handleLogin = async () => {
  submitting.value = true;
  message.value = '';

  try {
    const response = await api.post('/login', {
      email: email.value,
      password: password.value
    });

    //  Enregistrer le token
    localStorage.setItem('auth_token', response.data.token);

    //  Message de succès
    message.value = 'Connexion réussie ! Redirection...';
    messageClass.value = 'text-green-600';

    // Redirection vers le Dashboard après une courte pause
    setTimeout(() => {
      router.push('/dashboard');
    }, 1000);

  } catch (error) {
    message.value = error.response?.data?.message || 'Erreur lors de la connexion';
    messageClass.value = 'text-red-600';
  } finally {
    submitting.value = false;
  }
};
</script>

<template>
  <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-[#fff1f7] via-[#ffeaf1] to-[#f9dce6] px-6">
    <div class="w-full max-w-5xl grid grid-cols-1 md:grid-cols-2 bg-white rounded-3xl shadow-2xl overflow-hidden">

      <!-- Illustration avec texte -->
      <div class="hidden md:flex flex-col justify-center items-center relative bg-gradient-to-br from-[#fbd3e9] to-[#f9c5d1] p-10">
        <img
          :src="imageUrl"
          alt="Illustration"
          class="w-4/5 max-w-sm rounded-2xl drop-shadow-lg"
        />
          <p class="mt-2 text-gray-500">Connectez-vous à votre journal personnel.</p>

      </div>

      <!-- Formulaire -->
      <div class="flex flex-col justify-center p-10 md:p-14 bg-white">
        <div class="text-center mb-8">
          <h5 class="text-4xl font-extrabold text-[#ed4b87] tracking-tight">
             Connectez-vous pour accéder à vos notes privées
          </h5>
        </div>

        <form @submit.prevent="handleLogin" class="space-y-5">
          <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nom complet</label>
            <input
              v-model="name"
              id="name"
              type="text"
              placeholder="Entrez votre nom complet"
              class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#f4a6b6] focus:border-[#f9c5d1] transition text-gray-800 placeholder-gray-400"
              required
            />
          </div>

          <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
            <input
              v-model="email"
              id="email"
              type="email"
              placeholder="Entrez votre adresse e-mail"
              class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#f4a6b6] focus:border-[#f9c5d1] transition text-gray-800 placeholder-gray-400"
              required
            />
          </div>

          <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Mot de passe</label>
            <div class="relative">
              <input
                v-model="password"
                :type="showPassword ? 'text' : 'password'"
                id="password"
                placeholder="Entrez votre mot de passe"
                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#f4a6b6] focus:border-[#f9c5d1] transition text-gray-800 placeholder-gray-400 pr-12"
                required
              />
              <button
                type="button"
                @click="togglePassword"
                class="absolute right-3 top-3 text-sm text-gray-500 hover:text-[#e85a8e]"
              >
                {{ showPassword ? 'Masquer' : 'Voir' }}
              </button>
            </div>
          </div>

          <button
           type="submit"
            :disabled="submitting"
            class="w-full py-3 rounded-xl text-lg font-semibold text-black shadow-md transition transform hover:scale-[1.03] hover:shadow-lg disabled:opacity-60 bg-gradient-to-r from-[#e85a8e] via-[#ee5d92] to-[#f9a7c0]"
          >
            {{ submitting ? 'Connexion...' : 'Se connecter' }}
          </button>

        </form>

        <p v-if="message" :class="messageClass" class="text-center mt-4 text-sm font-medium">
          {{ message }}
        </p>

        <p class="text-center text-gray-600 mt-8 text-sm antialiased">
          Pas encore de compte ?
          <router-link
            to="/register"
            class="text-[#e85a8e] font-semibold hover:underline decoration-2"
          >
            Créez-en un ici
          </router-link>
        </p>
      </div>
    </div>
  </div>
</template>

<style scoped>
div {
  animation: fadeIn 0.8s ease-in-out;
}
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(15px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>
