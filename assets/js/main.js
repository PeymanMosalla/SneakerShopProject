document.addEventListener("DOMContentLoaded", () => {
  const slides = document.querySelectorAll(".slider-item");
  let current = 0;

  const nextBtn = document.querySelector(".next");
  const prevBtn = document.querySelector(".prev");
  const indicatorsContainer = document.getElementById("indicators");

  // ایجاد دکمه‌های دایره‌ای به تعداد اسلایدها
  slides.forEach((_, index) => {
    const dot = document.createElement("button");
    dot.addEventListener("click", () => {
      current = index;
      updateSlider();
    });
    indicatorsContainer.appendChild(dot);
  });

  const indicatorDots = indicatorsContainer.querySelectorAll("button");

  function updateSlider() {
    const offset = -current * 100;
    document.querySelector(
      ".slider-container"
    ).style.transform = `translateX(${offset}%)`;

    indicatorDots.forEach((dot) => dot.classList.remove("active"));
    indicatorDots[current].classList.add("active");
  }

  function nextSlide() {
    current = (current + 1) % slides.length;
    updateSlider();
  }

  function prevSlide() {
    current = (current - 1 + slides.length) % slides.length;
    updateSlider();
  }

  nextBtn.addEventListener("click", nextSlide);
  prevBtn.addEventListener("click", prevSlide);

  setInterval(nextSlide, 4000);
  updateSlider();
});

import {
  createProductCard,
  showWelcomeMessage,
} from "./modules/productsUtils.js";

const fetchUserLikes = async () => {
  try {
    const res = await fetch("includes/get_user_likes.php");
    const data = await res.json();
    return Array.isArray(data) ? data : [];
  } catch (err) {
    console.error("خطا در دریافت لایک‌ها:", err);
    return [];
  }
};

const fetchAndRenderLastThree = async () => {
  try {
    const res = await fetch("includes/getproduct.php");
    const products = await res.json();
    const likedIds = await fetchUserLikes();

    // سه محصول آخر
    const lastThree = products.slice(-3).map((product) => ({
      ...product,
      isLiked: likedIds.includes(Number(product.id)),
    }));

    const container = document.getElementById("latest-product-container");
    container.innerHTML = "";

    lastThree.forEach((product) => {
      container.appendChild(createProductCard(product));
    });
  } catch (error) {
    console.error("خطا در دریافت محصولات یا لایک‌ها:", error);
  }
};

document.addEventListener("DOMContentLoaded", () => {
  fetchAndRenderLastThree();
  showWelcomeMessage();
});
