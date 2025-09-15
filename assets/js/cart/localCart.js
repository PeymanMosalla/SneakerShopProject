const KEY = 'guest_cart_v1';

export function getGuestCart() {
  try {
    const raw = localStorage.getItem(KEY);
    return raw ? JSON.parse(raw) : [];
  } catch {
    return [];
  }
}

export function saveGuestCart(items) {
  localStorage.setItem(KEY, JSON.stringify(items));
}

export function addToGuestCart(item) {
  const items = getGuestCart();
  // match by product_id + size
  const found = items.find(i => i.product_id == item.product_id && i.size == item.size);
  if (found) {
    found.quantity += item.quantity;
  } else {
    items.push(item);
  }
  saveGuestCart(items);
  return items;
}

export function updateGuestCart(cartIndexOrKey, quantity) {
  const items = getGuestCart();
  // if we use index:
  if (typeof cartIndexOrKey === 'number') {
    items[cartIndexOrKey].quantity = quantity;
  } else {
    // try match by product_id
    const f = items.find(i => i.cart_id == cartIndexOrKey || (i.product_id == cartIndexOrKey));
    if (f) f.quantity = quantity;
  }
  saveGuestCart(items);
  return items;
}

export function removeFromGuestCart(productId, size) {
  let items = getGuestCart();
  items = items.filter(i => !(i.product_id == productId && i.size == size));
  saveGuestCart(items);
  return items;
}
