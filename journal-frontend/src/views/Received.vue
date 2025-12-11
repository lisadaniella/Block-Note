<template>
  <div class="flex min-h-screen bg-[#f9f6fa]">
    <!-- Sidebar -->
    <Sidebar :user="user" />

    <!-- Contenu principal -->
    <div class="flex-1 p-6">
      <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-purple-600 mb-4">Notes reçues</h1>
        <p class="text-gray-500 text-sm mb-6">
          Ici se trouvent les notes que tes amis ont partagées avec toi.
        </p>

        <!-- Liste des notes reçues -->
        <div v-if="receivedNotes.length > 0" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div
            v-for="note in receivedNotes"
            :key="note.id"
            class="bg-white rounded-2xl shadow-md p-5 hover:shadow-xl hover:scale-105 transition relative"
          >
            <!-- En-tête note -->
            <div class="flex justify-between items-start mb-2">
              <div class="flex-1">
                <h3 class="font-semibold text-gray-800 text-lg">{{ note.titre }}</h3>
                <p class="text-sm text-blue-600 font-medium mt-1">Partagé par {{ note.shared_by }}</p>
              </div>
              <span class="text-xs text-gray-400">{{ formatDate(note.created_at) }}</span>
            </div>

            <!-- Contenu de la note -->
            <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ note.contenu }}</p>

            <!-- Médias si présents -->
            <div v-if="note.medias && note.medias.length" class="flex gap-2 mb-3 flex-wrap justify-center">
              <img
                v-for="(media, idx) in note.medias"
                :key="idx"
                :src="media.chemin.startsWith('http') ? media.chemin : 'http://127.0.0.1:8000/api/media/' + media.chemin"
                class="w-20 h-20 sm:w-24 sm:h-24 object-cover rounded-lg shadow-sm"
              />
            </div>

            <!-- Boutons actions -->
            <div class="flex gap-2 mt-3">
              <button
                @click="viewNote(note.id)"
                class="flex-1 px-4 py-2 bg-purple-600 text-white rounded-xl hover:bg-purple-700 transition text-sm"
              >
                Voir la note
              </button>
              <button
                @click="removeReceivedShare(note.partage_id)"
                class="flex-1 px-4 py-2 bg-red-100 text-red-600 rounded-xl hover:bg-red-200 transition text-sm"
              >
                Supprimer le partage
              </button>
            </div>
          </div>
        </div>

        <!-- Message si aucune note reçue -->
        <div v-else class="text-center py-12 text-gray-400">
          📭 Aucune note partagée pour le moment
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import Sidebar from '@/components/Sidebar.vue'
import api from '@/plugins/axios.js'

const router = useRouter()
const user = ref({})
const receivedNotes = ref([])

// =======================
// Charger l’utilisateur et les notes reçues
// =======================
onMounted(async () => {
  try {
    const resUser = await api.get('/user')
    user.value = resUser.data.data

    const resReceived = await api.get('/partages/received')
    receivedNotes.value = resReceived.data.data || []
  } catch (err) {
    console.error('Erreur chargement notes reçues:', err)
  }
})

// =======================
// Formater la date comme je veux
// =======================
const formatDate = (dateString) => {
  if (!dateString) return ''
  const date = new Date(dateString)
  return date.toLocaleDateString(undefined, { day: '2-digit', month: 'short', year: 'numeric' })
}

// =======================
// Voir la note complète
// =======================
const viewNote = (noteId) => {
  router.push({ name: 'NoteDetail', params: { id: noteId } })
}

// =======================
// Supprimer le partage reçu
// =======================
const removeReceivedShare = async (partageId) => {
  if (!partageId) return
  if (!confirm('Tu veux vraiment supprimer ce partage ?')) return

  try {
    await api.delete(`/partages/${partageId}`)
    // Je mets à jour la liste pour retirer ce partage
    receivedNotes.value = receivedNotes.value.filter(n => n.partage_id !== partageId)
    alert('Partage supprimé')
  } catch (err) {
    console.error('Erreur suppression partage reçu:', err)
    alert('Impossible de supprimer le partage')
  }
}
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
