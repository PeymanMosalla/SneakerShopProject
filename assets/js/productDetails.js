import { addToCartServer } from "./cart/cartService.js";
import { addToGuestCart } from "./cart/localCart.js";

const container = document.getElementById("product-details-container");
const UrlParams = new URLSearchParams(window.location.search);
const productId = UrlParams.get("id");
console.log(productId);

const fetchProductById = async (id) => {
  try {
    const res = await fetch(`includes/getproduct.php?id=${id}`);
    const data = await res.json();
    return data;
  } catch (err) {
    console.error("خطا در دریافت اطلاعات محصول", err);
    return null;
  }
};

const renderProduct = async () => {
  const product = await fetchProductById(productId);
  if (!product) {
    container.innerHTML = "<p>product not found</p>";
    return;
  }

  // رندر دکمه‌های سایز
  const sizesHTML =
    product.sizes && product.sizes.length > 0
      ? `<div class="sizes">
          ${product.sizes
            .map(
              (size) =>
                `<button type="button" class="size-btn" data-size="${size}">${size}</button>`
            )
            .join("")}
         </div>`
      : `<p><em>No sizes available.</em></p>`;

  container.innerHTML = `
    <div class="product-detail">
      <div class="product-img" style="background:url(${product.img});
      background-size: cover;
      background-position: center;" 
      alt="${product.name}"></div>
      <div class="inform-sizes">
            <div class="btns-container">
              ${sizesHTML}
              <button class="add-to-cart-btn">Add to cart</button>
            </div>
        <div class="inform">
          <p class="product-name">${product.name}</p>
          <span class="product-price" data-value="${product.price}">${product.price} $</span>
        </div>
      </div>
    </div>
  `;

  let selectedSize = null;

  // فعال کردن انتخاب سایز
  document.querySelectorAll(".size-btn").forEach((btn) => {
    btn.addEventListener("click", () => {
      document
        .querySelectorAll(".size-btn")
        .forEach((b) => b.classList.remove("active"));
      btn.classList.add("active");
      selectedSize = btn.dataset.size;
      console.log(selectedSize);
    });
  });

  const addToCartHandler = async (productId, selectedSize, quantity = 1) => {
    if (!selectedSize) {
      alert("لطفاً یک سایز انتخاب کنید.");
      return;
    }

    const res = await addToCartServer(productId, selectedSize, quantity);
    if (res.code === "not_logged_in") {
      const productData = {
        product_id: productId,
        size: selectedSize,
        quantity: quantity,
        name: document.querySelector(".product-name").textContent,
        price: document.querySelector(".product-price").dataset.value,
        img: document.querySelector(".product-img").src,
      };
      addToGuestCart(productData);
      alert(
        "Product added to cart (guest). Please log in to save permanently."
      );
      return;
    }
    if (res.success) {
      alert("Product added to cart.");
    } else {
      alert(res.message || "Failed to add to cart");
    }
  };

  document.querySelector(".add-to-cart-btn").addEventListener("click", () => {
    addToCartHandler(productId, selectedSize, 1);
  });
};
renderProduct();
