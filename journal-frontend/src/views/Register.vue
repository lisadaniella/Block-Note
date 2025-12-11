<template>
  <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-[#fff1f7] via-[#ffeaf1] to-[#f9dce6] px-6">
    <div class="w-full max-w-2xl bg-white/90 backdrop-blur-md rounded-3xl shadow-2xl p-10 md:p-14 transition-all duration-500 hover:shadow-[0_0_30px_rgba(232,90,142,0.25)]">
      <!-- Titre -->
      <div class="text-center mb-10">
        <h2 class="text-4xl font-extrabold text-[#ed4b87] tracking-tight">
          Crée ton compte 
        </h2>
        <p class="text-gray-600 mt-2 text-sm">
          Rejoins ton espace personnel et commence à écrire tes pensées.
        </p>
      </div>

      <!-- Formulaire -->
      <form @submit.prevent="registerUser" class="space-y-6">
        <!-- Nom complet -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Nom complet</label>
          <input
            v-model="form.name"
            type="text"
            placeholder="Ex : Lisa Mbadinga"
            class="w-full px-5 py-3.5 border rounded-xl focus:ring-2 focus:ring-[#f4a6b6] focus:border-[#f9c5d1] transition text-gray-800 placeholder-gray-400"
            required
            autocomplete="name"
          />
          <p v-if="errors.name" class="text-red-500 text-sm mt-1">{{ errors.name }}</p>
        </div>

        <!-- Email -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
          <input
            v-model="form.email"
            type="email"
            placeholder="Ex : lisa@example.com"
            class="w-full px-5 py-3.5 border rounded-xl focus:ring-2 focus:ring-[#f4a6b6] focus:border-[#f9c5d1] transition text-gray-800 placeholder-gray-400"
            required
            autocomplete="email"
          />
          <p v-if="errors.email" class="text-red-500 text-sm mt-1">{{ errors.email }}</p>
        </div>

        <!-- Mot de passe -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Mot de passe</label>
          <div class="relative">
            <input
              v-model="form.password"
              :type="showPassword ? 'text' : 'password'"
              placeholder="••••••••"
              class="w-full px-5 py-3.5 border rounded-xl focus:ring-2 focus:ring-[#f4a6b6] focus:border-[#f9c5d1] transition text-gray-800 placeholder-gray-400 pr-12"
              required
              autocomplete="new-password"
            />
            <button
              type="button"
              @click="togglePassword"
              class="absolute right-3 top-3 text-sm text-gray-500 hover:text-[#e85a8e]"
            >
              {{ showPassword ? 'Masquer' : 'Voir' }}
            </button>
          </div>
          <p v-if="errors.password" class="text-red-500 text-sm mt-1">{{ errors.password }}</p>
        </div>

        <!-- Confirmation -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Confirme ton mot de passe</label>
          <div class="relative">
            <input
              v-model="form.password_confirmation"
              :type="showConfirmPassword ? 'text' : 'password'"
              placeholder="••••••••"
              class="w-full px-5 py-3.5 border rounded-xl focus:ring-2 focus:ring-[#f4a6b6] focus:border-[#f9c5d1] transition text-gray-800 placeholder-gray-400 pr-12"
              required
              autocomplete="new-password"
            />
            <button
              type="button"
              @click="toggleConfirmPassword"
              class="absolute right-3 top-3 text-sm text-gray-500 hover:text-[#e85a8e]"
            >
              {{ showConfirmPassword ? 'Masquer' : 'Voir' }}
            </button>
          </div>
        </div>

        <!-- Messages -->
        <p v-if="errorMessage" class="text-red-500 text-sm mb-2 text-center">{{ errorMessage }}</p>
        <p v-if="successMessage" class="text-green-500 text-sm mb-2 text-center">{{ successMessage }}</p>

        <!-- Bouton -->
        <button
          type="submit"
          class="w-full py-3.5 rounded-xl text-lg font-semibold text-black shadow-md transition-all duration-300 
                 transform hover:scale-[1.03] hover:shadow-lg bg-gradient-to-r 
                 from-[#ee6a98] via-[#f08fb5] to-[#f9bad1]
                 hover:from-white hover:to-white hover:text-[#ee6a98] hover:border hover:border-[#ee6a98]"
        >
          Valider
        </button>

        <!-- Lien -->
        <p class="mt-6 text-center text-sm text-gray-600">
          Déjà un compte ?
          <router-link
            to="/login"
            class="text-[#ed4b87] font-semibold hover:underline decoration-2"
          >
            Connecte-toi
          </router-link>
        </p>
      </form>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import api from '../plugins/axios'
import { useRouter } from 'vue-router'

const router = useRouter()

interface FormRegister {
  name: string
  email: string
  password: string
  password_confirmation: string
}

const form = ref<FormRegister>({
  name: '',
  email: '',
  password: '',
  password_confirmation: ''
})

const errors = ref<{ [key: string]: string }>({})
const errorMessage = ref<string>('')
const successMessage = ref<string>('')

// Nouveaux refs pour gérer la visibilité des mots de passe
const showPassword = ref(false)
const showConfirmPassword = ref(false)
const togglePassword = () => (showPassword.value = !showPassword.value)
const toggleConfirmPassword = () => (showConfirmPassword.value = !showConfirmPassword.value)

const registerUser = async (): Promise<void> => {
  errorMessage.value = ''
  successMessage.value = ''
  errors.value = {}

  try {
    const response = await api.post('/register', form.value)
    successMessage.value = response.data.message || 'Compte créé avec succès !'
    form.value = { name: '', email: '', password: '', password_confirmation: '' }
    setTimeout(() => router.push('/login'), 2000)
  } catch (error: any) {
    if (error.response && error.response.data) {
      const data = error.response.data
      if (data.errors) {
        for (const key in data.errors) errors.value[key] = data.errors[key][0]
      } else errorMessage.value = data.message || 'Erreur serveur.'
    } else errorMessage.value = 'Erreur de connexion au serveur.'
  }
}
</script>

<style scoped>
div {
  animation: fadeIn 0.8s ease-in-out;
}
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(15px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>
