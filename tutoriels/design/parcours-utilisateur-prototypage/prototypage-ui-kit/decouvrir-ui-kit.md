# UI Kit — Fashion & Apparel Store (Tailwind CSS & Preline UI)

**Reference:** T.311.122 — Découvrir l’UI Kit avec Tailwind CSS et Preline UI  
**Technical Project:** Fashion & Apparel Store (`Designer`, `ClothingItem`, `Season / Style`)  
**Branch:** `sprint0`  
**Author:** Omar Mouttalie  

---

## 1. Visual Identity: Colors, Typography & Surfaces

### Color Palette (Tailwind CSS)
| Role | Hex / Visual Token | Tailwind CSS Classes | Usage |
| :--- | :--- | :--- | :--- |
| **Page Background** | `#000000` | `bg-black` / `bg-neutral-950` | Main viewport background |
| **Card / Glass Surface** | Translucent dark | `bg-white/5 backdrop-blur-md border border-white/10` | Cards, navbar, and panels |
| **Primary Brand Color** | `#5e548e` | `bg-[#5e548e] hover:bg-[#be95c4]` | Primary buttons, active filters, links |
| **Accent / Highlight** | `#c8b6ff` | `text-[#c8b6ff]` | Active states, focus rings, key labels |
| **Primary Text** | `#f5f3ff` | `text-violet-50` / `text-white` | Headings and main copy |
| **Muted Text** | `#a3a3a3` | `text-neutral-400` | Subtitles, metadata, footer links |
| **Badge — Designer** | `#be95c4` | `bg-[#be95c4]/15 text-[#be95c4] border-[#be95c4]/30` | Designer attribution badges |
| **Badge — Season / Style** | `#c8b6ff` | `bg-[#c8b6ff]/15 text-[#c8b6ff] border-[#c8b6ff]/30` | Season / Style category tags |

### Typography (Tailwind CSS)
| Element | Tailwind CSS Classes | Purpose |
| :--- | :--- | :--- |
| **Hero Main Title** | `text-3xl sm:text-5xl font-bold tracking-tight text-white` | Main headline in the Hero section |
| **Section Heading** | `text-2xl font-semibold text-white` | Catalog and featured sections |
| **Card Title (`ClothingItem`)** | `text-lg font-semibold text-white` | Item name inside product cards |
| **Body Text** | `text-sm sm:text-base text-neutral-300 leading-relaxed` | Descriptions and supporting copy |
| **Badge / Metadata Text** | `text-xs font-medium uppercase tracking-wider` | `Designer` and `Season / Style` tags |

### Border Radius & Elevation
* **Cards & Containers:** `rounded-2xl shadow-lg shadow-black/40`
* **Buttons & Inputs:** `rounded-xl`
* **Badges / Pills:** `rounded-full`

---

## 2. Core Preline UI Components (Mobile & Desktop)

### 1. Navbar / Header
* **Role:** Provides brand identity, quick navigation across `ClothingItem`, `Designer`, and `Season / Style` views, plus a search trigger or mobile menu toggle.
* **Base Tailwind / Preline Classes:**
  `sticky top-0 z-50 w-full bg-black/70 backdrop-blur-md border-b border-white/10`
* **Responsive Behavior:**
  * **Mobile (`< md`):** Single-row compact bar with logo on the left and a Preline `hs-collapse-toggle` hamburger button on the right that opens a vertical dropdown menu.
  * **Desktop (`md:` / `lg:`):** Full horizontal flex layout (`flex items-center justify-between max-w-7xl mx-auto px-6 h-16`) showing the logo, inline navigation links, and action button side by side.

### 2. Hero Section
* **Role:** Introduces the *Fashion & Apparel Store* lookbook, highlights the current featured `Season / Style` drop, and gives a clear call-to-action to browse the catalog.
* **Base Tailwind / Preline Classes:**
  `relative overflow-hidden py-16 sm:py-24 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto text-center`
* **Responsive Behavior:**
  * **Mobile (`< md`):** Stacked single-column layout, smaller heading (`text-3xl`), and full-width primary CTA button (`w-full sm:w-auto`).
  * **Desktop (`md:` / `lg:`):** Spacious centered or 2-column layout (`grid lg:grid-cols-2 gap-12 items-center`) with larger display typography (`sm:text-5xl`) and inline CTA buttons.

### 3. Item Card (`ClothingItem`)
* **Role:** Displays a single clothing piece with its image, item name, price, `Designer` tag, and `Season / Style` badge, plus a button to view details.
* **Base Tailwind / Preline Classes:**
  `group flex flex-col bg-white/5 backdrop-blur-md border border-white/10 rounded-2xl overflow-hidden shadow-lg shadow-black/40 hover:border-[#c8b6ff]/50 transition`
* **Responsive Behavior:**
  * **Mobile (`< md`):** Single-column full-width card stack (`grid grid-cols-1 gap-6`) with comfortable touch padding (`p-4`) and stacked action buttons.
  * **Desktop (`md:` / `lg:`):** Multi-column responsive grid (`grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6`) with fixed aspect-ratio images (`aspect-[4/5] object-cover`) for uniform alignment.

### 4. Footer
* **Role:** Closes the page with brand info, quick links (`Home`, `Catalog`, `Designers`, `Seasons`), copyright notice, and minimal visual weight.
* **Base Tailwind / Preline Classes:**
  `mt-auto w-full bg-neutral-950 border-t border-white/10 py-10 px-4 sm:px-6 lg:px-8`
* **Responsive Behavior:**
  * **Mobile (`< md`):** Vertically stacked centered blocks (`flex flex-col gap-6 text-center`).
  * **Desktop (`md:` / `lg:`):** Horizontal row (`flex flex-row items-center justify-between max-w-7xl mx-auto`) with brand summary on the left, links in the center, and copyright on the right.