export const STORAGE_KEY = "products";

export const getProductsFromStorage = () => {
  const saved = localStorage.getItem(STORAGE_KEY);
  return saved ? JSON.parse(saved) : null;
};

export const saveProductsToStorage = (products) => {
  localStorage.setItem(STORAGE_KEY, JSON.stringify(products));
};

// افزودن یا آپدیت یک محصول در لیست
export const updateProduct = (updatedProduct) => {
  let products = getProductsFromStorage() || [];
  const index = products.findIndex((p) => p.id === updatedProduct.id);
  if (index !== -1) {
    products[index] = updatedProduct;
    saveProductsToStorage(products);
  }
  return products;
};

export const generateId = () => {
  return Math.floor(Math.random() * Math.pow(10, 15));
};

export const defaultProducts = [
  {
    id: generateId(),
    img: "./assets/images/banner1.jpg",
    name: "Air Force",
    price: "149 $",
    isLiked: false,
  },
  {
    id: generateId(),
    img: "./assets/images/banner2.jpg",
    name: "Air Max",
    price: "159 $",
    isLiked: false,
  },
  {
    id: generateId(),
    img: "./assets/images/banner3.jpg",
    name: "TN",
    price: "109 $",
    isLiked: false,
  },
];
