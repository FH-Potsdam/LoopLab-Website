const header = document.querySelector("header.site-nav-wrapper");

let scrollStop = 0;
let lastKnownScrollPosition = 0;
let ticking = false;
let showingMenu = false;
const DETACHED_CLASS = "detatched";

function doSomething() {
  if (lastKnownScrollPosition < 25) {
    header.classList.add("docked");
    header.classList.remove(DETACHED_CLASS);
    return;
  }

  header.classList.remove("docked");

  if (lastKnownScrollPosition < scrollStop && !showingMenu) {
    header.classList.add(DETACHED_CLASS);
    header.classList.remove("hidden");
    return;
  }

  header.classList.add("hidden");
  showingMenu = false;
}

document.addEventListener("scroll", () => {
  if (window.scrollY > lastKnownScrollPosition) {
    scrollStop = window.scrollY - 25;
  }
  lastKnownScrollPosition = window.scrollY;

  if (!ticking) {
    // Throttle the event to "do something" every 20ms
    setTimeout(() => {
      doSomething();
      ticking = false;
    }, 20);

    ticking = true;
  }
});
