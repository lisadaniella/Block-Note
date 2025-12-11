<template>
  <div class="flex min-h-screen bg-[#f9f6fa]">
    <!-- Sidebar -->
    <Sidebar :user="user" />

    <!-- Contenu principal -->
    <div class="flex-1 p-6">
      <div class="max-w-5xl mx-auto">
        <h1 class="text-3xl font-bold text-purple-600 mb-2">Médias</h1>
        <p class="text-gray-500 text-sm mb-6">
          Tous les fichiers et images liés à tes notes apparaissent ici. Tu peux visualiser la note ou supprimer le média.
        </p>

        <!-- Message si aucun média -->
        <div v-if="medias.length === 0" class="text-gray-400 py-12 text-center text-lg">
          📁 Aucun média lié aux notes pour le moment
        </div>

        <!-- Grille des médias -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
          <div
            v-for="media in medias"
            :key="media.id"
            class="bg-white rounded-2xl shadow-md p-4 hover:shadow-xl hover:scale-105 transition flex flex-col"
          >
            <!-- Aperçu du média -->
            <img
              :src="mediaUrl(media)"
              class="w-full h-40 object-cover rounded-xl mb-3"
            />

            <!-- Infos -->
            <div class="text-sm text-gray-700 font-medium truncate">{{ media.type || 'fichier' }}</div>
            <div v-if="media.note" class="text-xs text-gray-500 mb-2">Note: {{ media.note.titre }}</div>

            <!-- Boutons actions -->
            <div class="mt-auto flex gap-2">
              <button
                @click="viewNote(media.note?.id)"
                v-if="media.note"
                class="flex-1 px-3 py-1 bg-purple-600 text-white rounded-xl hover:bg-purple-700 transition text-xs"
              >
                Voir la note
              </button>
              <button
                @click="deleteMedia(media.id)"
                class="flex-1 px-3 py-1 bg-red-100 text-red-600 rounded-xl hover:bg-red-200 transition text-xs"
              >
                Supprimer
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import Sidebar from '@/components/Sidebar.vue'
import api from '@/plugins/axios.ts'

const router = useRouter()
const user = ref({})
const medias = ref([])

// =======================
// Charger l’utilisateur et ses médias
// =======================
onMounted(async () => {
  try {
    const resUser = await api.get('/user')
    user.value = resUser.data.data

    const res = await api.get('/medias')
    medias.value = res.data.data || []
  } catch (err) {
    console.error('Erreur chargement médias:', err)
  }
})

// =======================
// Construire l’URL du média
// =======================
const mediaUrl = (media) => {
  if (!media) return ''
  if (media.chemin && media.chemin.startsWith('http')) return media.chemin
  if (media.chemin) return `http://127.0.0.1:8000/storage/${media.chemin}`
  return ''
}

// =======================
// Voir la note associée au média
// =======================
const viewNote = (noteId) => {
  if (!noteId) return
  router.push({ name: 'NoteDetail', params: { id: noteId } })
}

// =======================
// Supprimer le média
// =======================
const deleteMedia = async (id) => {
  if (!confirm('Supprimer ce média ?')) return
  try {
    await api.delete(`/medias/${id}`)
    medias.value = medias.value.filter(m => m.id !== id)
    alert('Média supprimé')
  } catch (err) {
    console.error('Erreur suppression média:', err)
    alert('Impossible de supprimer le média')
  }
}
</script>

<style scoped>
</style>
