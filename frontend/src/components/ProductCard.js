/**
 * Product Card Component
 * Displays product information in a card format
 */

import React from 'react';
import { Link } from 'react-router-dom';

const ProductCard = ({ product }) => {
  // Placeholder image if product image is not available
  const imageSrc = product.image 
    ? `/assets/images/${product.image}` 
    : 'https://via.placeholder.com/300x300?text=No+Image';

  return (
    <div className="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
      <Link to={`/product/${product.id}`}>
        <div className="relative h-64 overflow-hidden bg-gray-200">
          <img
            src={imageSrc}
            alt={product.name}
            className="w-full h-full object-cover hover:scale-110 transition-transform duration-300"
            onError={(e) => {
              e.target.src = 'https://via.placeholder.com/300x300?text=No+Image';
            }}
          />
          {product.featured && (
            <span className="absolute top-2 right-2 bg-yellow-400 text-yellow-900 px-3 py-1 rounded-full text-xs font-semibold">
              Featured
            </span>
          )}
        </div>
      </Link>
      
      <div className="p-4">
        <Link to={`/product/${product.id}`}>
          <h3 className="text-lg font-semibold text-gray-800 hover:text-primary-600 transition mb-2">
            {product.name}
          </h3>
        </Link>
        
        <p className="text-gray-600 text-sm mb-3 line-clamp-2">
          {product.description}
        </p>
        
        <div className="flex items-center justify-between">
          <span className="text-2xl font-bold text-primary-600">
            ${parseFloat(product.price).toFixed(2)}
          </span>
          
          <Link
            to={`/product/${product.id}`}
            className="bg-primary-600 text-white px-4 py-2 rounded-lg hover:bg-primary-700 transition text-sm"
          >
            View Details
          </Link>
        </div>
        
        {product.stock > 0 ? (
          <p className="text-green-600 text-xs mt-2">In Stock: {product.stock}</p>
        ) : (
          <p className="text-red-600 text-xs mt-2">Out of Stock</p>
        )}
      </div>
    </div>
  );
};

export default ProductCard;
