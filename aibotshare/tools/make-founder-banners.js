// Builds the preview HTML for the FOUNDER50 and FOUNDER40 banner sets from
// Docos/banner-copy-founders-v1.md (the single source of copy).
// Run: node tools/make-founder-banners.js
// Output: Designs-WP/Banners/Founder50/founder50-banners.html and Founder40/founder40-banners.html
const fs = require('fs');
const path = require('path');

const root = path.resolve(__dirname, '..');
const md = fs.readFileSync(path.join(root, 'Docos', 'banner-copy-founders-v1.md'), 'utf8');

function parse(prefix) {
  const rows = [];
  for (const line of md.split('\n')) {
    const m = line.match(new RegExp('^\\|\\s*(' + prefix + '-[MFL]\\d)\\s*\\|(.*)\\|\\s*$'));
    if (!m) continue;
    const c = m[2].split('|').map(s => s.trim());
    if (c.length < 4) continue;
    rows.push({ id: m[1], headline: c[0], short: c[1], sub: c[2], button: c[3] });
  }
  return rows;
}

const esc = s => s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
const hl = s => esc(s).replace(/(\d+%|Half price)/g, '<em>$1</em>');
const SIGN = 'Bring your bot to the Botterverse.';

const THEMES = {
  light: { bg: '#fff', ink: '#282637', sub: '#4f4d5f', em: '#984f92', btnbg: '#984f92', btnink: '#fff', ring: 'rgba(220,143,213,.5)', edge: 'rgba(152,79,146,.4)', logo: 'btv-logo-transparent.svg', sign: '#7a7890', pageBg: '#e9e7f4' },
  dark: { bg: '#282637', ink: '#fff', sub: '#d6d4e6', em: '#dc8fd5', btnbg: '#dc8fd5', btnink: '#282637', ring: 'rgba(220,143,213,.35)', edge: 'rgba(220,143,213,.5)', logo: 'btv-logo-transparent-light.svg', sign: '#b4b1cc', pageBg: '#e9e7f4' }
};

THEMES.festive = Object.assign({}, THEMES.light, { festive: true });

const { garlandSvg, SPARK_SVG, botImg } = require('./festive-decor.js');
const dataUri = svg => 'url("data:image/svg+xml,' + encodeURIComponent(svg) + '")';

const SIZES = [
  { w: 728, h: 90, s: 1, ls: 0.6, key: '728x90' },
  { w: 320, h: 50, s: 1, ls: 0.45, key: '320x50' },
  { w: 300, h: 250, s: 1, ls: 0.75, key: '300x250' },
  { w: 160, h: 600, s: 1, ls: 0.75, key: '160x600' },
  { w: 970, h: 250, s: 1, ls: 1, key: '970x250' },
  { w: 1200, h: 628, s: 0.8, ls: 1.4, key: '1200x628' },
  { w: 1080, h: 1080, s: 0.48, ls: 1.9, key: '1080x1080' },
  { w: 1080, h: 1920, s: 0.32, ls: 2.1, key: '1080x1920' }
];

const ICON = '../../../Icons/btv-bot-icon.svg';
const LOGO = '../../Logos/final/';

const GPT = '../../Icons/btv-gpt-bot-sad.svg';
const BTN_TAKE = 'Take Me To The Botterverse';
function flow(t, dir, w, labFs, gap) {
  const arrow = dir === 'row'
    ? '<svg viewBox="0 0 40 24" style="width:' + Math.round(w * 0.42) + 'px;height:' + Math.round(w * 0.25) + 'px;flex:none" fill="none" stroke="' + t.em + '" stroke-width="5.4" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12h32M26 4l9 8-9 8"/></svg>'
    : '<svg viewBox="0 0 24 40" style="width:' + Math.round(w * 0.27) + 'px;height:' + Math.round(w * 0.45) + 'px;flex:none" fill="none" stroke="' + t.em + '" stroke-width="5.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v32M4 26l8 9 8-9"/></svg>';
  const lab = (txt, col) => labFs ? '<span style="font-weight:800;font-size:' + labFs + 'px;line-height:1;font-family:&quot;M PLUS Rounded 1c&quot;,sans-serif;color:' + col + ';white-space:nowrap">' + txt + '</span>' : '';
  const one = (src, txt, col) => '<span style="display:flex;flex-direction:column;align-items:center;gap:' + Math.max(3, Math.round(w * 0.06)) + 'px">' + (src === ICON ? botImg(t, w, ICON) : '<img src="' + src + '" style="width:' + w + 'px;height:auto" alt="">') + lab(txt, col) + '</span>';
  return '<div style="display:flex;flex-direction:' + (dir === 'row' ? 'row' : 'column') + ';align-items:center;justify-content:center;gap:' + gap + 'px;flex:none">' + one(GPT, 'GPT bot', t.sign) + arrow + one(ICON, 'Botterverse bot', t.em) + '</div>';
}

function inner(size, c, t, group, variant) {
  if (variant === 'bots') c = Object.assign({}, c, { button: BTN_TAKE });
  const showSign = group === 'M' ? ['300x250', '160x600', '970x250', '1200x628', '1080x1080', '1080x1920'].includes(size.key)
    : ['970x250', '1200x628', '1080x1080', '1080x1920'].includes(size.key);
  const V = variant === 'bots';
  const sign = n => showSign ? `<div class="sign" style="--fs:${n}">${SIGN}</div>` : '';
  const H = (n, txt) => `<div class="hl" style="--fs:${n}">${hl(txt)}</div>`;
  const S = n => `<div class="sub" style="--fs:${n}">${esc(c.sub)}</div>`;
  const B = (n, pad, extra) => `<div class="btn" style="--fs:${n};padding:${pad};${extra || ''}">${esc(c.button)}</div>`;
  const icon = w => botImg(t, w, ICON);
  const logo = w => `<img src="${LOGO}${t.logo}" style="width:${w}px;height:auto;flex:none" alt="Botterverse">`;
  switch (size.key) {
    case '728x90':
      return `<div class="in row" style="padding:0 14px;gap:14px">${V ? flow(t, 'row', 34, 0, 5) : icon(62)}<div class="col" style="flex:1 1 auto;gap:5px">${H(24, c.short)}<div class="sub nw" style="--fs:13">${esc(c.sub)}</div></div>${B(14, '12px 16px', 'flex:none')}</div>`;
    case '320x50':
      return `<div class="in row" style="padding:0 6px;gap:7px">${V ? flow(t, 'row', 22, 0, 3) : icon(38)}<div class="col" style="flex:1 1 auto"><div class="hl" style="--fs:13;line-height:1.08">${hl(c.short)}</div></div><div class="btn" style="--fs:10.5;padding:4px 8px;height:36px;max-width:96px;white-space:normal;flex:none;line-height:1.1">${esc(c.button)}</div></div>`;
    case '300x250':
      return `<div class="in colc" style="padding:16px 18px 14px;gap:8px">${H(27, c.headline)}${S(13.5)}<div style="flex:1"></div>${V ? flow(t, 'row', 34, 0, 8) : ''}${sign(11)}${B(14, '11px 10px', 'width:100%')}</div>`;
    case '160x600':
      return `<div class="in colc" style="padding:14px 12px 14px;gap:16px"><div style="flex:1"></div>${V ? flow(t, 'col', 70, 10, 6) : '<div class="art" style="margin-bottom:10px">' + icon(84) + '</div>'}${H(22, c.headline)}${S(14)}<div style="flex:1"></div>${sign(12)}${B(14, '12px 8px', 'width:100%;white-space:normal')}</div>`;
    case '970x250':
      return `<div class="in row" style="padding:0 34px;gap:30px"><div class="col" style="flex:1 1 auto;gap:10px">${H(54, c.headline)}${S(19)}${sign(15)}</div><div class="col" style="flex:none;width:300px;align-items:center;gap:16px">${V ? flow(t, 'row', 84, 13, 16) : '<div class="art">' + icon(104) + '</div>'}${B(17, '13px 10px', 'width:100%')}</div></div>`;
    case '1200x628':
      return `<div class="in row" style="padding:52px 64px;gap:40px"><div class="col" style="flex:1 1 auto;gap:22px;justify-content:space-between;align-items:flex-start">${logo(310)}<div class="col" style="gap:20px">${H(80, c.headline)}${S(30)}</div><div class="col" style="gap:18px;align-items:flex-start">${sign(24)}${B(24, '19px 34px')}</div></div><div class="col" style="flex:none;width:300px;align-items:center;justify-content:center">${V ? flow(t, 'col', 140, 20, 10) : '<div class="art">' + icon(250) + '</div>'}</div></div>`;
    case '1080x1080':
      return `<div class="in colc" style="padding:60px 64px 58px;gap:28px">${logo(430)}${H(104, c.headline)}${S(40)}${V ? flow(t, 'row', 170, 26, 30) : '<div class="art" style="margin:6px 0">' + icon(200) + '</div>'}<div style="flex:1"></div>${sign(36)}${B(30, '24px 44px')}</div>`;
    case '1080x1920':
      return `<div class="in colc" style="padding:100px 64px 110px;gap:44px">${logo(540)}${H(132, c.headline)}${S(50)}${V ? flow(t, 'row', 260, 34, 40) : '<div class="art" style="margin:20px 0">' + icon(400) + '</div>'}<div style="flex:1"></div>${sign(44)}${B(40, '34px 20px', 'width:100%')}</div>`;
  }
}

function build(offer, themeKey, outDir, fileName, variant) {
  const t = THEMES[themeKey];
  const rows = parse(offer);
  const groups = { M: 'Main banners (from launch)', F: 'Final days', L: 'Last day' };
  const dateNote = offer === '50'
    ? 'Closes at the close of 11th December 2026 EST. Final days run 8th to 10th December. The last day is 11th December.'
    : 'Closes at the close of 1st January 2027 EST. Final days run 28th to 31st December. The last day is 1st January.';
  let nav = '', body = '';
  for (const g of ['M', 'F', 'L']) {
    const items = rows.filter(r => r.id.startsWith(offer + '-' + g));
    if (!items.length) continue;
    nav += `<a href="#g-${g}">${groups[g]}</a>`;
    body += `<h2 class="grp" id="g-${g}">${groups[g]}</h2>`;
    for (const c of items) {
      body += `<section class="opt" id="${c.id}"><h3>${c.id}</h3><p class="copy"><b>${esc(c.headline)}</b> ${esc(c.sub)} <span class="btnlab">${esc(c.button)}</span> <span class="shortlab">Short: ${esc(c.short)}</span></p><div class="grid">`;
      for (const size of SIZES) {
        const fw = Math.round(size.w * size.s), fh = Math.round(size.h * size.s);
        const scaleNote = size.s === 1 ? '(actual size)' : `(shown at ${Math.round(size.s * 100)}%)`;
        body += `<div class="cell"><p class="cap">${size.key} <small>${scaleNote}</small></p><div class="frame" style="width:${fw}px;height:${fh}px"><div class="b${t.festive ? ' fest' : ''}" style="width:${size.w}px;height:${size.h}px;--ls:${size.ls};transform:scale(${size.s})">${t.festive ? '<div class="lights"></div>' : ''}${inner(size, c, t, g, variant)}</div></div><p class="note"></p></div>`;
      }
      body += `</div></section>`;
    }
  }

  const css = `
*{box-sizing:border-box}html,body{margin:0;padding:0}
body{font-family:"Nunito Sans",system-ui,sans-serif;background:${t.pageBg};color:#282637;-webkit-font-smoothing:antialiased}
.wrap{width:min(1180px,calc(100% - 40px));margin:0 auto;padding:34px 0 70px}
h1{font:900 34px/1.1 "Nunito",sans-serif;margin:0 0 6px}
.lead{margin:0 0 14px;max-width:70ch;color:#4f4d5f}
.navbar{display:flex;gap:10px;margin:0 0 26px;position:sticky;top:0;background:${t.pageBg};padding:8px 0;z-index:9}
.navbar a{font:800 13px "Nunito Sans";color:#984f92;text-decoration:none;border:1.5px solid #984f92;border-radius:999px;padding:6px 14px;background:#fff}
h2.grp{font:900 26px/1.1 "Nunito",sans-serif;margin:44px 0 10px;border-top:3px solid #984f92;padding-top:16px}
.opt{margin:0 0 40px}.opt h3{font:900 20px "Nunito",sans-serif;margin:0 0 4px;color:#984f92}
.copy{margin:0 0 14px;max-width:90ch;color:#282637;line-height:1.4}.btnlab{background:#984f92;color:#fff;border-radius:999px;padding:2px 10px;font-weight:800;font-size:13px}.shortlab{color:#7a7890;font-size:13px}
.grid{display:flex;flex-wrap:wrap;gap:26px 30px;align-items:flex-start}
.cell .cap{font:800 13px/1.3 "Nunito Sans",sans-serif;margin:0 0 6px;color:#4f4d5f}.cell .cap small{font-weight:700;color:#7a7890}
.cell .note{margin:6px 0 0;font:700 12px/1.35 "Nunito Sans",sans-serif;color:#b3261e;max-width:420px}.cell .note:empty{display:none}
.frame{position:relative;box-shadow:0 8px 24px rgba(40,38,55,.18);background:#fff}
.frame>.b{position:absolute;left:0;top:0;transform-origin:0 0}
.b{--k:1;position:relative;overflow:hidden;background:${t.bg};color:${t.ink};font-family:"Nunito Sans",sans-serif}
.b::after{content:"";position:absolute;inset:0;border:2px solid ${t.edge};pointer-events:none}
.b *{box-sizing:border-box}
.in{position:absolute;inset:0;display:flex;overflow:hidden}
.in.row{flex-direction:row;align-items:center}
.in.colc{flex-direction:column;align-items:center;text-align:center}
.col{display:flex;flex-direction:column;min-width:0}
.hl{font-family:"M PLUS Rounded 1c","Nunito",sans-serif;font-weight:800;letter-spacing:-.015em;line-height:1.06;color:${t.ink};font-size:calc(var(--fs)*var(--k)*1px)}
.hl em{font-style:normal;color:${t.em}}
.sub{font-weight:700;line-height:1.28;color:${t.sub};font-size:calc(var(--fs)*var(--k)*1px)}
.sub.nw{white-space:nowrap}
.sign{font-weight:800;color:${t.sign};font-size:calc(var(--fs)*1px);letter-spacing:.01em}
.btn{display:inline-flex;align-items:center;justify-content:center;text-align:center;background:${t.btnbg};color:${t.btnink};font-family:"Nunito Sans",sans-serif;font-weight:800;border-radius:999px;white-space:nowrap;line-height:1.1;font-size:calc(var(--fs)*1px)}
.art{position:relative;display:flex;align-items:center;justify-content:center}
${t.festive ? `.b.fest::before{content:"";position:absolute;inset:0;background-image:${dataUri(SPARK_SVG)};background-size:calc(360px*var(--ls)) calc(360px*var(--ls));opacity:.5;z-index:0}
.lights{position:absolute;left:0;right:0;top:0;height:calc(40px*var(--ls));background-image:${dataUri(garlandSvg())};background-size:calc(160px*var(--ls)) calc(40px*var(--ls));background-repeat:repeat-x;z-index:1}
.b.fest .in{z-index:2;top:calc(30px*var(--ls))}
` : ''}
.art::before{content:"";position:absolute;inset:-14%;border:3px dashed ${t.ring};border-radius:50%}
`;

  const script = `
document.fonts.ready.then(function(){document.querySelectorAll('.b').forEach(function(b){
var i=b.querySelector('.in'),k=1;
function over(){return i.scrollHeight>i.clientHeight+1||i.scrollWidth>i.clientWidth+1||Array.prototype.some.call(i.querySelectorAll('.nw'),function(e){return e.scrollWidth>e.clientWidth+1;});}
while(k>0.5&&over()){k-=0.04;b.style.setProperty('--k',k.toFixed(2));}
var note=b.closest('.cell').querySelector('.note');
if(over()){note.textContent='Does not fit even at '+Math.round(k*100)+'%. Needs shorter copy.';}
else if(k<0.99){note.style.color='#6b6980';note.textContent='Text scaled to '+Math.round(k*100)+'% to fit.';}
});});`;

  const html = `<!doctype html><html lang="en-GB"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>FOUNDER${offer} banners${variant === 'bots' ? ' with the two bots' : ''}</title><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=M+PLUS+Rounded+1c:wght@800&family=Nunito:wght@900&family=Nunito+Sans:wght@700;800&display=swap"><style>${css}</style></head><body><div class="wrap"><h1>FOUNDER${offer} banners (${themeKey === 'festive' ? 'festive light' : themeKey} layout${variant === 'bots' ? ', with the two bots' : ''})</h1><p class="lead">${dateNote} All eight sizes for every copy option in <code>Docos/banner-copy-founders-v1.md</code>. Banners never mention the next offer. Built by <code>tools/make-founder-banners.js</code>.</p><div class="navbar">${nav}</div>${body}</div><script>${script}</script></body></html>`;
  const outPath = path.join(root, 'Designs-WP', 'Banners', outDir, fileName);
  fs.mkdirSync(path.dirname(outPath), { recursive: true });
  fs.writeFileSync(outPath, html);
  console.log(outPath, rows.length + ' options');
}

build('50', 'light', 'Founder50', 'founder50-banners.html');
build('40', 'festive', 'Founder40', 'founder40-banners.html');
build('50', 'light', 'Founder50', 'founder50-banners-bots.html', 'bots');
build('40', 'festive', 'Founder40', 'founder40-banners-bots.html', 'bots');
