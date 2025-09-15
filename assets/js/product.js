import {
  createProductCard,
  showWelcomeMessage,
} from "./modules/productsUtils.js";

const container = document.getElementById("product-container");
const favoriteButton = document.querySelector(".favorite-filter");
const allButton = document.querySelector(".all-filter");
const newButton = document.querySelector(".new-filter");
const priceButton = document.querySelector(".price-filter");
const searchInput = document.getElementById("searchInput");

let allProduct = [];
let currentFilter = "all";

//  رندر کل محصولات
const renderProduct = (products = allProduct) => {
  container.innerHTML = "";
  const sortedProducts = products.sort((a, b) =>
    a.name.localeCompare(b.name)
  );
  sortedProducts.forEach((product) => {
    container.appendChild(createProductCard(product));
  });
};

//  محصولات لایک‌شده
const renderFilteredProducts = () => {
  container.innerHTML = "";
  const likedProducts = allProduct.filter((product) => product.isLiked);
  likedProducts.forEach((product) => {
    container.appendChild(createProductCard(product));
  });
};

//  محصولات جدید
const renderNewset = () => {
  container.innerHTML = "";
  const sortedNewest = [...allProduct].sort(
    (a, b) => new Date(b.created_at) - new Date(a.created_at)
  );
  sortedNewest.forEach((product) => {
    container.appendChild(createProductCard(product));
  });
};

//  فیلتر قیمت
const renderPriceHandler = () => {
  container.innerHTML = "";
  const expensiveCard = [...allProduct].sort((a, b) => {
    return Number(b.price) - Number(a.price);
  });
  expensiveCard.forEach((product) => {
    container.appendChild(createProductCard(product));
  });
};
const renderCheapestPriceHandler = () => {
  container.innerHTML = "";
  const expensiveCard = [...allProduct].sort((a, b) => {
    return Number(a.price) - Number(b.price);
  });
  expensiveCard.forEach((product) => {
    container.appendChild(createProductCard(product));
  });
};

let priceExpensiveFilter = true;
const togglePriceFilter = () => {
  if (priceExpensiveFilter) {
    renderPriceHandler();
  } else {
    renderCheapestPriceHandler();
  }
  priceExpensiveFilter = !priceExpensiveFilter;
};

//  دریافت لایک‌ها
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

//  دریافت محصولات
const fetchProducts = async () => {
  try {
    const res = await fetch("includes/getproduct.php");
    const products = await res.json();
    const likedIds = await fetchUserLikes();

    allProduct = products.map((product) => ({
      ...product,
      isLiked: likedIds.includes(Number(product.id)),
    }));

    renderProduct();
  } catch (err) {
    console.error("خطا در دریافت محصولات:", err);
  }
};

//  سرچ بدون رفرش
const searchHandler = () => {
  searchInput.addEventListener("keyup", async function () {
    let query = this.value.trim();

    if (query.length < 2) {
      renderProduct(allProduct); // اگر کمتر از ۲ حرف بود همه محصولات رو نشون بده
      return;
    }

    try {
      const res = await fetch("includes/search.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded",
        },
        body: new URLSearchParams({ query }),
      });

      const data = await res.json();
      renderProduct(data);
    } catch (err) {
      console.log(data);
      console.error("Search error:", err);
    }
  });
};

//  دکمه‌ها
allButton.addEventListener("click", () => {
  currentFilter = "all";
  renderProduct();
});
favoriteButton.addEventListener("click", () => {
  currentFilter = "favorite";
  renderFilteredProducts();
});
newButton.addEventListener("click", () => {
  currentFilter = "new";
  renderNewset();
});
priceButton.addEventListener("click", () => {
  currentFilter = "price";
  togglePriceFilter();
});

// شروع
document.addEventListener("DOMContentLoaded", () => {
  showWelcomeMessage();
  fetchProducts();
  searchHandler();
});
