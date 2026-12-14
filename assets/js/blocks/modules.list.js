const items = document.querySelectorAll(".modules-list .modules-card");
/**
 * A Set containing all selected topics
 * @type {Set<string>}
 */
const selectedItems = new Set();

function applyFilter() {
  items.forEach((item) => {
    /**
     * An Array of all topics a module has
     * @type {string[]}
     */
    const topics = item.dataset.topics.trim().split(";");
    item.hidden =
      selectedItems.size > 0 &&
      !topics.some((topic) => selectedItems.has(topic));
  });
}

document.addEventListener("tagSelected", (e) => {
  selectedItems.add(e.detail.name.trim());
  applyFilter();
});

document.addEventListener("tagDeSelected", (e) => {
  selectedItems.delete(e.detail.name.trim());
  applyFilter();
});
