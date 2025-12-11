<template>
  <div class="flex min-h-screen bg-[#f9f6fa]">
    <!-- Sidebar -->
    <Sidebar :user="user" />

    <!-- Contenu principal -->
    <div class="flex-1 p-6">
      <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-purple-600 mb-2">Partages envoyés</h1>
        <p class="text-gray-500 text-sm mb-6">
          Ici se trouvent toutes les notes que tu as partagées avec tes amis. Tu peux voir la note ou annuler le partage.
        </p>

        <!-- Liste des partages envoyés -->
        <div v-if="sentShares.length > 0" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div
            v-for="share in sentShares"
            :key="share.partage_id"
            class="bg-white rounded-2xl shadow-md p-5 hover:shadow-xl hover:scale-105 transition"
          >
            <!-- En-tête du partage -->
            <div class="flex justify-between items-start mb-2">
              <div class="flex-1">
                <h3 class="font-semibold text-gray-800 text-lg">{{ share.note_titre }}</h3>
                <p v-if="share.destinataire" class="text-sm text-blue-600 font-medium mt-1">
                  Partagé avec {{ share.destinataire.name }} ({{ share.destinataire.email }})
                </p>
              </div>
              <span class="text-xs text-gray-400">{{ formatDate(share.created_at) }}</span>
            </div>

            <!-- Boutons actions -->
            <div class="flex gap-2 mt-3">
              <button
                @click="viewNote(share.note_id)"
                class="flex-1 px-4 py-2 bg-purple-600 text-white rounded-xl hover:bg-purple-700 transition text-sm"
              >
                Voir la note
              </button>
              <button
                @click="removeShare(share.partage_id)"
                class="flex-1 px-4 py-2 bg-red-100 text-red-600 rounded-xl hover:bg-red-200 transition text-sm"
              >
                Annuler le partage
              </button>
            </div>
          </div>
        </div>

        <!-- Message si aucun partage envoyé -->
        <div v-else class="text-center py-12 text-gray-400">
          ✉️ Aucun partage envoyé pour le moment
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
const sentShares = ref([])

// =======================
// Charger l'utilisateur et les partages envoyés
// =======================
onMounted(async () => {
  try {
    const resUser = await api.get('/user')
    user.value = resUser.data.data

    const resSent = await api.get('/partages/sent')
    sentShares.value = resSent.data.data || []
  } catch (err) {
    console.error('Erreur chargement partages envoyés:', err)
  }
})

// =======================
// Formater la date pour l'affichage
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
// Annuler le partage
// =======================
const removeShare = async (partageId) => {
  if (!partageId) return
  if (!confirm('Tu veux vraiment annuler ce partage ?')) return

  try {
    await api.delete(`/partages/${partageId}`)
    // Je mets à jour la liste directement côté front
    sentShares.value = sentShares.value.filter(s => s.partage_id !== partageId)
    alert('Partage annulé avec succès')
  } catch (err) {
    console.error('Erreur suppression partage:', err)
    alert('Impossible d’annuler le partage')
  }
}
</script>

<style scoped>
</style>
