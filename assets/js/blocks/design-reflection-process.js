document.querySelectorAll("[data-design-reflection-process]").forEach((block) => {
  const slider = block.querySelector("[data-slider]");
  const images = block.querySelectorAll(".step-image");

  if (!slider || images.length === 0) return;

  function syncImage(index) {
    images.forEach((img, i) => {
      img.classList.toggle("is-active", i === index);
    });
  }

  slider.addEventListener("slider-change", (e) => {
    syncImage(e.detail.index);
  });

  syncImage(0);
});
