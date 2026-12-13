// Festive decoration v2 for the FOUNDER40 banners.
// A pine garland along the top edge (leaves and berries and two hanging baubles),
// a few gold sparkles and a Santa hat on the Botterverse bot.
// Colours: pine green and berry red and gold beside the brand purple.
const PINE = '#1f7a5a', PINE2 = '#2f9e73', RED = '#d9334f', GOLD = '#f2b84b';

function garlandSvg() {
  const leaves = [];
  const segs = [[0, 6, 40, 26, 80, 6], [80, 6, 120, 26, 160, 6]];
  for (const [x0, y0, cx, cy, x1, y1] of segs) {
    for (let i = 0; i <= 12; i++) {
      const u = i / 12, a = 1 - u;
      const x = a * a * x0 + 2 * a * u * cx + u * u * x1;
      const y = a * a * y0 + 2 * a * u * cy + u * u * y1;
      const dx = 2 * a * (cx - x0) + 2 * u * (x1 - cx);
      const dy = 2 * a * (cy - y0) + 2 * u * (y1 - cy);
      const ang = Math.atan2(dy, dx) * 180 / Math.PI;
      for (const [off, col] of [[42, i % 2 ? PINE : PINE2], [-42, i % 2 ? PINE2 : PINE]]) {
        leaves.push(`<ellipse cx="${x.toFixed(1)}" cy="${y.toFixed(1)}" rx="6.5" ry="2.4" fill="${col}" transform="rotate(${(ang + off).toFixed(0)} ${x.toFixed(1)} ${y.toFixed(1)})"/>`);
      }
    }
  }
  const berries = [[28, 13], [34, 15.5], [53, 12.5], [108, 13], [114, 15.5], [133, 12.5]]
    .map(p => `<circle cx="${p[0]}" cy="${p[1]}" r="2.6" fill="${RED}"/>`).join('');
  const bauble = (x, col) =>
    `<line x1="${x}" y1="16" x2="${x}" y2="25" stroke="#8a879e" stroke-width="0.9"/>` +
    `<rect x="${x - 2}" y="24" width="4" height="3" rx="1" fill="${GOLD}"/>` +
    `<circle cx="${x}" cy="31" r="5.2" fill="${col}"/>` +
    `<circle cx="${x - 1.6}" cy="29.4" r="1.3" fill="#fff" opacity="0.7"/>`;
  return `<svg xmlns="http://www.w3.org/2000/svg" width="160" height="40">` +
    `<path d="M0 6Q40 26 80 6Q120 26 160 6" fill="none" stroke="${PINE}" stroke-width="2.4"/>` +
    leaves.join('') + berries + bauble(40, RED) + bauble(120, GOLD) + `</svg>`;
}

const SPARK_SVG = `<svg xmlns="http://www.w3.org/2000/svg" width="360" height="360"><g fill="${GOLD}" opacity="0.85">` +
  [[60, 90, 9], [250, 50, 7], [310, 200, 9], [120, 260, 7], [200, 150, 5], [20, 330, 6]]
    .map(s => `<path transform="translate(${s[0]} ${s[1]}) scale(${s[2] / 10})" d="M0-10C1.5-3 3-1.5 10 0C3 1.5 1.5 3 0 10C-1.5 3-3 1.5-10 0C-3-1.5-1.5-3 0-10Z"/>`).join('') +
  `</g></svg>`;

// The hat is drawn in the bot icon's own coordinate space (viewBox 31.5 10.5 290 290):
// the head spans x 56 to 234 and its top edge is at y 69.
const TRIM = '#f4f1fa', TRIM_EDGE = '#cbbfe0';
const HAT = `<g transform="translate(-9 9) rotate(-6 145 76)">` +
  `<path d="M76 72Q76 26 132 16Q184 8 216 38L224 72Z" fill="${RED}"/>` +
  `<path d="M96 46Q122 30 160 28" fill="none" stroke="#fff" stroke-opacity="0.28" stroke-width="5" stroke-linecap="round"/>` +
  `<circle cx="222" cy="40" r="14" fill="${TRIM}" stroke="${TRIM_EDGE}" stroke-width="2.2"/>` +
  `<rect x="62" y="62" width="166" height="28" rx="14" fill="${TRIM}" stroke="${TRIM_EDGE}" stroke-width="2.2"/></g>`;

function botImg(t, w, iconPath) {
  if (!t.festive) return `<img src="${iconPath}" style="width:${w}px;height:auto;flex:none" alt="">`;
  return `<span style="position:relative;display:inline-block;flex:none;width:${w}px;height:${w}px">` +
    `<img src="${iconPath}" style="width:100%;height:100%;display:block" alt="">` +
    `<svg viewBox="0 0 290 290" style="position:absolute;left:0;top:0;width:100%;height:100%;overflow:visible">${HAT}</svg></span>`;
}

module.exports = { garlandSvg, SPARK_SVG, botImg };
