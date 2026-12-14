document.querySelectorAll("[data-image-carousel]").forEach((carousel) => {
  const track = carousel.querySelector("[data-image-carousel-track]");
  const viewport = carousel.querySelector(".carousel-viewport");

  if (!track || !viewport) {
    return;
  }

  const buildTrack = () => {
    const baseItems = Array.from(track.children).filter(
      (item) => item.dataset.carouselClone !== "true",
    );

    track.querySelectorAll('[data-carousel-clone="true"]').forEach((node) => {
      node.remove();
    });

    if (baseItems.length < 2) {
      return;
    }

    let loopGuard = 0;
    const targetWidth = viewport.clientWidth * 2;

    while (track.scrollWidth < targetWidth && loopGuard < 20) {
      baseItems.forEach((item) => {
        const clone = item.cloneNode(true);
        clone.dataset.carouselClone = "true";
        track.appendChild(clone);
      });
      loopGuard += 1;
    }

    const duration = Math.max(20, baseItems.length * 6);
    track.style.setProperty("--carousel-duration", `${duration}s`);
  };

  if (document.readyState === "complete") {
    buildTrack();
  } else {
    window.addEventListener("load", buildTrack, { once: true });
  }

  window.addEventListener("resize", buildTrack);
});
