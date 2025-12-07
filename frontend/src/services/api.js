/**
 * API Service
 * Handles all HTTP requests to the backend
 */

const API_BASE_URL = 'http://localhost/ecommerce-shop/backend/api';

/**
 * Generic fetch wrapper with error handling
 */
const fetchAPI = async (url, options = {}) => {
  try {
    const response = await fetch(url, {
      ...options,
      credentials: 'include', // Include cookies for session
      headers: {
        'Content-Type': 'application/json',
        ...options.headers,
      },
    });
    
    const data = await response.json();
    return data;
  } catch (error) {
    console.error('API Error:', error);
    return { success: false, message: 'Network error' };
  }
};

/**
 * Products API
 */
export const productsAPI = {
  // Get all products with optional filters
  getAll: (params = {}) => {
    const queryString = new URLSearchParams(params).toString();
    return fetchAPI(`${API_BASE_URL}/products.php?${queryString}`);
  },
  
  // Get single product by ID
  getById: (id) => {
    return fetchAPI(`${API_BASE_URL}/products.php?id=${id}`);
  },
  
  // Create new product (admin)
  create: (productData) => {
    return fetchAPI(`${API_BASE_URL}/products.php`, {
      method: 'POST',
      body: JSON.stringify(productData),
    });
  },
  
  // Update product (admin)
  update: (productData) => {
    return fetchAPI(`${API_BASE_URL}/products.php`, {
      method: 'PUT',
      body: JSON.stringify(productData),
    });
  },
  
  // Delete product (admin)
  delete: (id) => {
    return fetchAPI(`${API_BASE_URL}/products.php`, {
      method: 'DELETE',
      body: JSON.stringify({ id }),
    });
  },
};

/**
 * Authentication API
 */
export const authAPI = {
  // Register new user
  register: (userData) => {
    return fetchAPI(`${API_BASE_URL}/auth.php?action=register`, {
      method: 'POST',
      body: JSON.stringify(userData),
    });
  },
  
  // Login user
  login: (credentials) => {
    return fetchAPI(`${API_BASE_URL}/auth.php?action=login`, {
      method: 'POST',
      body: JSON.stringify(credentials),
    });
  },
  
  // Logout user
  logout: () => {
    return fetchAPI(`${API_BASE_URL}/auth.php?action=logout`, {
      method: 'POST',
    });
  },
  
  // Check authentication status
  check: () => {
    return fetchAPI(`${API_BASE_URL}/auth.php?action=check`);
  },
};

/**
 * Cart API
 */
export const cartAPI = {
  // Get cart items
  get: () => {
    return fetchAPI(`${API_BASE_URL}/cart.php`);
  },
  
  // Add item to cart
  add: (productId, quantity = 1) => {
    return fetchAPI(`${API_BASE_URL}/cart.php`, {
      method: 'POST',
      body: JSON.stringify({ product_id: productId, quantity }),
    });
  },
  
  // Update cart item quantity
  update: (itemId, quantity) => {
    return fetchAPI(`${API_BASE_URL}/cart.php`, {
      method: 'PUT',
      body: JSON.stringify({ id: itemId, quantity }),
    });
  },
  
  // Remove item from cart
  remove: (itemId) => {
    return fetchAPI(`${API_BASE_URL}/cart.php`, {
      method: 'DELETE',
      body: JSON.stringify({ id: itemId }),
    });
  },
};

/**
 * Categories API
 */
export const categoriesAPI = {
  // Get all categories
  getAll: () => {
    return fetchAPI(`${API_BASE_URL}/categories.php`);
  },
};

/**
 * Upload API
 */
export const uploadAPI = {
  // Upload product image
  uploadImage: async (file) => {
    const formData = new FormData();
    formData.append('image', file);
    
    try {
      const response = await fetch(`${API_BASE_URL}/upload.php`, {
        method: 'POST',
        credentials: 'include',
        body: formData,
      });
      
      return await response.json();
    } catch (error) {
      console.error('Upload Error:', error);
      return { success: false, message: 'Upload failed' };
    }
  },
};
