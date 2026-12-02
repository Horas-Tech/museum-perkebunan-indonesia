import fs from 'node:fs';
import path from 'node:path';
import { spawn, spawnSync } from 'node:child_process';
import { chromium, firefox, webkit } from 'playwright';
import pixelmatch from 'pixelmatch';
import { PNG } from 'pngjs';

const ROOT = path.resolve(import.meta.dirname, '..', '..');
const VISUAL_DIR = path.join(ROOT, 'tests', 'visual');
const BASELINE_DIR = path.join(VISUAL_DIR, 'baseline');
const CURRENT_DIR = path.join(VISUAL_DIR, 'current');
const DIFF_DIR = path.join(VISUAL_DIR, 'diffs');
const DB_PATH = path.join(ROOT, 'database', 'visual_testing.sqlite');
const PORT = 8011;
const BASE_URL = `http://127.0.0.1:${PORT}`;

const ALL_WIDTHS = [375, 576, 767, 768, 991, 992, 1199, 1200, 1280, 1440, 1920];
const STYLE_WIDTHS = new Set([375, 768, 1280]);

const COMPUTED_PROPS = [
  'display', 'position', 'width', 'height',
  'marginTop', 'marginRight', 'marginBottom', 'marginLeft',
  'paddingTop', 'paddingRight', 'paddingBottom', 'paddingLeft',
  'borderTopWidth', 'borderTopStyle', 'borderTopColor',
  'borderRightWidth', 'borderRightStyle', 'borderRightColor',
  'borderBottomWidth', 'borderBottomStyle', 'borderBottomColor',
  'borderLeftWidth', 'borderLeftStyle', 'borderLeftColor',
  'borderTopLeftRadius', 'borderTopRightRadius', 'borderBottomRightRadius', 'borderBottomLeftRadius',
  'color', 'backgroundColor', 'backgroundImage',
  'fontFamily', 'fontSize', 'fontWeight', 'lineHeight', 'letterSpacing', 'textAlign', 'textTransform',
  'gap', 'rowGap', 'columnGap',
  'flexDirection', 'flexWrap', 'justifyContent', 'alignItems',
  'gridTemplateColumns', 'gridTemplateRows',
  'boxShadow', 'opacity', 'transform', 'zIndex',
  'overflowX', 'overflowY', 'objectFit', 'objectPosition', 'aspectRatio',
  'cursor', 'transition',
];

const PAGES = [
  // Admin pages first so TrackVisitor & view_count increments on public pages never drift admin metrics
  { id: 'admin-login', url: '/admin/login', auth: false, group: 'admin-login' },
  { id: 'admin-dashboard', url: '/admin', auth: true, group: 'admin' },
  { id: 'admin-collections', url: '/admin/koleksi', auth: true, group: 'admin' },
  { id: 'admin-collections-create', url: '/admin/koleksi/create', auth: true, group: 'admin' },
  { id: 'admin-collections-edit', url: '/admin/koleksi/1/edit', auth: true, group: 'admin' },
  { id: 'admin-news', url: '/admin/berita', auth: true, group: 'admin' },
  { id: 'admin-news-create', url: '/admin/berita/create', auth: true, group: 'admin' },
  { id: 'admin-news-edit', url: '/admin/berita/1/edit', auth: true, group: 'admin' },
  { id: 'admin-activities', url: '/admin/kegiatan', auth: true, group: 'admin' },
  { id: 'admin-activities-create', url: '/admin/kegiatan/create', auth: true, group: 'admin' },
  { id: 'admin-activities-edit', url: '/admin/kegiatan/1/edit', auth: true, group: 'admin' },
  { id: 'admin-profile', url: '/admin/profil', auth: true, group: 'admin' },
  { id: 'admin-carousels', url: '/admin/carousel', auth: true, group: 'admin' },
  { id: 'admin-accounts', url: '/admin/akun', auth: true, group: 'admin' },
  { id: 'admin-accounts-create', url: '/admin/akun/create', auth: true, group: 'admin' },
  { id: 'admin-accounts-edit', url: '/admin/akun/1/edit', auth: true, group: 'admin' },
  { id: 'admin-audit', url: '/admin/histori', auth: true, group: 'admin' },

  // Public pages
  { id: 'public-home', url: '/', auth: false, group: 'public' },
  { id: 'public-collections', url: '/koleksi', auth: false, group: 'public' },
  { id: 'public-collection-detail', url: '/koleksi/1', auth: false, group: 'public' },
  { id: 'public-activities', url: '/kegiatan', auth: false, group: 'public' },
  { id: 'public-news', url: '/berita', auth: false, group: 'public' },
  { id: 'public-news-detail', url: '/berita/sejarah-panjang-perkebunan-kelapa-sawit-di-indonesia', auth: false, group: 'public' },
  { id: 'public-profile', url: '/profil', auth: false, group: 'public' },

  // Error pages
  { id: 'error-403', url: '/__visual_error/403', auth: false, group: 'error' },
  { id: 'error-404', url: '/__visual_error/404', auth: false, group: 'error' },
  { id: 'error-419', url: '/__visual_error/419', auth: false, group: 'error' },
  { id: 'error-500', url: '/__visual_error/500', auth: false, group: 'error' },
  { id: 'error-502', url: '/__visual_error/502', auth: false, group: 'error' },
  { id: 'error-503', url: '/__visual_error/503', auth: false, group: 'error' },
];

const INTERACTIVE_STATES = [
  // Admin interactive states FIRST (before public pages mutate visitors count)
  {
    id: 'state-admin-login-error',
    pageId: 'admin-login',
    url: '/admin/login',
    width: 1280,
    auth: false,
    act: async (page) => {
      await page.fill('input[name="username"]', 'admin');
      await page.fill('input[name="password"]', 'salah123');
      await Promise.all([
        page.waitForNavigation({ waitUntil: 'networkidle' }),
        page.click('button[type="submit"]'),
      ]);
    },
  },
  {
    id: 'state-admin-sidebar-collapsed',
    pageId: 'admin-dashboard',
    url: '/admin',
    width: 1280,
    auth: true,
    act: async (page) => {
      await page.locator('#sidebar-toggle-btn').click();
      await page.mouse.move(0, 0);
      await page.evaluate(() => document.activeElement?.blur());
      await page.waitForTimeout(350);
    },
  },
  {
    id: 'state-admin-sidebar-mobile-open',
    pageId: 'admin-dashboard',
    url: '/admin',
    width: 768,
    auth: true,
    act: async (page) => {
      await page.locator('#hamburger-btn').click();
      await page.mouse.move(0, 0);
      await page.waitForTimeout(350);
    },
  },
  {
    id: 'state-admin-collections-empty',
    pageId: 'admin-collections',
    url: '/admin/koleksi?search=tidak-ada-xyz',
    width: 1280,
    auth: true,
  },
  {
    id: 'state-admin-collections-validation',
    pageId: 'admin-collections-create',
    url: '/admin/koleksi/create',
    width: 1280,
    auth: true,
    act: async (page) => {
      await Promise.all([
        page.waitForNavigation({ waitUntil: 'networkidle' }),
        page.evaluate(() => {
          const form = document.getElementById('collectionForm');
          form.noValidate = true;
          form.submit();
        }),
      ]);
    },
  },
  {
    id: 'state-admin-profile-vision',
    pageId: 'admin-profile',
    url: '/admin/profil',
    width: 1280,
    auth: true,
    act: async (page) => {
      await page.locator('.tab-button[data-tab="vision"]').click();
      await page.waitForTimeout(150);
    },
  },
  {
    id: 'state-admin-profile-structure',
    pageId: 'admin-profile',
    url: '/admin/profil',
    width: 1280,
    auth: true,
    act: async (page) => {
      await page.locator('.tab-button[data-tab="structure"]').click();
      await page.waitForTimeout(150);
    },
  },
  {
    id: 'state-admin-profile-location',
    pageId: 'admin-profile',
    url: '/admin/profil',
    width: 1280,
    auth: true,
    act: async (page) => {
      await page.locator('.tab-button[data-tab="location"]').click();
      await page.waitForTimeout(150);
    },
  },
  {
    id: 'state-admin-profile-achievement',
    pageId: 'admin-profile',
    url: '/admin/profil',
    width: 1280,
    auth: true,
    act: async (page) => {
      await page.locator('.tab-button[data-tab="achievement"]').click();
      await page.waitForTimeout(150);
    },
  },
  {
    id: 'state-admin-profile-partner',
    pageId: 'admin-profile',
    url: '/admin/profil',
    width: 1280,
    auth: true,
    act: async (page) => {
      await page.locator('.tab-button[data-tab="partner"]').click();
      await page.waitForTimeout(150);
    },
  },
  {
    id: 'state-admin-carousel-delete-modal',
    pageId: 'admin-carousels',
    url: '/admin/carousel',
    width: 1280,
    auth: true,
    act: async (page) => {
      await page.locator('.slot-btn-delete').first().click();
      await page.waitForTimeout(150);
    },
  },

  // Public interactive states
  {
    id: 'state-home-hover-card',
    pageId: 'public-home',
    url: '/',
    width: 1280,
    auth: false,
    act: async (page) => {
      await page.locator('.visit-card').first().hover();
      await page.waitForTimeout(350);
    },
  },
  {
    id: 'state-home-focus-tab',
    pageId: 'public-home',
    url: '/',
    width: 1280,
    auth: false,
    act: async (page) => {
      await page.keyboard.press('Tab');
      await page.keyboard.press('Tab');
      await page.keyboard.press('Tab');
      await page.waitForTimeout(100);
    },
  },
  {
    id: 'state-home-mobile-nav-open',
    pageId: 'public-home',
    url: '/',
    width: 375,
    auth: false,
    act: async (page) => {
      await page.locator('#mobileMenuBtn').click();
      await page.waitForTimeout(300);
    },
  },
  {
    id: 'state-home-carousel-slide2',
    pageId: 'public-home',
    url: '/',
    width: 1280,
    auth: false,
    act: async (page) => {
      const dot = page.locator('[data-banner-dot="1"]');
      if (await dot.count()) {
        await dot.click();
        await page.waitForTimeout(500);
      }
    },
  },
  {
    id: 'state-collections-empty',
    pageId: 'public-collections',
    url: '/koleksi?search=tidak-ada-xyz',
    width: 1280,
    auth: false,
  },
  {
    id: 'state-collections-page2',
    pageId: 'public-collections',
    url: '/koleksi?page=2',
    width: 1280,
    auth: false,
  },
  {
    id: 'state-collection-detail-modal',
    pageId: 'public-collection-detail',
    url: '/koleksi/1',
    width: 1280,
    auth: false,
    act: async (page) => {
      await page.locator('.zoom-button').click();
      await page.waitForTimeout(200);
    },
  },
  {
    id: 'state-activities-tab-special',
    pageId: 'public-activities',
    url: '/kegiatan?type=special',
    width: 1280,
    auth: false,
  },
  {
    id: 'state-activities-empty',
    pageId: 'public-activities',
    url: '/kegiatan?search=tidak-ada-xyz',
    width: 1280,
    auth: false,
  },
  {
    id: 'state-activities-modal',
    pageId: 'public-activities',
    url: '/kegiatan',
    width: 1280,
    auth: false,
    act: async (page) => {
      await page.locator('.activity-detail-btn').first().click();
      await page.waitForTimeout(200);
    },
  },
  {
    id: 'state-news-empty',
    pageId: 'public-news',
    url: '/berita?search=tidak-ada-xyz',
    width: 1280,
    auth: false,
  },
  {
    id: 'state-news-detail-lightbox',
    pageId: 'public-news-detail',
    url: '/berita/sejarah-panjang-perkebunan-kelapa-sawit-di-indonesia',
    width: 1280,
    auth: false,
    act: async (page) => {
      await page.locator('.gallery-item img').first().click();
      await page.waitForTimeout(200);
    },
  },
  {
    id: 'state-profile-lokasi-tab2',
    pageId: 'public-profile',
    url: '/profil',
    width: 1280,
    auth: false,
    act: async (page) => {
      const btn = page.locator('.lokasi-tabs .tab-btn').nth(1);
      if (await btn.count()) {
        await btn.click();
        await page.waitForTimeout(300);
      }
    },
  },
];

function parseArgs(argv) {
  const args = {
    mode: 'compare',
    pages: null,
    widths: null,
    browsers: ['chromium'],
    skipStates: false,
    onlyStates: false,
    skipStyles: false,
  };
  for (const raw of argv.slice(2)) {
    if (raw.startsWith('--mode=')) args.mode = raw.slice(7);
    else if (raw.startsWith('--pages=')) args.pages = raw.slice(8).split(',').filter(Boolean);
    else if (raw.startsWith('--widths=')) args.widths = raw.slice(9).split(',').map(Number).filter(Boolean);
    else if (raw.startsWith('--browsers=')) args.browsers = raw.slice(11).split(',').filter(Boolean);
    else if (raw === '--skip-states') args.skipStates = true;
    else if (raw === '--only-states') args.onlyStates = true;
    else if (raw === '--skip-styles') args.skipStyles = true;
  }
  return args;
}

function resolvePhpBinary() {
  const herdPhp = path.join(process.env.USERPROFILE || '', '.config', 'herd', 'bin', 'php85', 'php.exe');
  if (fs.existsSync(herdPhp)) return herdPhp;
  return 'php';
}

function setupDatabase(phpBin) {
  const res = spawnSync(phpBin, [path.join(VISUAL_DIR, 'setup-db.php')], {
    cwd: ROOT,
    stdio: 'pipe',
    encoding: 'utf8',
  });
  if (res.status !== 0) {
    throw new Error(`setup-db.php failed:\n${res.stdout}\n${res.stderr}`);
  }
}

async function startServer(phpBin) {
  const env = {
    ...process.env,
    APP_ENV: 'testing',
    APP_DEBUG: 'false',
    APP_URL: BASE_URL,
    DB_CONNECTION: 'sqlite',
    DB_DATABASE: DB_PATH,
    CACHE_STORE: 'array',
    SESSION_DRIVER: 'file',
    ADMIN_DEFAULT_USERNAME: 'admin',
    ADMIN_DEFAULT_PASSWORD: 'changeme123',
  };
  const proc = spawn(phpBin, ['-S', `127.0.0.1:${PORT}`, '-t', path.join(ROOT, 'public'), path.join(VISUAL_DIR, 'server-router.php')], {
    cwd: ROOT,
    env,
    stdio: 'ignore',
  });

  const deadline = Date.now() + 15000;
  while (Date.now() < deadline) {
    try {
      const r = await fetch(`${BASE_URL}/admin/login`);
      if (r.ok) return proc;
    } catch (_) {
      // retry
    }
    await new Promise((r) => setTimeout(r, 200));
  }
  proc.kill();
  throw new Error('PHP test server did not start in time.');
}

const MAPS_STUB_HTML = `<!DOCTYPE html><html><body style="margin:0;width:100%;height:100vh;display:flex;align-items:center;justify-content:center;background:#e5e3df;color:#4b5563;font-family:sans-serif;font-size:13px;">Google Maps Embed (Visual Test Stub)</body></html>`;
const UNSPLASH_STUB_SVG = `<svg xmlns="http://www.w3.org/2000/svg" width="200" height="200" viewBox="0 0 200 200"><rect width="200" height="200" fill="#E8F5E9"/><circle cx="100" cy="82" r="32" fill="#2E7D32"/><rect x="44" y="130" width="112" height="22" rx="11" fill="#C8893B"/></svg>`;

async function configureContext(context) {
  await context.addInitScript(() => {
    // Freeze setInterval so banner/hero autoplay never advances mid-screenshot
    window.setInterval = () => 0;
    // Disable Chart.js animation when loaded on dashboard
    Object.defineProperty(window, '__visualDisableChartAnim', { value: true });
    // Fix Date only? No, keep clock aligned with PHP Carbon::today()
  });

  await context.route('https://www.google.com/maps/embed**', (route) =>
    route.fulfill({ status: 200, contentType: 'text/html; charset=utf-8', body: MAPS_STUB_HTML })
  );
  await context.route('https://maps.google.com/maps/embed**', (route) =>
    route.fulfill({ status: 200, contentType: 'text/html; charset=utf-8', body: MAPS_STUB_HTML })
  );
  await context.route('https://images.unsplash.com/**', (route) =>
    route.fulfill({ status: 200, contentType: 'image/svg+xml', body: UNSPLASH_STUB_SVG })
  );
}

async function createAuthStorage(browser) {
  const ctx = await browser.newContext({ viewport: { width: 1280, height: 900 } });
  await configureContext(ctx);
  const page = await ctx.newPage();
  await page.goto(`${BASE_URL}/admin/login`, { waitUntil: 'networkidle' });
  await page.fill('input[name="username"]', 'admin');
  await page.fill('input[name="password"]', 'changeme123');
  await Promise.all([
    page.waitForURL((url) => url.pathname === '/admin' || url.pathname === '/admin/'),
    page.click('button[type="submit"]'),
  ]);
  await page.waitForLoadState('networkidle');
  const state = await ctx.storageState();
  await ctx.close();
  return state;
}

async function settleTransitionsAndCharts(page, { scrollTop = false } = {}) {
  await page.evaluate(async (shouldScrollTop) => {
    if (shouldScrollTop) {
      window.scrollTo(0, 0);
      window.dispatchEvent(new Event('resize'));
    }
    // Snap all active CSS transitions to their exact settled end-state without altering getComputedStyle().transition
    // and freeze infinite CSS @keyframes animations deterministically at t=0
    for (let pass = 0; pass < 4; pass++) {
      for (const anim of document.getAnimations()) {
        if (typeof CSSTransition !== 'undefined' && anim instanceof CSSTransition) {
          try { anim.finish(); } catch (_) {}
        } else if (typeof CSSAnimation !== 'undefined' && anim instanceof CSSAnimation) {
          try {
            const iters = anim.effect?.getComputedTiming?.().iterations;
            if (iters === Infinity) {
              anim.pause();
              anim.currentTime = 0;
            } else {
              anim.finish();
            }
          } catch (_) {}
        }
      }
      await new Promise((r) => requestAnimationFrame(() => requestAnimationFrame(r)));
    }
    // If Chart.js canvas exists, wait until fetch + Chart instantiation finishes, then stop animation & render synchronously
    const chartCanvas = document.getElementById('visitorChart');
    if (chartCanvas && window.Chart) {
      const deadline = Date.now() + 4000;
      while (Date.now() < deadline && (!window.Chart.instances || Object.keys(window.Chart.instances).length === 0)) {
        await new Promise((r) => setTimeout(r, 50));
      }
      for (const ch of Object.values(window.Chart.instances || {})) {
        ch.stop();
        ch.options.animation = false;
        ch.options.animations = false;
        ch.resize();
        ch.update('none');
      }
    }
    await new Promise((r) => requestAnimationFrame(() => requestAnimationFrame(r)));
  }, scrollTop);
}

async function waitPageSettled(page, opts = {}) {
  await page.waitForLoadState('load');
  await page.waitForLoadState('networkidle', { timeout: 5000 }).catch(() => {});
  await page.evaluate(async () => {
    // Force lazy iframes (Google Maps stub) to load eagerly and deterministically
    for (const ifr of Array.from(document.querySelectorAll('iframe[loading="lazy"]'))) {
      ifr.loading = 'eager';
    }
    // Force Chart.js charts (if any) to complete animation immediately
    if (window.Chart && window.Chart.instances) {
      const list = Object.values(window.Chart.instances);
      for (const ch of list) {
        ch.options.animation = false;
        ch.update('none');
      }
    }
    if (document.fonts && document.fonts.ready) {
      await document.fonts.ready;
    }
    const imgs = Array.from(document.images);
    await Promise.all(
      imgs.map((img) => {
        const src = img.getAttribute('src');
        if (!src || img.hidden || img.closest('[hidden]')) return Promise.resolve();
        if (img.loading === 'lazy') img.loading = 'eager';
        img.decoding = 'sync';
        const decodeImg = () => (img.decode ? img.decode().catch(() => {}) : Promise.resolve());
        if (img.complete && img.naturalWidth > 0) return decodeImg();
        return new Promise((res) => {
          const done = () => decodeImg().finally(res);
          img.addEventListener('load', done, { once: true });
          img.addEventListener('error', res, { once: true });
          if (!img.naturalWidth) img.setAttribute('src', src);
          setTimeout(res, 4000);
        });
      })
    );
  });
  await settleTransitionsAndCharts(page, opts);
}

async function extractComputedStyles(page) {
  return page.evaluate((props) => {
    function getStablePath(el) {
      const parts = [];
      let cur = el;
      while (cur && cur.nodeType === 1 && cur !== document.documentElement) {
        const tag = cur.tagName.toLowerCase();
        if (cur.id) {
          parts.unshift(`${tag}#${cur.id}`);
          break;
        }
        let idx = 1;
        let sib = cur.previousElementSibling;
        while (sib) {
          if (sib.tagName === cur.tagName) idx++;
          sib = sib.previousElementSibling;
        }
        parts.unshift(`${tag}:nth-of-type(${idx})`);
        cur = cur.parentElement;
      }
      return parts.join(' > ');
    }

    const result = {};
    const all = document.body ? document.body.querySelectorAll('*') : [];
    const seen = new Map();
    for (const el of all) {
      const tag = el.tagName.toLowerCase();
      if (tag === 'script' || tag === 'style' || tag === 'link' || tag === 'noscript') continue;
      const rect = el.getBoundingClientRect();
      if (rect.width === 0 && rect.height === 0 && el.getClientRects().length === 0) continue;

      const cs = window.getComputedStyle(el);
      if (cs.display === 'none' || cs.visibility === 'hidden') continue;

      let key = getStablePath(el);
      const count = seen.get(key) || 0;
      seen.set(key, count + 1);
      if (count > 0) key = `${key}[${count}]`;

      const styleObj = {};
      for (const p of props) {
        styleObj[p] = cs[p];
      }
      result[key] = styleObj;
    }
    return result;
  }, COMPUTED_PROPS);
}

function comparePngs(baselinePath, currentPath, diffPath) {
  const imgA = PNG.sync.read(fs.readFileSync(baselinePath));
  const imgB = PNG.sync.read(fs.readFileSync(currentPath));

  if (imgA.width !== imgB.width || imgA.height !== imgB.height) {
    return {
      ok: false,
      reason: `dimension mismatch: baseline ${imgA.width}x${imgA.height} vs current ${imgB.width}x${imgB.height}`,
      diffPixels: Math.max(imgA.width * imgA.height, imgB.width * imgB.height),
      diffPercent: 100,
    };
  }

  const diff = new PNG({ width: imgA.width, height: imgA.height });
  const diffPixels = pixelmatch(imgA.data, imgB.data, diff.data, imgA.width, imgA.height, {
    threshold: 0,
    includeAA: true,
  });
  const totalPixels = imgA.width * imgA.height;
  const diffPercent = totalPixels > 0 ? (diffPixels / totalPixels) * 100 : 0;

  // Also check AA-only diff (includeAA: false, threshold: 0.1) to distinguish pure text AA from real visual diffs
  let nonAaDiffPixels = 0;
  if (diffPixels > 0) {
    const diffNoAA = new PNG({ width: imgA.width, height: imgA.height });
    nonAaDiffPixels = pixelmatch(imgA.data, imgB.data, diffNoAA.data, imgA.width, imgA.height, {
      threshold: 0.1,
      includeAA: false,
    });
    fs.mkdirSync(path.dirname(diffPath), { recursive: true });
    fs.writeFileSync(diffPath, PNG.sync.write(diff));
  }

  const aaOnlyWithinBudget = diffPixels > 0 && nonAaDiffPixels === 0 && diffPercent <= 0.1;
  return {
    ok: diffPixels === 0 || aaOnlyWithinBudget,
    aaNote: aaOnlyWithinBudget ? `AA-only ${diffPercent.toFixed(4)}% (${diffPixels}px)` : null,
    diffPixels,
    nonAaDiffPixels,
    diffPercent,
    totalPixels,
  };
}

function styleValuesEqual(a, b) {
  if (a === b) return true;
  if (typeof a === 'string' && typeof b === 'string') {
    // Allow 1/64px (0.015625px) Blink LayoutUnit subpixel rounding on numeric px values
    const pxRe = /^-?\d+(?:\.\d+)?px$/;
    if (pxRe.test(a) && pxRe.test(b)) {
      return Math.abs(parseFloat(a) - parseFloat(b)) <= 0.02;
    }
  }
  return false;
}

function compareStyles(baselineJsonPath, currentJsonPath) {
  const base = JSON.parse(fs.readFileSync(baselineJsonPath, 'utf8'));
  const curr = JSON.parse(fs.readFileSync(currentJsonPath, 'utf8'));
  const diffs = [];

  const allKeys = new Set([...Object.keys(base), ...Object.keys(curr)]);
  for (const key of allKeys) {
    if (!(key in base)) {
      diffs.push({ selector: key, type: 'added' });
      continue;
    }
    if (!(key in curr)) {
      diffs.push({ selector: key, type: 'removed' });
      continue;
    }
    const bStyle = base[key];
    const cStyle = curr[key];
    for (const prop of COMPUTED_PROPS) {
      if (!styleValuesEqual(bStyle[prop], cStyle[prop])) {
        diffs.push({
          selector: key,
          prop,
          baseline: bStyle[prop],
          current: cStyle[prop],
        });
      }
    }
  }
  return diffs;
}

async function runBrowser(browserName, args, targetDir, phpBin) {
  const browserType = { chromium, firefox, webkit }[browserName];
  if (!browserType) throw new Error(`Unknown browser: ${browserName}`);

  const launchOpts = { headless: true };
  if (browserName === 'chromium') {
    launchOpts.args = [
      '--disable-gpu',
      '--font-render-hinting=none',
      '--disable-lcd-text',
      '--disable-skia-runtime-opts',
      '--force-color-profile=srgb',
    ];
  }
  const browser = await browserType.launch(launchOpts);
  const consoleErrors = [];
  const summary = {
    browser: browserName,
    screenshots: 0,
    styleExports: 0,
    pixelFailures: [],
    aaNotes: [],
    styleFailures: [],
    consoleErrors,
  };

  try {
    const authStorage = await createAuthStorage(browser);
    const selectedPages = args.pages
      ? PAGES.filter((p) => args.pages.includes(p.id) || args.pages.includes(p.group))
      : PAGES;
    const widths = args.widths || ALL_WIDTHS;

    // 1. Capture pages across widths (single navigation per page, then resize across all widths)
    if (!args.onlyStates) for (const pageDef of selectedPages) {
      const ctx = await browser.newContext({
        viewport: { width: widths[0], height: 900 },
        storageState: pageDef.auth ? authStorage : undefined,
      });
      await configureContext(ctx);
      const page = await ctx.newPage();
      page.on('console', (msg) => {
        if (msg.type() !== 'error') return;
        const txt = msg.text();
        if (pageDef.group === 'error' && txt.startsWith('Failed to load resource: the server responded with a status of')) return;
        consoleErrors.push(`[${browserName}] ${pageDef.id}: ${txt}`);
      });
      page.on('response', (res) => {
        if (res.status() >= 400 && !res.url().includes('/__visual_error/')) {
          consoleErrors.push(`[${browserName}] ${pageDef.id} HTTP ${res.status()}: ${res.url()}`);
        }
      });
      page.on('pageerror', (err) => {
        consoleErrors.push(`[${browserName}] ${pageDef.id} PAGEERROR: ${err.message}`);
      });

      await page.goto(`${BASE_URL}${pageDef.url}`, { waitUntil: 'load' });
      await waitPageSettled(page);

      for (let wi = 0; wi < widths.length; wi++) {
        const width = widths[wi];
        await page.setViewportSize({ width, height: 900 });
        if (wi > 0 && pageDef.id === 'admin-carousels') {
          await page.reload({ waitUntil: 'load' });
          await waitPageSettled(page);
        }
        await settleTransitionsAndCharts(page, { scrollTop: true });

        // Export computed styles BEFORE screenshot (with real transitions intact)
        if (!args.skipStyles && STYLE_WIDTHS.has(width)) {
          const styles = await extractComputedStyles(page);
          const styleFile = path.join(targetDir, 'styles', browserName, `${pageDef.id}_${width}.json`);
          fs.mkdirSync(path.dirname(styleFile), { recursive: true });
          fs.writeFileSync(styleFile, JSON.stringify(styles, null, 2));
          summary.styleExports++;

          if (args.mode === 'compare') {
            const baseStyle = path.join(BASELINE_DIR, 'styles', browserName, `${pageDef.id}_${width}.json`);
            if (fs.existsSync(baseStyle)) {
              const diffs = compareStyles(baseStyle, styleFile);
              if (diffs.length > 0) {
                summary.styleFailures.push({
                  id: `${pageDef.id}_${width}`,
                  count: diffs.length,
                  sample: diffs.slice(0, 8),
                });
              }
            }
          }
        }

        const pngFile = path.join(targetDir, 'screenshots', browserName, `${pageDef.id}_${width}.png`);
        fs.mkdirSync(path.dirname(pngFile), { recursive: true });
        await page.screenshot({ path: pngFile, fullPage: true, animations: 'disabled' });
        summary.screenshots++;

        if (args.mode === 'compare') {
          const basePng = path.join(BASELINE_DIR, 'screenshots', browserName, `${pageDef.id}_${width}.png`);
          const diffPng = path.join(DIFF_DIR, browserName, `${pageDef.id}_${width}.diff.png`);
          if (fs.existsSync(basePng)) {
            const cmp = comparePngs(basePng, pngFile, diffPng);
            if (!cmp.ok) {
              summary.pixelFailures.push({ id: `${pageDef.id}_${width}`, ...cmp, diffPng });
            } else if (cmp.aaNote) {
              summary.aaNotes.push({ id: `${pageDef.id}_${width}`, note: cmp.aaNote, diffPng });
            }
          }
        }
      }

      await ctx.close();
    }

    // 2. Interactive states (reset DB cleanly so admin states always see exact fixture counts)
    if (!args.skipStates) {
      setupDatabase(phpBin);
      const stateAuthStorage = await createAuthStorage(browser);
      const selectedStates = args.pages
        ? INTERACTIVE_STATES.filter((s) =>
            args.pages.includes(s.id) ||
            args.pages.includes(s.pageId) ||
            selectedPages.some((p) => p.id === s.pageId)
          )
        : INTERACTIVE_STATES;

      for (const st of selectedStates) {
        const ctx = await browser.newContext({
          viewport: { width: st.width, height: 900 },
          storageState: st.auth ? stateAuthStorage : undefined,
        });
        await configureContext(ctx);
        const page = await ctx.newPage();
        page.on('console', (msg) => {
          if (msg.type() === 'error') consoleErrors.push(`[${browserName}] ${st.id}: ${msg.text()}`);
        });
        page.on('pageerror', (err) => {
          consoleErrors.push(`[${browserName}] ${st.id} PAGEERROR: ${err.message}`);
        });

        await page.goto(`${BASE_URL}${st.url}`, { waitUntil: 'load' });
        await waitPageSettled(page);
        if (st.act) {
          await st.act(page);
          await waitPageSettled(page);
        }

        if (!args.skipStyles) {
          const styles = await extractComputedStyles(page);
          const styleFile = path.join(targetDir, 'styles', browserName, `${st.id}_${st.width}.json`);
          fs.mkdirSync(path.dirname(styleFile), { recursive: true });
          fs.writeFileSync(styleFile, JSON.stringify(styles, null, 2));
          summary.styleExports++;

          if (args.mode === 'compare') {
            const baseStyle = path.join(BASELINE_DIR, 'styles', browserName, `${st.id}_${st.width}.json`);
            if (fs.existsSync(baseStyle)) {
              const diffs = compareStyles(baseStyle, styleFile);
              if (diffs.length > 0) {
                summary.styleFailures.push({
                  id: `${st.id}_${st.width}`,
                  count: diffs.length,
                  sample: diffs.slice(0, 8),
                });
              }
            }
          }
        }

        const pngFile = path.join(targetDir, 'screenshots', browserName, `${st.id}_${st.width}.png`);
        fs.mkdirSync(path.dirname(pngFile), { recursive: true });
        await page.screenshot({ path: pngFile, fullPage: true, animations: 'disabled' });
        summary.screenshots++;

        if (args.mode === 'compare') {
          const basePng = path.join(BASELINE_DIR, 'screenshots', browserName, `${st.id}_${st.width}.png`);
          const diffPng = path.join(DIFF_DIR, browserName, `${st.id}_${st.width}.diff.png`);
          if (fs.existsSync(basePng)) {
            const cmp = comparePngs(basePng, pngFile, diffPng);
            if (!cmp.ok) {
              summary.pixelFailures.push({ id: `${st.id}_${st.width}`, ...cmp, diffPng });
            } else if (cmp.aaNote) {
              summary.aaNotes.push({ id: `${st.id}_${st.width}`, note: cmp.aaNote, diffPng });
            }
          }
        }

        await ctx.close();
      }
    }
  } finally {
    await browser.close();
  }

  return summary;
}

async function main() {
  const args = parseArgs(process.argv);
  const phpBin = resolvePhpBinary();
  const targetDir = args.mode === 'baseline' ? BASELINE_DIR : CURRENT_DIR;

  console.log(`[visual] Mode=${args.mode} Browsers=${args.browsers.join(',')} Widths=${(args.widths || ALL_WIDTHS).join(',')}`);
  setupDatabase(phpBin);

  const server = await startServer(phpBin);
  const reports = [];
  let hasFailures = false;

  try {
    for (const browserName of args.browsers) {
      // Re-seed DB cleanly per browser so view counts / visitor records stay identical
      setupDatabase(phpBin);
      const rep = await runBrowser(browserName, args, targetDir, phpBin);
      reports.push(rep);
      console.log(
        `[visual][${browserName}] screenshots=${rep.screenshots} styles=${rep.styleExports} pixelFail=${rep.pixelFailures.length} styleFail=${rep.styleFailures.length} aaNotes=${rep.aaNotes.length} consoleErrors=${rep.consoleErrors.length}`
      );
      if (rep.pixelFailures.length > 0 || rep.styleFailures.length > 0 || rep.consoleErrors.length > 0) {
        hasFailures = true;
      }
    }
  } finally {
    server.kill();
  }

  const reportPath = path.join(targetDir, `report-${args.mode}.json`);
  fs.mkdirSync(targetDir, { recursive: true });
  fs.writeFileSync(reportPath, JSON.stringify({ timestamp: new Date().toISOString(), args, reports }, null, 2));

  if (hasFailures) {
    for (const r of reports) {
      if (r.consoleErrors.length) {
        console.error(`\n--- Console Errors (${r.browser}) ---`);
        r.consoleErrors.forEach((e) => console.error('  ' + e));
      }
      if (r.pixelFailures.length) {
        console.error(`\n--- Pixel Failures (${r.browser}) ---`);
        r.pixelFailures.forEach((f) => console.error(`  ${f.id}: ${f.reason || `${f.diffPixels}px (${f.diffPercent.toFixed(4)}%, nonAA=${f.nonAaDiffPixels})`}`));
      }
      if (r.styleFailures.length) {
        console.error(`\n--- Computed Style Failures (${r.browser}) ---`);
        r.styleFailures.forEach((f) => {
          console.error(`  ${f.id}: ${f.count} diffs`);
          f.sample.forEach((s) => console.error(`    ${s.selector} -> ${s.prop || s.type}: base=${s.baseline} | curr=${s.current}`));
        });
      }
    }
    process.exit(1);
  }

  console.log(`[visual] SUCCESS — report saved to ${reportPath}`);
}

main().catch((err) => {
  console.error(err);
  process.exit(1);
});
