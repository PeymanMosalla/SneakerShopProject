setTimeout(() => {
  const msgDiv = document.querySelector(".notification");
  if (msgDiv) {
    msgDiv.style.transition = "opacity 1s ease";
    msgDiv.style.opacity = "0";
  }
}, 3000);

setTimeout(() => {
  window.location.href = "./index.php";
}, 3500);
