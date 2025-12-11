<script setup>


import { computed, ref } from 'vue'
import { useRouter } from 'vue-router'

// — Props utilisateur (reçu depuis le parent)
const props = defineProps({
  user: { type: Object, required: true }
})

// — Events envoyés au parent
const emit = defineEmits([
  'show-notes',
  'show-partages',
  'show-medias',
  'show-corbeille',
  'show-profile',
  'update-photo'
])

const router = useRouter()

// — Initiale de l’utilisateur (si pas de photo)
const userInitial = computed(() =>
  props.user.name ? props.user.name.charAt(0).toUpperCase() : '?'
)

// — Item actif dans le menu
const activeItem = ref('notes')

// — Fonction pour mettre à jour le menu actif
const setActive = (item) => {
  activeItem.value = item
  switch(item) {
    case 'notes':
      emit('show-notes')
      router.push('/dashboard')
      break
    case 'partages':
      emit('show-partages')
      router.push('/sent-shares')
      break
    case 'medias':
      emit('show-medias')
      router.push('/medias')
      break
    case 'received':
      router.push('/received')
      break
    case 'corbeille':
      emit('show-corbeille')
      router.push('/trash')
      break
    case 'profil':
      emit('show-profile')
      router.push('/profile')
      break
  }
}

// — Upload de photo
const handlePhotoChange = (event) => {
  const file = event.target.files[0]
  if (file) {
    emit('update-photo', file)
  }
}
</script>

<template>
  <!-- Sidebar revisité pour correspondre parfaitement au style du login -->
  <aside class="w-64 bg-white shadow-xl rounded-r-2xl p-6 flex flex-col justify-between border-r border-purple-100">

    <!-- Titre -->
    <div class="text-2xl font-bold text-purple-600 mb-8">
      Block Notes
    </div>

    <!-- Menu amélioré -->
    <nav class="flex flex-col gap-3">
      <!-- Liste des items -->
      <div
        v-for="item in ['notes','partages','medias','received','corbeille','profil']"
        :key="item"
        @click="setActive(item)"

        class="flex items-center gap-3 px-4 py-3 rounded-2xl cursor-pointer transition-all
               hover:bg-gradient-to-r hover:from-purple-100 hover:to-pink-100
               active:scale-95"

        :class="{
          'bg-gradient-to-r from-purple-500 to-pink-500 text-white shadow-md':
          activeItem === item
        }"
      >

        <!-- Icône -->
        <span class="material-symbols-outlined">
          {{ item === 'notes' ? '' :
             item === 'partages' ? '' :
             item === 'received' ? '' :
             item === 'medias' ? '' :
             item === 'corbeille' ? '' :
             '' }}
        </span>

        <!-- Texte -->
        <span class="capitalize">
          {{ item === 'notes'
            ? 'Tableau de bord'
            : item === 'partages'
              ? 'Partages envoyés'
              : item === 'received'
                ? 'Notes reçues'
                : item === 'corbeille'
                  ? 'Corbeille'
                  : item }}
        </span>
      </div>
    </nav>

    <!-- Profil utilisateur -->
    <div class="mt-8 flex items-center gap-3 cursor-pointer">

      <!-- Photo -->
      <label class="relative w-12 h-12">
        <!-- Si photo existe -->
        <img
          v-if="props.user.photo_profil"
          :src="props.user.photo_profil"
          alt="Photo profil"
          class="w-12 h-12 rounded-full object-cover border-2 border-purple-400 shadow-sm"
        />

        <!-- Sinon initiale -->
        <div v-else
             class="w-12 h-12 rounded-full bg-purple-200 text-purple-700
                    flex items-center justify-center font-bold shadow-sm">
          {{ userInitial }}
        </div>

        <!-- Input fichier invisible -->
        <input
          type="file"
          class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
          @change="handlePhotoChange"
        />
      </label>

      <!-- Infos utilisateur -->
      <div class="flex flex-col">
        <span class="font-semibold text-gray-800">
          {{ props.user.name || 'Utilisateur' }}
        </span>
        <span class="text-sm text-gray-500">
          {{ props.user.bio || 'Aucune bio' }}
        </span>
      </div>
    </div>
  </aside>
</template>
