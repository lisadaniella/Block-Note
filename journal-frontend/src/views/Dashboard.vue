<template>
  <!-- Page principale du dashboard : disposition en deux colonnes (Sidebar + contenu) -->
  <div class="flex min-h-screen bg-gradient-to-br from-[#faf5ff] to-[#fff7fb]">
    
    <!-- Barre latérale avec photo, navigation et filtres -->
    <Sidebar
      :user="user"
      @show-profile="openProfile"
      @show-notes="filterNotes('all')"
      @show-partages="filterNotes('shared')"
      @show-medias="openMedias"
      @show-corbeille="filterNotes('deleted')"
      @update-photo="uploadProfilePhoto"
    />

    <!-- Zone principale (header + stats + notes) -->
    <div class="flex-1 p-6">

      <!-- Header avec le champ de recherche + infos utilisateur -->
      <Header :user="user" v-model:search="searchQuery" />

      <!-- Petite section statistique (nombre de notes, partages, médias…) -->
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mt-6">
        <!-- Animation de fade sur les stats -->
        <transition-group name="fade" tag="div" class="grid grid-cols-1 sm:grid-cols-3 gap-6">
          
          <!-- Une carte par statistique -->
          <div
            v-for="(value, key) in stats"
            :key="key"
            class="stat-card rounded-2xl p-6 text-center"
          >
            <h3 class="text-lg text-gray-600 capitalize mb-1">{{ key }}</h3>
            <p class="text-3xl font-bold text-[#8b5cf6]">{{ value }}</p>
          </div>

        </transition-group>
      </div>

      <!-- Affichage des notes sous forme de grille -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-10">

        <!-- Chaque note est une carte NoteCard -->
        <NoteCard
          v-for="note in filteredNotesBySearch"
          :key="note.id"
          :note="note"
          @open-note="openNote"
          @note-deleted="onNoteDeleted"
        />

        <!-- Message si aucune note -->
        <div
          v-if="filteredNotesBySearch.length === 0"
          class="col-span-full text-center text-gray-400 mt-10"
        >
          Aucune note pour le moment
        </div>

      </div>

      <!-- Bouton flottant "Ajouter une note" -->
      <button
        @click="goToNewNote"
        class="fixed bottom-8 right-8 bg-gradient-to-r from-[#a78bfa] to-[#c084fc] text-white px-7 py-4 rounded-full shadow-xl hover:shadow-2xl hover:scale-105 transition flex items-center gap-3"
      >
        <span class="text-xl font-bold">+</span> Ajouter une note
      </button>

    </div>
  </div>
</template>

<script setup>
/*
  ================================
  IMPORT DES MODULES ET COMPOSANTS
  ================================
*/
import { ref, computed, onMounted, watch } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import Sidebar from '@/components/Sidebar.vue'
import Header from '@/components/Header.vue'
import NoteCard from '@/components/NoteCard.vue'
import api from '@/plugins/axios.js'

/*
  ================================
  VARIABLES RÉACTIVES
  ================================
*/

// Navigation
const router = useRouter()
const route = useRoute()

// Infos utilisateur connecté
const user = ref({ photo_profil: null, name: '', id: null })

// Statistiques du dashboard : { notes: X, partages: X, etc. }
const stats = ref({})

// Liste complète des notes
const notes = ref([])

// Liste filtrée selon recherche et catégories (corbeille, partages…)
const filteredNotes = ref([])

// Recherche dynamique (barre de recherche du header)
const searchQuery = ref('')

// Couleurs pastel pour certaines sections
const pastelColors = {
  notes: '#f8f0ff',
  partages: '#fef5f5',
  medias: '#f2f8ff',
}

/*
  ================================
  CHARGEMENT DES DONNÉES DU DASHBOARD
  ================================
*/
const fetchDashboard = async () => {
  try {
    // Récupérer les infos utilisateur
    const resUser = await api.get('/user')
    user.value = resUser.data.data

    // Récupérer stats + dernières notes
    const resDashboard = await api.get('/dashboard')

    stats.value = resDashboard.data.stats

    // Préparer les notes correctement
    notes.value = resDashboard.data.dernieres_notes.map(n => ({
      ...n,
      shared: n.shared || false,
      deleted: n.deleted || false,
      medias: n.medias || []
    }))

    // Trier par date (plus récente en premier)
    notes.value.sort((a, b) => new Date(b.created_at) - new Date(a.created_at))

    // Par défaut : on affiche toutes les notes non supprimées
    filteredNotes.value = [...notes.value]

  } catch (err) {
    console.error('Erreur chargement dashboard :', err)
  }
}

// Charger au démarrage
onMounted(fetchDashboard)

// Recharger si on revient sur la page (ex : après création de note)
watch(() => route.fullPath, () => {
  fetchDashboard()
})

/*
  ================================
  FILTRAGE PAR CATÉGORIE
  ================================
*/
const filterNotes = (type) => {
  switch(type){
    case 'all':
      filteredNotes.value = notes.value.filter(n => !n.deleted)
      break
    case 'shared':
      filteredNotes.value = notes.value.filter(n => n.shared && !n.deleted)
      break
    case 'deleted':
      filteredNotes.value = notes.value.filter(n => n.deleted)
      break
  }
}

/*
  ================================
  RECHERCHE DYNAMIQUE
  ================================
*/
const filteredNotesBySearch = computed(() => {
  if (!searchQuery.value) return filteredNotes.value

  return filteredNotes.value.filter(note =>
    note.titre.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
    note.contenu.toLowerCase().includes(searchQuery.value.toLowerCase())
  )
})

/*
  ================================
  ACTIONS VIA LA SIDEBAR
  ================================
*/
const openProfile = () => console.log('Ouverture du profil')
const openMedias = () => console.log('Ouverture galerie médias')

/*
  ================================
  UPLOAD PHOTO DE PROFIL
  ================================
*/
const uploadProfilePhoto = async (file) => {
  if (!file) return

  const formData = new FormData()
  formData.append('photo', file)

  try {
    const res = await api.post('/upload-profile-photo', formData, {
      headers: { 'Content-Type': 'multipart/form-data' }
    })

    // Mise à jour immédiate dans l'interface
    user.value.photo_profil = res.data.photo_url

  } catch (err) {
    console.error(err)
  }
}

/*
  ================================
  NAVIGATION : AJOUTER UNE NOTE
  ================================
*/
const goToNewNote = () => {
  router.push({ name: 'NoteNew' })
}

/*
  ================================
  NAVIGATION : OUVRIR UNE NOTE
  ================================
*/
const openNote = (noteId) => {
  router.push({ name: 'NoteDetail', params: { id: noteId } })
}

/*
  ================================
  SUPPRESSION (soft delete)
  ================================
*/
const onNoteDeleted = () => {
  // Je recharge le dashboard pour mettre à jour l'affichage
  fetchDashboard()
}
</script>

<style scoped>
/* Style pour les titres */
h3 {
  font-family: 'Poppins', sans-serif;
}

/* Animation d'apparition */
.fade-enter-active,
.fade-leave-active {
  transition: all 0.5s ease;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
  transform: translateY(20px);
}

/* Style amélioré des cartes statistiques */
.stat-card {
  background: linear-gradient(135deg, #f9f5ff, #fcecff);
  border: 1px solid #f3e8ff;
  transition: all .3s ease;
}

.stat-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 10px 20px rgba(139, 92, 246, 0.15);
}
</style>
