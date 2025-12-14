import { createContext, useContext, useState, useEffect } from 'react';
import api, { getCsrfToken } from '../config/axios';
import toast from 'react-hot-toast';

const AuthContext = createContext();

export const useAuth = () => {
  const context = useContext(AuthContext);
  if (!context) {
    throw new Error('useAuth doit être utilisé dans AuthProvider');
  }
  return context;
};

export const AuthProvider = ({ children }) => {
  const [user, setUser] = useState(null);
  const [loading, setLoading] = useState(true);

  // Vérifier si l'utilisateur est connecté au chargement
  useEffect(() => {
    checkAuth();
  }, []);

  const checkAuth = async () => {
    try {
      // Important: Obtenir le token CSRF d'abord
      await getCsrfToken();
      const response = await api.get('/api/user');
      setUser(response.data.user);
    } catch (error) {
      setUser(null);
    } finally {
      setLoading(false);
    }
  };

  const register = async (name, email, password, password_confirmation) => {
    try {
      // Toujours obtenir le CSRF token avant
      await getCsrfToken();
      const response = await api.post('/api/register', {
        name,
        email,
        password,
        password_confirmation,
      });
      setUser(response.data.user);
      toast.success('Inscription réussie !');
      return response.data;
    } catch (error) {
      const message = error.response?.data?.message || 'Erreur lors de l\'inscription';
      toast.error(message);
      throw error;
    }
  };

  const login = async (email, password) => {
    try {
      // Toujours obtenir le CSRF token avant
      await getCsrfToken();
      const response = await api.post('/api/login', {
        email,
        password,
      });
      setUser(response.data.user);
      toast.success('Connexion réussie !');
      return response.data;
    } catch (error) {
      const message = error.response?.data?.message || 'Erreur lors de la connexion';
      toast.error(message);
      throw error;
    }
  };

  const logout = async () => {
    try {
      await api.post('/api/logout');
      setUser(null);
      toast.success('Déconnexion réussie !');
    } catch (error) {
      console.error('Erreur lors de la déconnexion', error);
    }
  };

  const value = {
    user,
    loading,
    register,
    login,
    logout,
    isAuthenticated: !!user,
    isAdmin: user?.role === 'admin',
    isUser: user?.role === 'user',
  };

  return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>;
};