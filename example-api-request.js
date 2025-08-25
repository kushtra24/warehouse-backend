// Example of how to use the token for subsequent API requests

// After successful login, you'll receive a token
// Store this token securely (e.g., in localStorage or HTTP-only cookie)
const token = 'your-token-from-login-response';

// When making a request to a protected endpoint like /api/user
fetch('http://localhost:8000/api/user', {
  method: 'GET',
  headers: {
    'Accept': 'application/json',
    'Content-Type': 'application/json',
    'Authorization': `Bearer ${token}`  // This is critical - must include "Bearer " prefix
  },
  credentials: 'include' // Important for including cookies if using SPA authentication
})
.then(response => {
  if (!response.ok) {
    throw new Error('Network response was not ok');
  }
  return response.json();
})
.then(data => {
  console.log('User data:', data);
})
.catch(error => {
  console.error('Error fetching user:', error);
});
