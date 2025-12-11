// src/services/api.js
import axios from 'axios';

// Base URL de ton API Laravel
const api = axios.create({
    baseURL: 'http://journal-api.local/api',
    withCredentials: true, // 🔹 Très important pour Sanctum
    headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
    },
});

//  Fonction pour récupérer le cookie CSRF avant toute requête protégée
const ensureCsrfCookie = async () => {
    try {
        await api.get('/sanctum/csrf-cookie');
    } catch (err) {
        console.error('Erreur récupération CSRF cookie', err);
        throw err;
    }
};

// Requête GET avec CSRF garanti
export const get = async (url, config = {}) => {
    await ensureCsrfCookie();
    return api.get(url, config);
};

// Requête POST avec CSRF garanti
export const post = async (url, data, config = {}) => {
    await ensureCsrfCookie();
    return api.post(url, data, config);
};

// Requête PUT avec CSRF garanti
export const put = async (url, data, config = {}) => {
    await ensureCsrfCookie();
    return api.put(url, data, config);
};

// Requête DELETE avec CSRF garanti
export const del = async (url, config = {}) => {
    await ensureCsrfCookie();
    return api.delete(url, config);
};

// Exemple de fonction pour récupérer les notes
export const getNotes = async () => {
    const response = await get('/notes');
    return response.data;
};

// Exemple de fonction pour créer une note
export const createNote = async (note) => {
    const response = await post('/notes', note);
    return response.data;
};

export default api;
