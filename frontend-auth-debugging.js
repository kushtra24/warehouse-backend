// IMPORTANT: Add this code to your frontend application at localhost:3000

// ================================
// TOKEN AUTHENTICATION DEBUGGING
// ================================

// 1. When you receive the token after login, log it to make sure it's valid
function login(email, password) {
  return fetch('http://localhost:8000/api/login', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Accept': 'application/json'
    },
    credentials: 'include', // for cookies
    body: JSON.stringify({ email, password })
  })
  .then(response => response.json())
  .then(data => {
    console.log('Login response:', data); // Check this in browser console
    
    if (data.token) {
      // Store the token EXACTLY as received
      localStorage.setItem('auth_token', data.token);
      console.log('Token stored successfully:', data.token);
    } else {
      console.error('No token received in login response');
    }
    
    return data;
  });
}

// 2. When making requests to protected endpoints, MUST include Authorization header
function getUser() {
  // Get the token from localStorage
  const token = localStorage.getItem('auth_token');
  
  if (!token) {
    console.error('No token found in localStorage');
    return Promise.reject('No authentication token found');
  }
  
  console.log('Using token for request:', token);
  
  // Create headers object with Authorization header
  const headers = {
    'Accept': 'application/json',
    'Content-Type': 'application/json',
    'Authorization': `Bearer ${token}` // CRUCIAL: "Bearer " prefix with a space
  };
  
  console.log('Request headers:', headers);
  
  return fetch('http://localhost:8000/api/user', {
    method: 'GET',
    headers: headers,
    credentials: 'include' // for cookies
  })
  .then(response => {
    console.log('Response status:', response.status);
    return response.json();
  })
  .then(data => {
    console.log('User data:', data);
    return data;
  })
  .catch(error => {
    console.error('Error fetching user:', error);
    throw error;
  });
}

// 3. Test function to add to your frontend code
function testAuthentication() {
  console.log('=== TESTING AUTHENTICATION ===');
  console.log('Stored token:', localStorage.getItem('auth_token'));
  
  // First try to get user data with current token
  getUser()
    .then(data => {
      console.log('Authentication successful:', data);
    })
    .catch(error => {
      console.error('Authentication failed, trying to login again...');
      
      // If failed, try to login again
      return login('test@example.com', 'password')
        .then(() => getUser());
    })
    .then(data => {
      console.log('Final result:', data);
    })
    .catch(error => {
      console.error('All authentication attempts failed');
    });
}

// Call this function to test your authentication flow
// testAuthentication();

// ================================
// ADD THIS TO YOUR AXIOS/FETCH CONFIGURATION
// ================================

// If using axios:
/*
import axios from 'axios';

// Create an axios instance
const api = axios.create({
  baseURL: 'http://localhost:8000/api',
  withCredentials: true,
  headers: {
    'Accept': 'application/json',
    'Content-Type': 'application/json'
  }
});

// Add request interceptor to include token in all requests
api.interceptors.request.use(
  config => {
    const token = localStorage.getItem('auth_token');
    if (token) {
      config.headers['Authorization'] = `Bearer ${token}`;
    }
    return config;
  },
  error => Promise.reject(error)
);

// Export the configured axios instance
export default api;
*/

// ================================
// FOR REACT APPLICATIONS
// ================================

/*
// AuthContext.js
import React, { createContext, useState, useEffect, useContext } from 'react';

const AuthContext = createContext(null);

export const AuthProvider = ({ children }) => {
  const [user, setUser] = useState(null);
  const [token, setToken] = useState(localStorage.getItem('auth_token'));
  const [loading, setLoading] = useState(true);

  // Initialize auth state
  useEffect(() => {
    if (token) {
      fetchUser();
    } else {
      setLoading(false);
    }
  }, []);

  const fetchUser = async () => {
    try {
      const response = await fetch('http://localhost:8000/api/user', {
        headers: {
          'Accept': 'application/json',
          'Authorization': `Bearer ${token}`
        },
        credentials: 'include'
      });
      
      if (response.ok) {
        const userData = await response.json();
        setUser(userData);
      } else {
        // Token is invalid
        logout();
      }
    } catch (error) {
      console.error('Error fetching user data:', error);
      logout();
    } finally {
      setLoading(false);
    }
  };

  const login = async (email, password) => {
    try {
      const response = await fetch('http://localhost:8000/api/login', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json'
        },
        credentials: 'include',
        body: JSON.stringify({ email, password })
      });

      if (!response.ok) {
        throw new Error('Login failed');
      }

      const data = await response.json();
      
      if (data.token) {
        localStorage.setItem('auth_token', data.token);
        setToken(data.token);
        setUser(data.user);
        return true;
      }
      
      return false;
    } catch (error) {
      console.error('Login error:', error);
      return false;
    }
  };

  const logout = () => {
    localStorage.removeItem('auth_token');
    setToken(null);
    setUser(null);
  };

  return (
    <AuthContext.Provider 
      value={{ 
        user, 
        token,
        loading,
        login,
        logout,
        isAuthenticated: !!user
      }}
    >
      {children}
    </AuthContext.Provider>
  );
};

export const useAuth = () => useContext(AuthContext);
*/
