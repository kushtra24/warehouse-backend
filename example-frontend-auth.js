// Example frontend code for React/Vue/Angular running on localhost:3000
// Save this to reference for your frontend implementation

// API base URL (Laravel backend)
const API_URL = 'http://localhost:8000/api';

// Function to handle login
async function login(email, password) {
  try {
    const response = await fetch(`${API_URL}/login`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
      },
      credentials: 'include', // Important for cookie-based auth (if needed)
      body: JSON.stringify({ email, password })
    });
    
    if (!response.ok) {
      const errorData = await response.json();
      throw new Error(errorData.message || 'Login failed');
    }
    
    const data = await response.json();
    
    // Store the token in localStorage (or other secure storage)
    localStorage.setItem('auth_token', data.token);
    
    // You might also want to store user info
    localStorage.setItem('user', JSON.stringify(data.user));
    
    return data;
  } catch (error) {
    console.error('Login error:', error);
    throw error;
  }
}

// Function to fetch authenticated user data
async function getUser() {
  try {
    // Get token from storage
    const token = localStorage.getItem('auth_token');
    
    if (!token) {
      throw new Error('No authentication token found');
    }
    
    const response = await fetch(`${API_URL}/user`, {
      method: 'GET',
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${token}` // IMPORTANT: Include 'Bearer ' prefix
      },
      credentials: 'include' // Important for cookie-based auth (if needed)
    });
    
    if (!response.ok) {
      if (response.status === 401) {
        // Handle unauthorized (e.g., redirect to login)
        throw new Error('Authentication failed');
      }
      throw new Error('Failed to fetch user data');
    }
    
    return await response.json();
  } catch (error) {
    console.error('Get user error:', error);
    throw error;
  }
}

// Function to handle logout
async function logout() {
  try {
    const token = localStorage.getItem('auth_token');
    
    if (!token) {
      throw new Error('No authentication token found');
    }
    
    const response = await fetch(`${API_URL}/logout`, {
      method: 'POST',
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${token}`
      },
      credentials: 'include'
    });
    
    // Clear local storage
    localStorage.removeItem('auth_token');
    localStorage.removeItem('user');
    
    return await response.json();
  } catch (error) {
    console.error('Logout error:', error);
    // Still clear local storage even if the API call fails
    localStorage.removeItem('auth_token');
    localStorage.removeItem('user');
    throw error;
  }
}

// Example of how to use these functions in your frontend app:
/*
// Login
loginButton.addEventListener('click', async () => {
  try {
    const result = await login('test@example.com', 'password');
    console.log('Logged in successfully:', result);
    
    // After successful login, you can fetch user data
    const user = await getUser();
    console.log('User data:', user);
  } catch (error) {
    console.error('Login failed:', error);
  }
});

// Logout
logoutButton.addEventListener('click', async () => {
  try {
    await logout();
    console.log('Logged out successfully');
  } catch (error) {
    console.error('Logout failed:', error);
  }
});
*/

// Important notes for your frontend:
// 1. Always include 'Bearer ' before the token in Authorization header
// 2. Set credentials: 'include' for cross-domain requests with cookies
// 3. Make sure your frontend origin (localhost:3000) is listed in Laravel CORS config
// 4. Handle 401 responses appropriately (usually by redirecting to login)
