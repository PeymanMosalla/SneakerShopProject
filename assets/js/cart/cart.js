import { getCartServer } from "./cartService.js";

const API_DELETE = "/uniProject/includes/delete_from_cart.php";
const API_UPDATE = "/uniProject/includes/update_cart.php"; // برای آپدیت تعداد

async function renderCart() {
  const container = document.getElementById("cart-container");
  container.innerHTML = "در حال بارگذاری...";

  try {
    const res = await getCartServer();
    const items = res && res.items ? res.items : [];
    container.innerHTML = "";

    if (!items.length) {
      container.innerHTML = `<p>your cart is empty , for add go to <a href="products.php">product</a></p>`;
      return;
    }

    let finalTotal = 0; // جمع کل همه آیتم‌ها

    items.forEach((item) => {
      const cartId = item.cart_id ?? item.id ?? item.cartId ?? item.CartId;
      const totalPrice = Number(item.price) * Number(item.quantity);
      finalTotal += totalPrice;

      const div = document.createElement("div");
      div.classList.add("cart-item");
      div.dataset.cartId = cartId;
      div.dataset.unitPrice = item.price; // ذخیره قیمت واحد برای محاسبه بعدی

      div.innerHTML = `
        <img src="${item.img}" alt="${item.name}" />
        <div class="cart-name">${item.name}</div>
        <div class="cart-price">${Number(item.price).toLocaleString()} $</div>
        
        <div class="cart-qty">
          <button class="decrease-btn" data-id="${cartId}">-</button>
          <span class="qty-value">${item.quantity}</span>
          <button class="increase-btn" data-id="${cartId}">+</button>
        </div>

        <div class="cart-total">Total: <span class="total-value">${totalPrice.toLocaleString()}</span> $</div>

        ${item.size ? `<div class="cart-size">size: ${item.size}</div>` : ""}
        <div class="cart-actions">
          <button class="delete-btn" data-id="${cartId}">remove</button>
        </div>
      `;
      container.appendChild(div);
    });

    const finalTotalDiv = document.createElement("div");
    finalTotalDiv.classList.add("cart-final-total");
    finalTotalDiv.innerHTML = `
      <h3 class="total-price">total price for pay :  <span id="final-total">${finalTotal.toLocaleString()}</span> $</h3>
    `;
    container.appendChild(finalTotalDiv);

    container.addEventListener(
      "click",
      async (e) => {
        const btn = e.target.closest(".delete-btn");
        if (!btn) return;

        const cartId = btn.dataset.id;
        if (!cartId) {
          alert("Invalid item id");
          return;
        }

        if (!confirm("آیا مطمئن هستید که این آیتم حذف شود؟")) return;

        btn.disabled = true;
        btn.textContent = "در حال حذف...";

        try {
          const resp = await fetch(API_DELETE, {
            method: "POST",
            headers: {
              "Content-Type":
                "application/x-www-form-urlencoded; charset=UTF-8",
            },
            body: new URLSearchParams({ cart_id: cartId }).toString(),
            credentials: "same-origin",
          });

          const data = await resp.json();
          if (data.success) {
            const node = btn.closest(".cart-item");
            if (node) {
              node.remove();
              updateFinalTotal();
            }
            if (container.querySelectorAll(".cart-item").length === 0) {
              container.innerHTML = "<p>your cart is empty</p>";
            }
          } else {
            alert(data.message || "error in delete");
          }
        } catch (err) {
          console.error("Delete error:", err);
          alert("خطا در ارتباط با سرور");
        } finally {
          btn.disabled = false;
          btn.textContent = "delete";
        }
      },
      { once: false }
    );

    container.addEventListener("click", async (e) => {
      const decreaseBtn = e.target.closest(".decrease-btn");
      const increaseBtn = e.target.closest(".increase-btn");
      if (!decreaseBtn && !increaseBtn) return;

      const btn = decreaseBtn || increaseBtn;
      const cartId = btn.dataset.id;
      const cartItem = btn.closest(".cart-item");
      const unitPrice = Number(cartItem.dataset.unitPrice);
      const qtySpan = cartItem.querySelector(".qty-value");
      const totalSpan = cartItem.querySelector(".total-value");

      let currentQty = parseInt(qtySpan.textContent);

      if (decreaseBtn && currentQty > 1) currentQty--;
      if (increaseBtn) currentQty++;

      qtySpan.textContent = currentQty;
      totalSpan.textContent = (unitPrice * currentQty).toLocaleString();

      updateFinalTotal();

      try {
        await fetch(API_UPDATE, {
          method: "POST",
          headers: {
            "Content-Type": "application/x-www-form-urlencoded; charset=UTF-8",
          },
          body: new URLSearchParams({
            cart_id: cartId,
            quantity: currentQty,
          }).toString(),
          credentials: "same-origin",
        });
      } catch (err) {
        console.error("Update error:", err);
      }
    });

    function updateFinalTotal() {
      let newTotal = 0;
      container.querySelectorAll(".cart-item").forEach((item) => {
        const pricePerUnit = Number(item.dataset.unitPrice);
        const qty = Number(item.querySelector(".qty-value").textContent);
        newTotal += pricePerUnit * qty;
      });
      document.getElementById("final-total").textContent =
        newTotal.toLocaleString();
    }
  } catch (err) {
    console.error("خطا در دریافت سبد خرید:", err);
    container.innerHTML = "<p>خطا در بارگذاری سبد خرید.</p>";
  }
}

renderCart();
