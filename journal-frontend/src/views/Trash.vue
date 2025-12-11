<template>
  <div class="flex min-h-screen bg-[#f9f6fa]">
    <!-- Sidebar -->
    <Sidebar
      :user="user"
      @show-profile="openProfile"
      @show-notes="goToDashboard"
      @show-partages="goToDashboard"
      @show-medias="openMedias"
      @show-corbeille="fetchTrash"
      @update-photo="uploadProfilePhoto"
    />

    <!-- Contenu principal -->
    <div class="flex-1 p-6">
      <!-- Header -->
      <div class="mb-6">
        <h1 class="text-3xl font-bold text-purple-600">Corbeille</h1>
        <p class="text-gray-500 mt-2">
          Ici sont toutes tes notes supprimées. Tu peux les restaurer ou les supprimer définitivement.
        </p>
      </div>

      <!-- Grille de notes -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <div
          v-for="note in trashedNotes"
          :key="note.id"
          class="bg-white rounded-2xl shadow-lg p-5 hover:shadow-2xl transition relative border-l-2 border-red-500"
        >
          <!-- Titre de la note -->
          <h3 class="font-semibold text-gray-800 text-lg mb-2">{{ note.titre }}</h3>

          <!-- Contenu -->
          <p class="text-gray-600 text-sm line-clamp-3 mb-3">{{ note.contenu }}</p>

          <!-- Médias si présents -->
          <div v-if="note.medias && note.medias.length" class="flex flex-wrap justify-center gap-2 mb-3">
            <img
              v-for="(media, idx) in note.medias"
              :key="idx"
              :src="media.chemin.startsWith('http') ? media.chemin : 'http://127.0.0.1:8000/api/media/' + media.chemin"
              class="w-20 h-20 object-cover rounded-lg shadow-sm"
            />
          </div>

          <!-- Date de suppression -->
          <div class="text-xs text-gray-400 mb-3 border-t pt-2">
            Supprimée le: {{ formatDate(note.deleted_at) }}
          </div>

          <!-- Boutons actions -->
          <div class="flex gap-2">
            <button
              @click="restoreNote(note.id)"
              class="flex-1 bg-gradient-to-r from-green-400 to-green-500 hover:from-green-500 hover:to-green-600 text-white px-3 py-2 rounded-xl text-sm transition"
            >
              Restaurer
            </button>
            <button
              @click="permanentlyDelete(note.id)"
              class="flex-1 bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-3 py-2 rounded-xl text-sm transition"
            >
              Supprimer définitivement
            </button>
          </div>
        </div>

        <!-- Message si corbeille vide -->
        <div v-if="trashedNotes.length === 0" class="col-span-full text-center text-gray-400 mt-10 py-12">
          <p class="text-lg">La corbeille est vide</p>
          <p class="text-sm mt-2">Les notes supprimées apparaîtront ici</p>
        </div>
      </div>

      <!-- Bouton retour au dashboard -->
      <button
        @click="goToDashboard"
        class="fixed bottom-8 right-8 bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white px-6 py-3 rounded-2xl shadow-lg flex items-center gap-2 transition transform hover:scale-105"
      >
        ← Retour au dashboard
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import Sidebar from '@/components/Sidebar.vue'
import api from '@/plugins/axios.js'

const router = useRouter()
const user = ref({ photo_profil: null, name: '', id: null })
const trashedNotes = ref([])

// =======================
// Récupère les infos utilisateur et les notes supprimées depuis l'API
// =======================
const fetchTrash = async () => {
  try {
    const resUser = await api.get('/user')
    user.value = resUser.data.data

    const resTrash = await api.get('/trash')
    trashedNotes.value = resTrash.data.data || []
  } catch (err) {
    console.error('Erreur chargement corbeille :', err)
  }
}

onMounted(fetchTrash)

// =======================
// Restaurer une note de la corbeille
// =======================
const restoreNote = async (noteId) => {
  if (!confirm('Êtes-vous sûr de vouloir restaurer cette note ?')) return

  try {
    await api.post(`/notes/${noteId}/restore`)
    await fetchTrash() // Met à jour la liste
    alert('Note restaurée avec succès')
  } catch (err) {
    console.error('Erreur restauration :', err)
    alert('Erreur lors de la restauration')
  }
}

// =======================
// Supprimer définitivement une note
// =======================
const permanentlyDelete = async (noteId) => {
  if (!confirm('Cette action supprimera la note définitivement et irrévocablement. Êtes-vous sûr ?')) return

  try {
    await api.delete(`/notes/${noteId}/permanent`)
    await fetchTrash() // Met à jour la liste
    alert('Note supprimée définitivement')
  } catch (err) {
    console.error('Erreur suppression définitive :', err)
    alert('Erreur lors de la suppression')
  }
}

// =======================
// Navigation
// =======================
const goToDashboard = () => router.push('/dashboard')
const openProfile = () => console.log('Profil ouvert')
const openMedias = () => console.log('Galerie médias ouverte')

// =======================
// Upload photo
// =======================
const uploadProfilePhoto = async (file) => {
  if (!file) return
  const formData = new FormData()
  formData.append('photo', file)
  try {
    const res = await api.post('/upload-profile-photo', formData, { headers: { 'Content-Type': 'multipart/form-data' } })
    user.value.photo_profil = res.data.photo_url
  } catch (err) {
    console.error(err)
  }
}

// =======================
// Formater la date
// =======================
const formatDate = (dateString) => {
  if (!dateString) return ''
  const date = new Date(dateString)
  return date.toLocaleDateString(undefined, {
    day: '2-digit',
    month: 'short',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}
</script>

<style scoped>
.line-clamp-3 {
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
