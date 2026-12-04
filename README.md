# Bestow Tech BD — Storefront Frontend (V2.2)

## New in V2.2
- Policy pages (privacy, returns, terms, warranty) share one system: `src/partials/policy-nav.html`,
  `assets/js/pages/policy.js` and the "Policy pages" styles in `input.css`. Add a `<section id class="policy-card">`
  with an `h2` and `.policy-copy`; numbering and the "On this page" list update themselves.
- PC Builder is featured in the desktop menu, mobile drawer and mobile bottom bar (`.pcb`, `.pcb-tab`).
- Square floating cart; profile photos anchor to the top centre; 404 route lines no longer animate, and the flickering hairline under the 404 chip is removed.
- Draft policy wording to confirm: Payments and Cookies (privacy), Delivery and Returns/Warranty (terms),
  How to Reach Us (returns), What to Have Ready (warranty).

HTML5, Tailwind CSS v4, vanilla JavaScript, SweetAlert2. Light theme only.

## Run it
Extract and open `index.html`. No install is needed; the HTML, CSS and JS are already built.
A local server is closer to production (uses real `fetch`): `python3 -m http.server 8080`, then http://localhost:8080

Internet is needed for the Google Map and two other things: **SweetAlert2** (jsDelivr CDN) and the **official logo** (loaded from bestowtechbd.com).
Offline, a small built-in dialog/toast fallback and a typeset wordmark are used.
`npm install && npm run build` self-hosts SweetAlert2 in `assets/vendor/`.

## New in V2.1
- Central order stages and payment status: `assets/js/config.js` (Order placed, Confirmed, Packed, On the way, Delivered).
- Central delivery zones in the same file: Dhaka ৳70; Gazipur, Narayanganj, Manikganj, Munshiganj, Narsingdi ৳100; other districts ৳130.
  The zone follows the district, so Savar or Keraniganj (Dhaka district) are charged as Inside Dhaka.
- District and Area/Thana demo data: `data/bd-locations.json` (edit `tools/generate-locations.mjs`). Verify it before launch.
- Buy Now (`checkout.html?mode=buy`) is separate from the cart and has no coupon.
- Rebuilt filters, cart, floating cart, order tracking, profile photo, reviews, register, service center, contact and policy pages.
- Brand logos: see `assets/images/brands/README.txt`. Only the typeset Bestow Tech stand-in ships.

## Reviewing the frontend
Open `preview.html` (or the dashed **Preview** pill, bottom-left) for links to every page, demo login / guest switch,
sample cart and comparison, and a reset button.

- Account pages are open to guests with sample data (preview mode). Wishlist actions still require login.
- Demo account: demo.customer@example.com (any password), or use "Continue with demo account".
- Sample orders: BTDEMO005, 004, 006, 003, 002 (stages 1-5) and BTDEMO001 (cancelled); phone 01700000000 or demo.customer@example.com.
- Before launch: set `preview: false` in assets/js/api.js, delete preview.html and its page/script, and enforce auth on the server.

## Develop
    npm install
    npm run build      # pages + minified JS + Tailwind CSS
    npm run watch:css

Edit `src/` and `assets/js/`, never the root `*.html` or `assets/js/dist/` (they are generated).

## Structure
    src/layouts/main.html   page shell
    src/partials/           header, footer, floating widgets, icon sprite
    src/pages/              one file per page (front matter: title, page, scripts)
    assets/css/             input.css (design tokens) -> style.css
    assets/js/              config, api, locations, avatar, common, notify, cart, wishlist, compare, products, app
    assets/js/components/   header, search, floating (back to top + chat), forms, countdown, share
    assets/js/pages/        listing, home, product, pc-builder, shop, account, misc, register, service
    data/catalog.json       demo catalog (mirrored in assets/js/data/catalog.js for file://)
    tools/                  build.mjs, generate-data.mjs, generate-locations.mjs

## Design system
| Token | Value | Use |
|---|---|---|
| brand-500 | #F7941E | primary (from official logo) |
| brand-600 | #F26522 | hover (from logo) |
| accent-600 | #ED1C24 | sale, counters (from logo) |
| body | #58585A | text (from logo) |
| brand-700 | #A94E0B | darker orange for readable small text |
| ink / paper / sand | #25272B / #FBFAF8 / #F5F2ED | headings and neutrals |

Type: Inter / Inter Display. Signature detail: the orange corner bracket on page headings.

## Pages
Home; category, search, brand, new arrivals, best sellers, deals; categories; brand directory; product; PC builder;
compare; wishlist; cart; checkout; order success; order tracking; login, register, forgot password;
dashboard, orders, order details, profile, edit profile, addresses, settings; offers; campaign (`?id=winter|campus|office`);
laptop finder; reviews; preview map; stores; contact; service & complaints; about; FAQ; privacy; terms; returns; warranty; delivery; EMI; 404.

## Converting to Laravel
| Here | Laravel |
|---|---|
| src/layouts/main.html | resources/views/layouts/app.blade.php (`@yield('content')` is already used) |
| src/partials/*.html | resources/views/partials/*.blade.php (`@include('header')` becomes `@include('partials.header')`) |
| src/pages/x.html | resources/views/x.blade.php with `@extends` / `@section` |
| BT.card() in products.js | `<x-product-card>` component |
| assets/ | public/assets or Vite resources |
| x.html links | `route()` helpers |

Pages are rendered by JavaScript from the data layer. For SEO, render product and listing markup in Blade.

### API contract
Set `BT.config.apiBase = '/api'` in `assets/js/api.js` and add `<meta name="csrf-token">` to the layout.

- `GET /locations` returns `{district: [areas]}`
- `GET /catalog` returns `{categories, brands, products, coupons}` (same shape as data/catalog.json)
- `POST /{action}`: register, login, forgot, profile, password, settings, address, review, order, contact,
  newsletter, complaint, build, track. Errors: non-2xx with `{message}`. `order` and `track` return the order object.
- `order` receives name, phone, email, district, area, address, note, payment, mode (`cart` or `buy`). In `buy` mode the item
  comes from the `buynow` key (send `{id, qty}` with the request when wiring the API). `track` receives order and contact.
- Order object: no, at, stage (0-4), cancelled, paymentStatus, items, subtotal, discount, coupon, shipping, zone, total, customer, payment, note.
- Profile photo and review "Helpful" votes are localStorage only (`avatars`, `helpful`); add upload and vote endpoints.
- Listing queries go through `BT.api.products()`; point it at `GET /products` for server-side filtering.
- Cart, wishlist, compare, coupons, orders, addresses and saved builds are read from localStorage
  (`cart.js`, `wishlist.js`, `compare.js`, `pages/*.js`). These reads need to move to API calls too.

Prices, totals, stock, coupons and compatibility must be re-validated on the server.

## Before launch (demo content to replace)
- Products, prices, stock, specs, ratings, sample reviews, coupons, delivery charges: all demo.
- Product images are original SVG illustrations. Use real photography (WebP/AVIF, fixed width/height, lazy loading).
  Brand tiles show names until licensed logos are added.
- Add the official logo file (see assets/images/logo/README.txt).
- About page facts (founding date 1 January 2020, founder, corporate clients, vision), email and shop hours come from
  bestowtechbd.com; mission, values and benefit wording is new. The map embed is the one on the live contact page.
- 404 pages served from nested URLs need root-relative asset paths (Laravel `asset()` handles this).
- Policy, EMI and delivery text is draft and needs the client's approval.
- Authentication is simulated: passwords are neither stored nor checked. No payment is taken.
- Chat replies are scripted; replace `BT.chat.reply` in components/floating.js.
- New orders stay at "Order placed" until a backend changes their stage.
- Service center wording describes enquiries only; confirm which services are actually offered.
- Shared PC build links only work for other people once the site is hosted.

## PC Builder rules
CPU/board socket, RAM type, cooler socket/capacity/height, board form factor, GPU length, PSU headroom (30%).
Not checked: BIOS version, RAM slot count, M.2 slot count, PSU connectors. Wattage is an estimate.

## To confirm with the client
- The map and Get Directions point to the Google listing for the Principal Branch (207/2, 1st Floor). The IDB Branch has no map yet.
- Opening hours differ: bestowtechbd.com says Mon-Sat 11-8, Sunday closed; the Google listing showed a Saturday 10 AM opening on a Friday.
- The live About page also mentions 24/7 support, which conflicts with those hours, so it is not repeated here.
# bestow-tech
