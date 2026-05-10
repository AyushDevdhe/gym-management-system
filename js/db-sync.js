/**
 * DB Sync Module
 * Handles two-way synchronization between localStorage and MySQL database
 */

const DBSync = {
  /**
   * Base URL for API endpoints
   */
  apiBaseUrl: 'api',

  /**
   * Synchronize localStorage with MySQL database (two-way sync)
   * @param {boolean} showAlert - Whether to show success/error alerts
   * @return {Promise} Promise that resolves when sync is complete
   */
  syncAll: async function(showAlert = true) {
    try {
      // Start by getting all MySQL data
      const mysqlData = await this.fetchFromMySQL();
      
      // Get localStorage data
      const localData = this.getLocalData();
      
      // Merge data (both ways)
      const { toLocalStorage, toMySQL } = this.mergeDatabases(localData, mysqlData);
      
      // Update localStorage with new/updated records from MySQL
      if (toLocalStorage.length > 0) {
        this.updateLocalStorage(toLocalStorage);
      }
      
      // Send new/updated records to MySQL
      if (toMySQL.length > 0) {
        await this.sendToMySQL(toMySQL);
      }
      
      const totalChanges = toLocalStorage.length + toMySQL.length;
      
      if (showAlert) {
        if (totalChanges > 0) {
          alert(`Sync complete: ${toLocalStorage.length} records updated in localStorage, ${toMySQL.length} records updated in MySQL`);
        } else {
          alert('Sync complete: Databases are already in sync');
        }
      }
      
      return {
        success: true,
        toLocalStorage: toLocalStorage.length,
        toMySQL: toMySQL.length
      };
    } catch (error) {
      console.error('Sync error:', error);
      if (showAlert) {
        alert(`Sync failed: ${error.message}`);
      }
      
      return {
        success: false,
        error: error.message
      };
    }
  },
  
  /**
   * Get all data from localStorage
   * @return {Object} Object with collection names as keys and arrays of items as values
   */
  getLocalData: function() {
    const data = {};
    
    // Get data from each collection
    Object.entries(GymDB.collections).forEach(([key, collection]) => {
      data[key] = GymDB.getAll(collection);
    });
    
    return data;
  },
  
  /**
   * Fetch all data from MySQL database
   * @return {Promise<Object>} Promise that resolves with data from MySQL
   */
  fetchFromMySQL: async function() {
    try {
      const collections = Object.keys(GymDB.collections);
      const data = {};
      
      // Fetch each collection from API
      for (const collection of collections) {
        // Convert collection name to API endpoint
        const endpoint = this.collectionToEndpoint(collection);
        if (!endpoint) continue; // Skip if no API endpoint available
        
        const response = await fetch(`${this.apiBaseUrl}/${endpoint}.php`);
        
        if (!response.ok) {
          const errorText = await response.text();
          throw new Error(`API error (${response.status}): ${errorText}`);
        }
        
        const result = await response.json();
        
        if (result.success) {
          data[collection] = result.data || [];
        } else {
          console.warn(`Warning: Failed to fetch ${collection} from MySQL:`, result.message);
          data[collection] = [];
        }
      }
      
      return data;
    } catch (error) {
      console.error('Error fetching data from MySQL:', error);
      throw error;
    }
  },
  
  /**
   * Update localStorage with records from MySQL
   * @param {Array} records - Array of records to update in localStorage
   */
  updateLocalStorage: function(records) {
    records.forEach(record => {
      const { collection, data } = record;
      
      // Check if record exists
      const existingItem = GymDB.getById(GymDB.collections[collection], data.id);
      
      if (existingItem) {
        // Update existing record
        GymDB.update(GymDB.collections[collection], data.id, data);
      } else {
        // Insert new record
        GymDB.insert(GymDB.collections[collection], data);
      }
    });
  },
  
  /**
   * Send records to MySQL database
   * @param {Array} records - Array of records to send to MySQL
   * @return {Promise} Promise that resolves when all records are sent
   */
  sendToMySQL: async function(records) {
    for (const record of records) {
      const { collection, data } = record;
      
      // Convert collection name to API endpoint
      const endpoint = this.collectionToEndpoint(collection);
      if (!endpoint) continue; // Skip if no API endpoint available
      
      const url = `${this.apiBaseUrl}/${endpoint}.php`;
      const method = data.id ? 'PUT' : 'POST';
      const apiUrl = data.id ? `${url}?id=${data.id}` : url;
      
      const response = await fetch(apiUrl, {
        method: method,
        headers: {
          'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
      });
      
      if (!response.ok) {
        const errorText = await response.text();
        throw new Error(`API error (${response.status}): ${errorText}`);
      }
      
      const result = await response.json();
      
      if (!result.success) {
        throw new Error(`API error: ${result.message}`);
      }
      
      // If this was a new record, update the ID in localStorage
      if (!data.id && result.data && result.data.id) {
        data.id = result.data.id;
        GymDB.update(GymDB.collections[collection], data.id, { id: result.data.id });
      }
    }
  },
  
  /**
   * Merge local and remote databases to determine what needs to be synced in each direction
   * @param {Object} localData - Data from localStorage
   * @param {Object} remoteData - Data from MySQL
   * @return {Object} Object with arrays of records to sync in each direction
   */
  mergeDatabases: function(localData, remoteData) {
    const toLocalStorage = []; // Records to update in localStorage
    const toMySQL = []; // Records to send to MySQL
    
    // Process each collection
    Object.keys(localData).forEach(collection => {
      // Skip if collection doesn't exist in remote data
      if (!remoteData[collection]) return;
      
      const localItems = localData[collection];
      const remoteItems = remoteData[collection];
      
      // Create maps for faster lookups
      const localMap = new Map(localItems.map(item => [item.id, item]));
      const remoteMap = new Map(remoteItems.map(item => [item.id, item]));
      
      // Check local items against remote
      localItems.forEach(localItem => {
        // If item has no ID yet, it needs to be sent to MySQL
        if (!localItem.id) {
          toMySQL.push({ collection, data: localItem });
          return;
        }
        
        const remoteItem = remoteMap.get(localItem.id);
        
        if (!remoteItem) {
          // Item exists locally but not in MySQL, send to MySQL
          toMySQL.push({ collection, data: localItem });
        } else {
          // Item exists in both places, compare updatedAt or createdAt timestamps
          const localTimestamp = localItem.updatedAt || localItem.createdAt;
          const remoteTimestamp = remoteItem.updatedAt || remoteItem.createdAt;
          
          if (localTimestamp && remoteTimestamp) {
            // If local is newer, send to MySQL
            if (new Date(localTimestamp) > new Date(remoteTimestamp)) {
              toMySQL.push({ collection, data: localItem });
            }
            // If remote is newer, update localStorage
            else if (new Date(remoteTimestamp) > new Date(localTimestamp)) {
              toLocalStorage.push({ collection, data: remoteItem });
            }
          }
        }
      });
      
      // Check for remote items that don't exist locally
      remoteItems.forEach(remoteItem => {
        if (!localMap.has(remoteItem.id)) {
          // Item exists in MySQL but not locally, add to localStorage
          toLocalStorage.push({ collection, data: remoteItem });
        }
      });
    });
    
    return { toLocalStorage, toMySQL };
  },
  
  /**
   * Convert collection name to API endpoint
   * @param {string} collection - Collection name
   * @return {string|null} API endpoint or null if not available
   */
  collectionToEndpoint: function(collection) {
    const mapping = {
      'members': 'members',
      'staff': 'staff',
      'equipment': 'equipment',
      'trainers': 'trainers',
      'users': 'users'
    };
    
    return mapping[collection] || null;
  }
}; 