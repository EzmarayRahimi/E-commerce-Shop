/**
 * Cart Context
 * Manages shopping cart state across the application
 */

import React, { createContext, useState, useEffect, useContext } from 'react';
import { cartAPI } from '../services/api';
import { useAuth } from './AuthContext';

const CartContext = createContext();

// Custom hook to use cart context
export const useCart = () => {
  const context = useContext(CartContext);
  if (!context) {
    throw new Error('useCart must be used within CartProvider');
  }
  return context;
};

export const CartProvider = ({ children }) => {
  const [items, setItems] = useState([]);
  const [total, setTotal] = useState(0);
  const [loading, setLoading] = useState(false);
  const { isAuthenticated } = useAuth();

  // Load cart when user is authenticated
  useEffect(() => {
    if (isAuthenticated) {
      loadCart();
    } else {
      setItems([]);
      setTotal(0);
    }
  }, [isAuthenticated]);

  const loadCart = async () => {
    setLoading(true);
    const response = await cartAPI.get();
    if (response.success) {
      setItems(response.data);
      setTotal(response.total);
    }
    setLoading(false);
  };

  const addToCart = async (productId, quantity = 1) => {
    const response = await cartAPI.add(productId, quantity);
    if (response.success) {
      await loadCart();
    }
    return response;
  };

  const updateQuantity = async (itemId, quantity) => {
    const response = await cartAPI.update(itemId, quantity);
    if (response.success) {
      await loadCart();
    }
    return response;
  };

  const removeItem = async (itemId) => {
    const response = await cartAPI.remove(itemId);
    if (response.success) {
      await loadCart();
    }
    return response;
  };

  const value = {
    items,
    total,
    loading,
    itemCount: items.length,
    addToCart,
    updateQuantity,
    removeItem,
    refreshCart: loadCart,
  };

  return <CartContext.Provider value={value}>{children}</CartContext.Provider>;
};
