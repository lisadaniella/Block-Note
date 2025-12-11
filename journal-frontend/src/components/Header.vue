<template>
  <!-- Header du dashboard / page notes -->
  <header class="flex justify-between items-center mb-6">

    <!-- Barre de recherche réduite et jolie -->
    <div class="flex gap-4 flex-1 max-w-md">
      <input
        type="text"
        placeholder="Rechercher une note..."
        v-model="search"
        class="border border-purple-200 rounded-full py-2 px-4 w-full
               focus:outline-none focus:ring-2 focus:ring-purple-400
               placeholder:text-gray-400"
      />
    </div>

    <!-- Profil utilisateur -->
    <div class="flex items-center gap-4 bg-white rounded-xl shadow-md px-4 py-2 ml-6">
      
      <!-- Photo ou initiale -->
      <img
        v-if="user.photo"
        :src="user.photo"
        alt="Photo de profil"
        class="w-12 h-12 rounded-full object-cover cursor-pointer border-2 border-purple-400 shadow-sm"
        @click="selectFile"
      />
      <div
        v-else
        class="w-12 h-12 rounded-full bg-purple-200 text-purple-700
               flex items-center justify-center font-bold shadow-sm cursor-pointer"
        @click="selectFile"
      >
        {{ userInitial }}
      </div>

      <!-- Infos utilisateur -->
      <div class="flex flex-col">
        <span class="font-semibold text-gray-800">{{ user.name || 'Utilisateur' }}</span>
        <span class="text-sm text-gray-500">{{ user.bio || 'Aucune bio' }}</span>
      </div>

      <!-- Input fichier invisible pour changer photo -->
      <input type="file" ref="fileInput" class="hidden" @change="uploadPhoto"/>
    </div>
  </header>

  <!-- Liste des notes filtrées -->
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    <div
      v-for="note in filteredNotes"
      :key="note.id"
      class="bg-white rounded-2xl shadow-md p-4 hover:shadow-lg transition cursor-pointer"
    >
      <h3 class="font-semibold text-gray-800">{{ note.title }}</h3>
      <p class="text-gray-600 mt-1">{{ note.content }}</p>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, defineProps } from 'vue'
import api from '@/plugins/axios.js'

// Props utilisateur et liste des notes
const props = defineProps({
  user: { type: Object, required: true },
  notes: { type: Array, default: () => [] } // liste des notes à afficher et filtrer
})

// Valeur de recherche
const search = ref('')

// Référence pour ouvrir le sélecteur de fichier
const fileInput = ref(null)

// Initiale de l'utilisateur si pas de photo
const userInitial = computed(() => props.user.name ? props.user.name.charAt(0).toUpperCase() : '?')

// Ouvre la fenêtre de sélection de fichier
const selectFile = () => fileInput.value.click()

// Upload et mise à jour de la photo de profil
const uploadPhoto = async (event) => {
  const file = event.target.files[0]
  if (!file) return

  const formData = new FormData()
  formData.append('photo', file)

  try {
    const response = await api.post('/upload-profile-photo', formData, {
      headers: { 'Content-Type': 'multipart/form-data' }
    })
    props.user.photo = response.data.photo_url
  } catch (error) {
    console.error('Erreur upload photo:', error)
  }
}

// Notes filtrées selon la recherche
const filteredNotes = computed(() => {
  if (!search.value) return props.notes
  return props.notes.filter(note =>
    note.title.toLowerCase().includes(search.value.toLowerCase()) ||
    note.content.toLowerCase().includes(search.value.toLowerCase())
  )
})
</script>
