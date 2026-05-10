/**
 * GymAPI - Client library for Gladiators Gym Management System API
 */
const GymAPI = {
  /**
   * Base URL for API requests
   */
  baseUrl: '',
  
  /**
   * Get the authentication token from localStorage
   * @returns {string|null} The authentication token or null if not logged in
   */
  getToken: function() {
    return localStorage.getItem('authToken');
  },
  
  /**
   * Helper function to set common headers for requests
   * @returns {Object} Headers object with authorization token if available
   */
  getHeaders: function() {
    const headers = {
      'Content-Type': 'application/json'
    };
    
    const token = this.getToken();
    if (token) {
      headers['Authorization'] = `Bearer ${token}`;
    }
    
    return headers;
  },
  
  /**
   * Common fetch wrapper with error handling
   * @param {string} url - The API endpoint
   * @param {Object} options - Fetch options
   * @returns {Promise} Promise that resolves to the response data
   */
  fetchWithErrorHandling: async function(url, options) {
    try {
      const response = await fetch(url, options);
      const data = await response.json();
      
      if (!response.ok) {
        throw new Error(data.message || 'An error occurred');
      }
      
      return data;
    } catch (error) {
      console.error('API Error:', error);
      
      // If API is unavailable, try to fall back to localStorage if GymDB exists
      if (typeof GymDB !== 'undefined' && url.includes('/api/')) {
        console.warn('API unavailable, falling back to local storage');
        return this.fallbackToLocalStorage(url, options);
      }
      
      throw error;
    }
  },
  
  /**
   * Fallback to localStorage if API is unavailable
   * @param {string} url - The API endpoint
   * @param {Object} options - Fetch options
   * @returns {Object} Mock response data from localStorage
   */
  fallbackToLocalStorage: function(url, options) {
    // Extract collection name from URL
    const urlParts = url.split('/');
    const collection = urlParts[urlParts.length - 1].replace('.php', '');
    
    if (!GymDB.collections[collection]) {
      return { success: false, message: 'Collection not found' };
    }
    
    const method = options.method || 'GET';
    let data = null;
    
    if (options.body) {
      try {
        data = JSON.parse(options.body);
      } catch (e) {
        data = {};
      }
    }
    
    switch (method) {
      case 'GET':
        const id = url.includes('?id=') ? url.split('?id=')[1] : null;
        if (id) {
          const item = GymDB.get(GymDB.collections[collection], id);
          return { success: !!item, data: item ? [item] : [] };
        } else {
          return { success: true, data: GymDB.getAll(GymDB.collections[collection]) };
        }
        
      case 'POST':
        const newId = GymDB.add(GymDB.collections[collection], data);
        return { success: true, message: `${collection} added successfully`, id: newId };
        
      case 'PUT':
        GymDB.update(GymDB.collections[collection], data.id, data);
        return { success: true, message: `${collection} updated successfully` };
        
      case 'DELETE':
        GymDB.remove(GymDB.collections[collection], data.id);
        return { success: true, message: `${collection} deleted successfully` };
        
      default:
        return { success: false, message: 'Method not supported' };
    }
  },
  
  /**
   * Members API
   */
  members: {
    /**
     * Get all members
     * @returns {Promise} Promise that resolves to an array of members
     */
    getAll: async function() {
      const data = await GymAPI.fetchWithErrorHandling(`${GymAPI.baseUrl}/api/members.php`, {
        method: 'GET',
        headers: GymAPI.getHeaders()
      });
      
      return data.data || [];
    },
    
    /**
     * Get a member by ID
     * @param {number} id - The member ID
     * @returns {Promise} Promise that resolves to the member object
     */
    getById: async function(id) {
      const data = await GymAPI.fetchWithErrorHandling(`${GymAPI.baseUrl}/api/members.php?id=${id}`, {
        method: 'GET',
        headers: GymAPI.getHeaders()
      });
      
      return data.data && data.data.length > 0 ? data.data[0] : null;
    },
    
    /**
     * Add a new member
     * @param {Object} member - The member data
     * @returns {Promise} Promise that resolves to the result
     */
    add: async function(member) {
      return await GymAPI.fetchWithErrorHandling(`${GymAPI.baseUrl}/api/members.php`, {
        method: 'POST',
        headers: GymAPI.getHeaders(),
        body: JSON.stringify(member)
      });
    },
    
    /**
     * Update a member
     * @param {Object} member - The member data with ID
     * @returns {Promise} Promise that resolves to the result
     */
    update: async function(member) {
      return await GymAPI.fetchWithErrorHandling(`${GymAPI.baseUrl}/api/members.php`, {
        method: 'PUT',
        headers: GymAPI.getHeaders(),
        body: JSON.stringify(member)
      });
    },
    
    /**
     * Delete a member
     * @param {number} id - The member ID
     * @returns {Promise} Promise that resolves to the result
     */
    delete: async function(id) {
      return await GymAPI.fetchWithErrorHandling(`${GymAPI.baseUrl}/api/members.php`, {
        method: 'DELETE',
        headers: GymAPI.getHeaders(),
        body: JSON.stringify({ id })
      });
    }
  },
  
  /**
   * Staff API
   */
  staff: {
    getAll: async function() {
      const data = await GymAPI.fetchWithErrorHandling(`${GymAPI.baseUrl}/api/staff.php`, {
        method: 'GET',
        headers: GymAPI.getHeaders()
      });
      
      return data.data || [];
    },
    
    getById: async function(id) {
      const data = await GymAPI.fetchWithErrorHandling(`${GymAPI.baseUrl}/api/staff.php?id=${id}`, {
        method: 'GET',
        headers: GymAPI.getHeaders()
      });
      
      return data.data && data.data.length > 0 ? data.data[0] : null;
    },
    
    add: async function(staff) {
      return await GymAPI.fetchWithErrorHandling(`${GymAPI.baseUrl}/api/staff.php`, {
        method: 'POST',
        headers: GymAPI.getHeaders(),
        body: JSON.stringify(staff)
      });
    },
    
    update: async function(staff) {
      return await GymAPI.fetchWithErrorHandling(`${GymAPI.baseUrl}/api/staff.php`, {
        method: 'PUT',
        headers: GymAPI.getHeaders(),
        body: JSON.stringify(staff)
      });
    },
    
    delete: async function(id) {
      return await GymAPI.fetchWithErrorHandling(`${GymAPI.baseUrl}/api/staff.php`, {
        method: 'DELETE',
        headers: GymAPI.getHeaders(),
        body: JSON.stringify({ id })
      });
    }
  },
  
  /**
   * Equipment API
   */
  equipment: {
    getAll: async function() {
      const data = await GymAPI.fetchWithErrorHandling(`${GymAPI.baseUrl}/api/equipment.php`, {
        method: 'GET',
        headers: GymAPI.getHeaders()
      });
      
      return data.data || [];
    },
    
    getById: async function(id) {
      const data = await GymAPI.fetchWithErrorHandling(`${GymAPI.baseUrl}/api/equipment.php?id=${id}`, {
        method: 'GET',
        headers: GymAPI.getHeaders()
      });
      
      return data.data && data.data.length > 0 ? data.data[0] : null;
    },
    
    add: async function(equipment) {
      return await GymAPI.fetchWithErrorHandling(`${GymAPI.baseUrl}/api/equipment.php`, {
        method: 'POST',
        headers: GymAPI.getHeaders(),
        body: JSON.stringify(equipment)
      });
    },
    
    update: async function(equipment) {
      return await GymAPI.fetchWithErrorHandling(`${GymAPI.baseUrl}/api/equipment.php`, {
        method: 'PUT',
        headers: GymAPI.getHeaders(),
        body: JSON.stringify(equipment)
      });
    },
    
    delete: async function(id) {
      return await GymAPI.fetchWithErrorHandling(`${GymAPI.baseUrl}/api/equipment.php`, {
        method: 'DELETE',
        headers: GymAPI.getHeaders(),
        body: JSON.stringify({ id })
      });
    }
  }
}; 