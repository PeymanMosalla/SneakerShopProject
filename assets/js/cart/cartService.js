const API = "includes"; //مسیر پوشه php 

export async function addToCartServer(productId, size, quantity = 1) {
  const formData = new URLSearchParams();
  formData.append("product_id", productId);
  formData.append("size", size);
  formData.append("quantity", quantity);

  const res = await fetch(`${API}/add_to_cart.php`, {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded",
    },
    body: formData.toString(),
  });

  return res.json();
}

export async function getCartServer() {
  const res = await fetch(`${API}/get_cart.php`);
  return res.json();
}

export async function updateCartServer(cartId, quantity, size = null) {
  const form = new URLSearchParams();
  form.append("cart_id", cartId);
  if (quantity !== null) form.append("quantity", quantity);
  if (size !== null) form.append("size", size);
  const res = await fetch(`${API}/update_cart.php`, {
    method: "POST",
    body: form,
  });
  return res.json();
}

export async function removeFromCartServer(cartId) {
  const form = new URLSearchParams();
  form.append("cart_id", cartId);
  const res = await fetch(`${API}/remove_from_cart.php`, {
    method: "POST",
    body: form,
  });
  return res.json();
}
