const COLORS = [
  "#FC9362",
  "#FA6623",
  "#F5F1EC",
  "#05DE9A",
  "#279CD6",
  "#84CFF5",
  "#FF9869",
  "#E0D7C8",
];

const COLS = 3;
const ROWS = 8;
const SIZE = 16;

/** @type {NoiseGrid[]} */
const _instances = [];

/**
 * A single 48×128px noise grid rendered into a <canvas>.
 * Registers itself into a shared rAF loop so N grids still use 1 animation frame.
 *
 * Usage:
 *   <canvas data-noise-grid width="48" height="128"></canvas>
 *   <script> NoiseGrid.initAll() </script>
 */
class NoiseGrid {
  /** @param {HTMLCanvasElement} canvas */
  constructor(canvas) {
    this.canvas = canvas;
    this.ctx = canvas.getContext("2d");
    this.grid = [];
    this.lastToggle = 0;
    this.probs = [0.5, 0.2, 0.05];
    this.initGrid();
    _instances.push(this);
    if (_instances.length === 1) requestAnimationFrame(_mainLoop);
  }

  /**
   * Find all matching canvases in the DOM and create a NoiseGrid for each.
   * Safe to call multiple times — new canvases only create new instances.
   * @param {string} [selector='[data-noise-grid]']
   */
  static initAll(selector = "[data-noise-grid]") {
    document.querySelectorAll(selector).forEach((el) => {
      if (!el._noiseGrid) {
        el._noiseGrid = new NoiseGrid(el);
      }
    });
  }

  /** @returns {T} */
  static _rand(arr) {
    return arr[(Math.random() * arr.length) | 0];
  }

  initGrid() {
    for (let x = 0; x < COLS; x++) {
      this.grid[x] = [];
      for (let y = 0; y < ROWS; y++) {
        const active = Math.random() < this.probs[x];
        this.grid[x][y] = {
          active,
          color: active ? NoiseGrid._rand(COLORS) : null,
        };
      }
    }
  }

  draw() {
    const { ctx, canvas, grid } = this;
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    for (let x = 0; x < COLS; x++) {
      for (let y = 0; y < ROWS; y++) {
        const cell = grid[x][y];
        if (cell.active) {
          ctx.fillStyle = cell.color;
          ctx.fillRect(x * SIZE, y * SIZE, SIZE, SIZE);
        }
      }
    }
  }

  /**
   * @param {number} selectionProb
   * @param {number} offProb
   */
  toggle(selectionProb, offProb) {
    for (let x = 0; x < COLS; x++) {
      for (let y = 0; y < ROWS; y++) {
        if (Math.random() < selectionProb) {
          const cell = this.grid[x][y];
          if (cell.active && Math.random() < offProb) {
            cell.active = false;
            cell.color = null;
          } else if (!cell.active && Math.random() < this.probs[x]) {
            cell.active = true;
            cell.color = NoiseGrid._rand(COLORS);
          }
        }
      }
    }
  }
}

const SPEED_MS = 350;

/**
 * Shared animation loop — drives every registered NoiseGrid.
 * @param {DOMHighResTimeStamp} now
 */
function _mainLoop(now) {
  for (let i = 0; i < _instances.length; i++) {
    const g = _instances[i];
    if (now - g.lastToggle > SPEED_MS) {
      g.lastToggle = now;
      g.toggle(0.08, 0.6);
    }
    g.draw();
  }
  requestAnimationFrame(_mainLoop);
}

NoiseGrid.initAll();
