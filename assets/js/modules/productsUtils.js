import { toggleLike } from "../likeService.js";

export const createProductCard = (product) => {
  const card = document.createElement("div");
  card.classList.add("product-card");

  const likeStatus = product.isLiked ? "liked" : "";
  card.innerHTML = `
  <a href="product.html?id=${product.id}">
  <div class="background-card" style="background-image:url('${product.img}')"></div>
  </a>
    <p>${product.name}</p>
    <div>
      <span>${product.price} $</span>
      <div>
        <i class="fa fa-heart like-icon ${likeStatus}" data-id="${product.id}"></i>
        <a href="product.html?id=${product.id}" class="card-btn">Purchase</a>
      </div>
    </div>
  `;

  const likeIcon = card.querySelector(".like-icon");
  likeIcon.addEventListener("click", async () => {
    const newStatus = await toggleLike(product.id);
    if (newStatus !== null) {
      product.isLiked = newStatus;
      likeIcon.classList.toggle("liked", newStatus);
    }
  });

  return card;
};

export async function showWelcomeMessage() {
  try {
    const response = await fetch("includes/get_username.php");
    const data = await response.json();
    const welcomeDiv = document.getElementById("welcome-message");
    welcomeDiv.textContent = data.username
      ? `Welcome, ${data.username}!`
      : "Welcome, guest!";
  } catch (error) {
    console.error("Error fetching username:", error);
  }
}
