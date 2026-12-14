document.querySelectorAll("[data-slider]").forEach((section) => {
  const track = section.querySelector(".slide-track");
  const cards = section.querySelectorAll(".slide-track .cards > *");
  console.log(cards);
  const prevButton = section.querySelector(".js-slider-prev");
  const nextButton = section.querySelector(".js-slider-next");
  const counter = section.querySelector("[data-slider-counter]");
  const dotsContainer = section.querySelector("[data-slider-dots]");

  if (!track || cards.length === 0) {
    return;
  }

  const dots = [];

  function buildDots() {
    if (!dotsContainer) return;
    dotsContainer.innerHTML = "";
    dots.length = 0;
    cards.forEach((_, i) => {
      const dot = document.createElement("span");
      dot.className = "slider-dot";
      if (i === 0) dot.classList.add("is-active");
      dotsContainer.appendChild(dot);
      dots.push(dot);
    });
  }

  function cardScrollLeft(card) {
    return (
      card.getBoundingClientRect().left -
      track.getBoundingClientRect().left +
      track.scrollLeft
    );
  }

  function currentIndex() {
    const trackRect = track.getBoundingClientRect();
    let closest = 0;
    let closestDist = Infinity;
    cards.forEach((card, i) => {
      const dist = Math.abs(card.getBoundingClientRect().left - trackRect.left);
      if (dist < closestDist) {
        closestDist = dist;
        closest = i;
      }
    });
    return closest;
  }

  function updateUI() {
    const i = currentIndex();
    if (counter) {
      counter.innerHTML = `<b>${i + 1}</b> / <span>${cards.length}</span>`;
    }
    dots.forEach((dot, di) => {
      dot.classList.toggle("is-active", di === i);
    });
    if (!prevButton || !nextButton) return;
    prevButton.disabled = i === 0;
    nextButton.disabled = i === cards.length - 1;
    section.dispatchEvent(new CustomEvent("slider-change", { detail: { index: i } }));
  }

  function goLeft() {
    const i = currentIndex();

    // if on first item
    if (i === 0) return;

    const target = i - 1;
    track.scrollTo({ left: cardScrollLeft(cards[target]), behavior: "smooth" });
  }

  function goRight() {
    const i = currentIndex();

    // if on last item
    if (i === cards.length - 1) return;

    const target = i + 1;
    track.scrollTo({ left: cardScrollLeft(cards[target]), behavior: "smooth" });
  }

  prevButton?.addEventListener("click", (e) => {
    e.preventDefault();
    goLeft();
  });

  nextButton?.addEventListener("click", (e) => {
    e.preventDefault();
    goRight();
  });

  section.addEventListener("keydown", (e) => {
    if (e.key === "ArrowLeft") {
      e.preventDefault();
      goLeft();
    } else if (e.key === "ArrowRight") {
      e.preventDefault();
      goRight();
    }
  });

  track.addEventListener("scroll", updateUI);

  section.setAttribute("tabindex", "0");
  section.setAttribute("role", "region");
  section.setAttribute("aria-label", "Slider");

  buildDots();
  updateUI();
});
