# UI Kit — Blog laureats

**Reference:** T.311.124 — Créer l'UI Kit et la maquette de la page d'accueil  
**Project:** Blog laureats (`blog-des-laureats`)  
**Branch:** `sprint0`  
**Author:** Omar Mouttalie  

---

## 1. Color Palette (Tailwind CSS)

| Role | Tailwind CSS Classes | Usage |
| :--- | :--- | :--- |
| **Primary Brand** | `bg-indigo-600 hover:bg-indigo-700 text-white` | Main CTAs, active category pills, key links |
| **Page Background** | `bg-slate-50` | Main viewport background |
| **Card / Surface** | `bg-white border border-slate-200` | Article cards, navbar, modal container |
| **Primary Text** | `text-slate-900` | Headings and card titles |
| **Body / Secondary Text** | `text-slate-600` | Excerpts, descriptions, metadata |
| **Muted Text** | `text-slate-400` | Placeholders, footer notes, dates |
| **Badge — Career Advice** | `bg-emerald-50 text-emerald-700 border border-emerald-200` | Category: *Conseils Carrière* |
| **Badge — Laravel Tutorials** | `bg-amber-50 text-amber-700 border border-amber-200` | Category: *Tutoriels Laravel* |
| **Badge — Job Insertion** | `bg-violet-50 text-violet-700 border border-violet-200` | Category: *Insertion Professionnelle* |
| **Badge — Architecture & Best Practices** | `bg-sky-50 text-sky-700 border border-sky-200` | Category: *Architecture & Bonnes Pratiques* |

---

## 2. Typography Scale

| Element | Tailwind CSS Classes | Purpose |
| :--- | :--- | :--- |
| **Hero Headline (`h1`)** | `text-3xl sm:text-5xl font-extrabold tracking-tight text-slate-900` | Main homepage title |
| **Section Heading (`h2`)** | `text-2xl font-bold text-slate-900` | Article grid and section headings |
| **Card Title (`h3`)** | `text-lg font-semibold text-slate-900 group-hover:text-indigo-600` | Article title inside cards |
| **Body Copy** | `text-sm sm:text-base text-slate-600 leading-relaxed` | Descriptions, modal article content |
| **Badge / Pill Text** | `text-xs font-semibold` | Category badges and filter chips |

---

## 3. Core Components & Utility Classes

* **Primary Button (*Espace Lauréat* / *Explore Articles*):**
  `inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 transition`
* **Filter Pill (Inactive / Active):**
  * Inactive: `rounded-full border border-slate-200 bg-white px-4 py-1.5 text-sm font-medium text-slate-600 hover:bg-slate-100 transition`
  * Active: `rounded-full bg-indigo-600 px-4 py-1.5 text-sm font-medium text-white shadow-sm`
* **Search Input:**
  `w-full rounded-lg border border-slate-200 bg-slate-50 pl-9 pr-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-100`
* **Article Card:**
  `group flex flex-col justify-between rounded-xl border border-slate-200 bg-white p-5 shadow-sm hover:shadow-md hover:border-indigo-200 transition cursor-pointer`
* **Navbar / Header:**
  `sticky top-0 z-40 border-b border-slate-200 bg-white/90 backdrop-blur`
* **Footer:**
  `mt-16 border-t border-slate-200 bg-white py-10 text-sm text-slate-500`