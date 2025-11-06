const switchBtn = document.querySelector(".switch");
if (localStorage.getItem("darkMode") === "true") {
  document.body.classList.add("active");
  if (switchBtn) switchBtn.classList.add("active");
}
if (switchBtn) {
  switchBtn.addEventListener("click", () => {
    document.body.classList.toggle("active");
    switchBtn.classList.toggle("active");
    localStorage.setItem("darkMode", document.body.classList.contains("active"));
  });
}
