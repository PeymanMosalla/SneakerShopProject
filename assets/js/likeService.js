export const toggleLike = async (productId) => {
  try {
    const res = await fetch("includes/toggle_like.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded",
      },
      body: `product_id=${productId}`,
    });

    const data = await res.json();
    return data.liked;
  } catch (err) {
    console.error("خطا در تغییر وضعیت لایک:", err);
    return null;
  }
};
