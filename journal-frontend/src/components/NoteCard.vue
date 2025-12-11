<template>
  <div
    class="bg-white rounded-2xl shadow-md p-4 hover:shadow-lg transition"
  >
    <!-- Header avec titre et bouton delete -->
    <div class="flex justify-between items-start mb-2">
      <h3 class="font-semibold text-gray-800 text-lg flex-1 cursor-pointer" @click="handleClick">{{ note.titre }}</h3>
      <button
        @click.stop="deleteNote"
        class="ml-2 text-red-500 hover:text-red-700 font-bold text-lg"
        title="Supprimer"
      >
        ×
      </button>
    </div>

    <!-- Contenu de la note -->
    <p class="text-gray-600 text-sm line-clamp-3 cursor-pointer" @click="handleClick">{{ note.contenu }}</p>

    <!-- Médias si présents -->
    <div v-if="note.medias && note.medias.length" class="mt-4 flex flex-wrap justify-center gap-2">
      <img
        v-for="(media, index) in note.medias"
        :key="index"
        :src="media.chemin.startsWith('http') ? media.chemin : 'http://127.0.0.1:8000/api/media/' + media.chemin"
        class="w-24 h-24 object-cover rounded-xl cursor-pointer"
        @click="handleClick"
      />
    </div>

    <!-- Statut public/privé -->
    <div class="mt-3 flex gap-2 items-center">
      <span v-if="note.shared" class="inline-block text-xs text-blue-700 font-medium bg-blue-50 px-2 py-1 rounded-full">
        Partagé par {{ note.shared_by || 'un utilisateur' }}
      </span>
      
      <span
        v-if="note.publique"
        class="inline-block text-xs text-green-600 font-medium bg-green-50 px-2 py-1 rounded-full"
      >
        Publique
      </span>
      <span
        v-else
        class="inline-block text-xs text-gray-500 font-medium bg-gray-100 px-2 py-1 rounded-full"
      >
        Privée
      </span>

      <!-- Date -->
      <p class="text-gray-400 text-xs ml-auto cursor-pointer" @click="handleClick">
        {{ formatDate(note.created_at) }}
      </p>
    </div>
  </div>
</template>

<script setup>
import { defineProps, defineEmits } from 'vue'
import api from '@/plugins/axios.js'

const props = defineProps({
  note: { type: Object, required: true }
})

const emit = defineEmits(['open-note', 'note-deleted'])

// Ouvrir la note en cliquant dessus
const handleClick = () => {
  emit('open-note', props.note.id)
}

// Supprimer la note (soft delete / corbeille)
const deleteNote = async () => {
  if (!confirm('Êtes-vous sûr de vouloir supprimer cette note ? Elle ira dans la corbeille.')) {
    return
  }

  try {
    await api.delete(`/notes/${props.note.id}`)
    // Émettre événement pour que le parent (Dashboard) recharge les notes
    emit('note-deleted', props.note.id)
  } catch (err) {
    console.error('Erreur suppression note:', err)
    alert('Erreur lors de la suppression')
  }
}

// Formater la date
const formatDate = (dateString) => {
  if (!dateString) return ''
  const date = new Date(dateString)
  return date.toLocaleDateString(undefined, {
    day: '2-digit',
    month: 'short',
    year: 'numeric'
  })
}
</script>

<style scoped>
.line-clamp-3 {
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;

  /* Version standard pour compatibilité */
  display: box;
  line-clamp: 3;
  box-orient: vertical;
}
</style>
