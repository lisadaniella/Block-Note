<template>
  <div class="flex min-h-screen bg-[#f9f6fa]">
    <!-- Sidebar -->
    <Sidebar :user="user" />

    <!-- Contenu principal -->
    <div class="flex-1 p-6 flex justify-center">
      <div class="w-full max-w-2xl bg-white p-8 rounded-2xl shadow-lg">

        <h1 class="text-2xl font-bold text-purple-600 mb-6">Modifier mon profil</h1>

        <!-- Photo profil -->
        <div class="flex items-center gap-6 mb-6">
          <div class="relative w-24 h-24">
            <img
              v-if="user.photo_profil"
              :src="user.photo_profil"
              class="w-24 h-24 rounded-full object-cover border-2 border-purple-400 shadow"
            />
            <div
              v-else
              class="w-24 h-24 rounded-full bg-purple-200 text-purple-700
                     flex items-center justify-center font-bold text-xl shadow"
            >
              {{ initials }}
            </div>

            <!-- Overlay + bouton changer -->
            <label
              class="absolute inset-0 bg-purple-700 bg-opacity-40 rounded-full
                     opacity-0 hover:opacity-100 flex items-center justify-center
                     text-white text-sm font-semibold cursor-pointer transition"
            >
              Changer
              <input type="file" class="hidden" @change="onPhotoSelected" />
            </label>
          </div>

          <div>
            <p class="text-sm text-gray-500 mb-1">Formats: jpg, png, gif (max 2MB)</p>
          </div>
        </div>

        <!-- Formulaire -->
        <form @submit.prevent="submit" class="space-y-4">

          <div>
            <label class="block text-sm font-medium text-gray-700">Nom</label>
            <input
              v-model="form.name"
              class="mt-1 block w-full border border-purple-200 rounded-xl px-4 py-2
                     focus:outline-none focus:ring-2 focus:ring-purple-400 transition"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">Email</label>
            <input
              v-model="form.email"
              type="email"
              class="mt-1 block w-full border border-purple-200 rounded-xl px-4 py-2
                     focus:outline-none focus:ring-2 focus:ring-purple-400 transition"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">Mot de passe (laisser vide pour ne pas changer)</label>
            <input
              v-model="form.password"
              type="password"
              class="mt-1 block w-full border border-purple-200 rounded-xl px-4 py-2
                     focus:outline-none focus:ring-2 focus:ring-purple-400 transition"
            />
          </div>

          <!-- Boutons -->
          <div class="flex justify-between items-center mt-6">
            <button
              type="button"
              @click="goBack"
              class="px-4 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 transition"
            >
              Retour
            </button>

            <div class="flex gap-2">
              <button
                type="button"
                @click="nextStep"
                class="px-4 py-2 rounded-xl bg-purple-100 text-purple-700 hover:bg-purple-200 transition"
              >
                Suivant
              </button>
              <button
                type="submit"
                class="px-4 py-2 rounded-xl bg-purple-600 text-white hover:bg-purple-700 transition"
              >
                Enregistrer
              </button>
            </div>
          </div>
        </form>

      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import { useRouter } from 'vue-router'
import Sidebar from '@/components/Sidebar.vue'
import api from '@/plugins/axios.ts'

const router = useRouter()
const user = ref({})
const form = ref({ name: '', email: '', password: '' })

onMounted(async () => {
  try {
    const res = await api.get('/user')
    user.value = res.data.data
    form.value.name = user.value.name || ''
    form.value.email = user.value.email || ''
  } catch (err) {
    console.error('Erreur chargement profil:', err)
  }
})

const initials = computed(() => user.value.name ? user.value.name.charAt(0).toUpperCase() : '?')

const onPhotoSelected = async (e) => {
  const file = e.target.files[0]
  if (!file) return
  const fd = new FormData()
  fd.append('photo', file)
  try {
    const res = await api.post('/upload-profile-photo', fd, { headers: { 'Content-Type': 'multipart/form-data' } })
    user.value.photo_profil = res.data.photo_url
    alert('Photo de profil mise à jour')
  } catch (err) {
    console.error('Erreur upload photo:', err)
    alert('Impossible d\'uploader la photo')
  }
}

const submit = async () => {
  try {
    const payload = { name: form.value.name, email: form.value.email }
    if (form.value.password) payload.password = form.value.password
    const res = await api.put('/user/update', payload)
    user.value = res.data.data
    alert('Profil mis à jour')
  } catch (err) {
    console.error('Erreur mise à jour profil:', err)
    alert('Impossible de mettre à jour le profil')
  }
}

const goBack = () => router.push('/dashboard')
const nextStep = () => router.push('/medias')
</script>
