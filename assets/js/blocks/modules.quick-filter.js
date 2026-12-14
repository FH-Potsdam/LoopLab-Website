let selected = new Set();

const buttons = document.querySelectorAll(
  "section.modules-quick-filter button.tag",
);

for (const button of buttons) {
  const name = button.textContent.trim();
  const buttonSelected = new CustomEvent("tagSelected", {
    detail: {
      name,
    },
  });
  const buttonDeSelected = new CustomEvent("tagDeSelected", {
    detail: {
      name,
    },
  });

  button.addEventListener("click", () => {
    if (selected.has(name)) {
      selected.delete(name);
      button.classList.remove("selected");
      button.classList.add("dashed");
      document.dispatchEvent(buttonDeSelected);
    } else {
      selected.add(name);

      button.classList.remove("dashed");
      button.classList.add("selected");
      document.dispatchEvent(buttonSelected);
    }
  });
}
