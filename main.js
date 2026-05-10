// Simplified JavaScript without Firebase dependency
document.addEventListener('DOMContentLoaded', function() {
  console.log("Document loaded and ready");
  
  // Initialize any event listeners
  initializeEventListeners();
  
  // Check if user is logged in
  checkUserAuthentication();
});

// Initialize event listeners
function initializeEventListeners() {
  console.log("Initializing event listeners");
  
  // Handle all click events that might be in the page
  document.addEventListener('click', function(event) {
    // Prevent links from breaking if they're not fully implemented
    if (event.target.tagName === 'A' && event.target.getAttribute('href') === '#') {
      event.preventDefault();
      console.log('Prevented default action for incomplete link');
    }
  });
  
  // Google login button (if it exists)
  const googleLoginBtn = document.getElementById('google-login-btn');
  if (googleLoginBtn) {
    googleLoginBtn.addEventListener('click', function(event) {
      event.preventDefault();
      console.log("Google login clicked");
      alert("Google login is currently unavailable. Please use username/password login.");
    });
  }
}

// Check if user is already authenticated
function checkUserAuthentication() {
  const currentUser = localStorage.getItem('currentUser');
  if (currentUser) {
    console.log("User is already logged in:", JSON.parse(currentUser).name);
  } else {
    console.log("No user logged in");
  }
}

// Utility functions for pages
function navigateTo(url) {
  window.location.href = url;
}

function displayMessage(message, type = 'info') {
  console.log(`Message (${type}): ${message}`);
  alert(message);
}

// Export utilities for other scripts
window.GymUtils = {
  navigateTo,
  displayMessage
};
