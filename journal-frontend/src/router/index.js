import { createRouter, createWebHistory } from 'vue-router'

// Pages principales
import Login from '../views/Login.vue'
import Register from '../views/Register.vue'
import Dashboard from '../views/Dashboard.vue'
import Notes from '../views/Notes.vue'
import Trash from '../views/Trash.vue'
import Received from '../views/Received.vue'
import SentShares from '../views/SentShares.vue'
import Medias from '../views/Medias.vue'
import Profile from '../views/Profile.vue'

const routes = [
  {
    path: '/',
    name: 'Login',
    component: Login,
  },
  {
    path: '/register',
    name: 'Register',
    component: Register,
  },
  {
    path: '/dashboard',
    name: 'Dashboard',
    component: Dashboard,
  },
  // Corbeille
  {
    path: '/trash',
    name: 'Trash',
    component: Trash,
  },
  // Notes reçues
  {
    path: '/received',
    name: 'Received',
    component: Received,
  },
  // Partages envoyés
  {
    path: '/sent-shares',
    name: 'SentShares',
    component: SentShares,
  },
  // Medias (médias attachés aux notes)
  {
    path: '/medias',
    name: 'Medias',
    component: Medias,
  },
  // Profil utilisateur
  {
    path: '/profile',
    name: 'Profile',
    component: Profile,
  },
  // Création d'une nouvelle note
  {
    path: '/notes/new',
    name: 'NoteNew',
    component: Notes,
    props: { isNew: true },
  },
  // Affichage d'une note existante (DOIT ÊTRE APRÈS /notes/new pour éviter les conflits)
  {
    path: '/notes/:id',
    name: 'NoteDetail',
    component: Notes,
    props: route => ({ noteId: route.params.id, isNew: false }),
  },
  // Redirection pour les routes inconnues
  {
    path: '/:pathMatch(.*)*',
    redirect: '/',
  },
]

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes,
})

export default router
