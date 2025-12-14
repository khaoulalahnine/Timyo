import axios from 'axios';

const api = axios.create({
  baseURL: 'http://localhost:8000',
  withCredentials: true, // TRÈS IMPORTANT pour les cookies
  withXSRFToken: true, // IMPORTANT pour le token CSRF
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  }
});

// Fonction pour obtenir le token CSRF
export const getCsrfToken = async () => {
  await api.get('/sanctum/csrf-cookie');
};

export default api;