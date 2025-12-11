<template>
  <!-- Container principal de la page -->
  <div class="min-h-screen bg-[#f9f6fa] flex items-start justify-center p-6">

    <!-- Card contenant le formulaire de note -->
    <div class="w-full max-w-2xl bg-white rounded-2xl shadow-lg p-6">

      <!-- Titre dynamique selon création ou modification -->
      <h2 class="text-2xl font-semibold mb-4 text-purple-600">
        {{ isEdit ? 'Modifier la note' : 'Nouvelle note' }}
      </h2>

      <!-- Input titre de la note -->
      <input
        v-model="note.titre"
        type="text"
        placeholder="Titre de la note"
        class="w-full border border-purple-200 rounded-xl p-3 mb-4 focus:outline-none focus:ring-2 focus:ring-purple-400"
      />

      <!-- Textarea pour le contenu -->
      <textarea
        v-model="note.contenu"
        placeholder="Contenu de la note..."
        rows="6"
        class="w-full border border-purple-200 rounded-xl p-3 mb-4 focus:outline-none focus:ring-2 focus:ring-purple-400 resize-none"
      ></textarea>

      <!-- Section ajout de médias -->
      <div class="mb-4">
        <label class="block text-gray-700 mb-2 font-medium">Ajouter des fichiers/images</label>

        <!-- Bouton stylé pour uploader des fichiers -->
        <label
          class="inline-block bg-gradient-to-r from-purple-500 to-pink-500 text-white px-4 py-2 rounded-xl cursor-pointer hover:from-purple-600 hover:to-pink-600 transition"
        >
          + Ajouter un média
          <input
            type="file"
            multiple
            @change="handleFilesUpload"
            class="hidden"
          />
        </label>

        <!-- Aperçu des médias uploadés avec hover subtil -->
        <div class="flex flex-wrap gap-2 mt-2">
          <img
            v-for="(file, index) in mediaPreviews"
            :key="index"
            :src="file"
            class="w-20 h-20 object-cover rounded-xl border border-purple-100 shadow-sm
                   transform transition duration-300 hover:scale-105 hover:shadow-md"
          />
        </div>
      </div>

      <!-- Choix de visibilité et partage -->
      <div class="mb-4 flex items-center gap-4">
        <!-- Radio Public -->
        <label class="flex items-center gap-2 cursor-pointer">
          <input type="radio" v-model="note.publique" :value="true" />
          <span>Public</span>
        </label>
        <!-- Radio Privé -->
        <label class="flex items-center gap-2 cursor-pointer">
          <input type="radio" v-model="note.publique" :value="false" />
          <span>Privé</span>
        </label>

        <!-- Bouton partage visible uniquement si la note est publique -->
        <button
          v-if="note.publique"
          @click="shareNote"
          class="ml-auto bg-purple-100 text-purple-700 px-3 py-1 rounded-xl text-sm hover:bg-purple-200 transition"
        >
          Partager
        </button>
      </div>

      <!-- Boutons Retour et Enregistrer côte à côte -->
      <div class="flex justify-between mt-4">
        <!-- Bouton Retour stylé avec gradient doux -->
        <button
          @click="router.push('/dashboard')"
          class="bg-gradient-to-r from-purple-200 to-pink-200 text-purple-700 px-4 py-2 rounded-xl
                 hover:from-purple-300 hover:to-pink-300 hover:shadow-sm transition"
        >
          ← Retour
        </button>

        <!-- Bouton Enregistrer / Mettre à jour -->
        <button
          @click="saveNote"
          class="bg-gradient-to-r from-purple-500 to-pink-500 text-white px-6 py-3 rounded-xl
                 hover:from-purple-600 hover:to-pink-600 transition"
        >
          {{ isEdit ? 'Mettre à jour' : 'Enregistrer' }}
        </button>
      </div>
    </div>

    <!-- Modal de partage -->
    <div v-if="showShareModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6">

        <!-- Titre modal -->
        <h3 class="text-xl font-semibold mb-4 text-purple-600">Partager la note</h3>

        <!-- Affichage chargement contacts -->
        <div v-if="loadingContacts" class="text-center py-4 text-gray-500">
          Chargement des contacts...
        </div>

        <!-- Liste contacts à cocher -->
        <div v-else class="max-h-64 overflow-y-auto mb-4 border border-purple-100 rounded-xl p-3">
          <div v-if="contacts.length === 0" class="text-center py-4 text-gray-500">
            Aucun contact disponible
          </div>
          <label
            v-for="contact in contacts"
            :key="contact.id"
            class="flex items-center gap-3 p-2 cursor-pointer hover:bg-purple-50 rounded"
          >
            <input type="checkbox" :value="contact.id" v-model="selectedContactIds" class="w-4 h-4" />
            <div>
              <div class="font-semibold text-sm">{{ contact.name }}</div>
              <div class="text-xs text-gray-500">{{ contact.email }}</div>
            </div>
          </label>
        </div>

        <!-- Boutons modal -->
        <div class="flex justify-end gap-2">
          <button
            @click="showShareModal = false"
            class="px-4 py-2 border border-gray-300 rounded-xl hover:bg-gray-100 transition"
          >
            Annuler
          </button>
          <button
            @click="confirmShare"
            :disabled="selectedContactIds.length === 0 || sharing"
            class="px-4 py-2 bg-purple-600 text-white rounded-xl hover:bg-purple-700 transition disabled:opacity-50 disabled:cursor-not-allowed"
          >
            {{ sharing ? 'Partage en cours...' : 'Partager' }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, defineProps } from 'vue'
import { useRouter } from 'vue-router'
import api from '@/plugins/axios.js'

// Props pour déterminer si création ou modification
const props = defineProps({
  noteId: { type: String, default: null },
  isNew: { type: Boolean, default: true }
})

const router = useRouter()
const isEdit = ref(!props.isNew) // état modification

// Objet représentant la note
const note = ref({
  id: null,
  titre: '',
  contenu: '',
  publique: false,
  medias: []
})

// Gestion des fichiers uploadés et prévisualisation
const mediaFiles = ref([])
const mediaPreviews = ref([])

// Variables modal partage
const showShareModal = ref(false)
const contacts = ref([])
const loadingContacts = ref(false)
const selectedContactIds = ref([])
const sharing = ref(false)

// Charger la note si modification
onMounted(async () => {
  if (!props.isNew && props.noteId) {
    try {
      const res = await api.get(`/notes/${props.noteId}`)
      note.value = res.data.data

      // Préparer les aperçus des médias existants
      mediaPreviews.value = note.value.medias.map(m =>
        m.chemin.startsWith('http') ? m.chemin : 'http://127.0.0.1:8000/api/media/' + m.chemin
      )
    } catch (err) {
      console.error('Erreur récupération note :', err)
      alert('Impossible de récupérer la note.')
    }
  }
})

// Fonction upload fichiers
const handleFilesUpload = (event) => {
  mediaFiles.value = Array.from(event.target.files)
  mediaPreviews.value = mediaFiles.value.map(file => URL.createObjectURL(file)) // créer URL temporaire pour aperçu
}

// Charger les contacts pour la modal partage
const loadContacts = async () => {
  if (contacts.value.length > 0) return // éviter rechargement
  loadingContacts.value = true
  try {
    const res = await api.get('/contacts')
    contacts.value = res.data?.data || []
  } catch (err) {
    console.error('Erreur récupération contacts :', err)
    alert('Impossible de charger les contacts.')
  } finally {
    loadingContacts.value = false
  }
}

// Ouvrir la modal de partage
const shareNote = async () => {
  await loadContacts() // charger les contacts avant ouverture
  showShareModal.value = true
}

// Confirmer le partage avec les contacts sélectionnés
const confirmShare = async () => {
  if (!note.value.id) return alert('Enregistrez la note avant de partager.')
  if (selectedContactIds.value.length === 0) return alert('Sélectionnez au moins un contact.')

  sharing.value = true
  try {
    // envoyer la note à tous les contacts cochés
    await Promise.all(selectedContactIds.value.map(userId =>
      api.post('/partages', { note_id: note.value.id, user_id: userId })
    ))
    alert('Note partagée avec succès !')
    showShareModal.value = false
    selectedContactIds.value = []
  } catch (err) {
    console.error('Erreur partage note :', err)
    alert('Erreur lors du partage.')
  } finally {
    sharing.value = false
  }
}

// Enregistrer ou mettre à jour la note
const saveNote = async () => {
  const formData = new FormData()
  formData.append('titre', note.value.titre)
  formData.append('contenu', note.value.contenu)
  formData.append('publique', note.value.publique ? 1 : 0)

  // Ajouter les fichiers uploadés
  mediaFiles.value.forEach(file => formData.append('medias[]', file))

  try {
    if (isEdit.value) await api.put(`/notes/${note.value.id}`, formData) // modification
    else await api.post('/notes', formData) // création

    router.push('/dashboard') // redirection après sauvegarde
  } catch (err) {
    console.error('Erreur sauvegarde note :', err)
    alert('Erreur lors de la sauvegarde.')
  }
}
</script>
