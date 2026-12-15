# Workshop — Discovering Sprint Planning and Tracking

**Reference:** T.351.114 — Agile Scrum Governance  
**Learner:** Omar Mouttalie  
**Reference Technical Project:** Fashion & Apparel Store (Entities: `Designer`, `ClothingItem`, `Season / Style`)

---

## 1. Key Concepts

### Sprint Planning

**Sprint Planning** is the collaborative meeting held at the very start of each Sprint. During this session, the team:

1. Reviews the top-priority items from the **Product Backlog** with the Product Owner.
2. Defines a clear, shared **Sprint Goal**.
3. Selects the User Stories that fit within the team's Sprint capacity and breaks them down into concrete technical tasks.

---

### Sprint Goal

The **Sprint Goal** is a single, concise, and measurable objective that defines what the team aims to achieve by the end of the Sprint. It keeps everyone aligned on the main purpose rather than working on disconnected tasks.

---

### Sprint Backlog

The **Sprint Backlog** consists of:

- The subset of **Product Backlog** User Stories selected for the current Sprint.
- The actionable **technical tasks** decomposed from those stories, along with an execution plan for delivering them.

---

### Kanban Board (Sprint Tracking)

A **Kanban board** is a visual workflow tool divided into columns that tracks daily progress throughout the Sprint:

- **To Do (*À faire*):** Tasks planned for the Sprint that have not yet started.
- **In Progress (*En cours*):** Tasks currently being worked on by a developer.
- **Done (*Terminé*):** Tasks that are coded, tested, and validated against the *Definition of Done (DoD)*.

---

## 2. Concrete Application to the Technical Project: Fashion & Apparel Store

### Sprint 1 — Sprint Goal

> "Build the core database structure and public catalog view of the **Fashion & Apparel Store** so visitors can browse clothing items (`ClothingItem`) and filter them by designer (`Designer`) and season/style (`Season / Style`), validated with automated PHPUnit tests."

---

### Selected User Story & 3 Decomposed Technical Tasks

**Target User Story (US-02):**  
> *"As a visitor, I want to browse the list of clothing items (`ClothingItem`) and filter them by designer (`Designer`) or season/style (`Season / Style`) so that I can quickly find pieces matching my style."*

1. **Task 1 — Database Migrations & Models (`Designer`, `SeasonStyle`, `ClothingItem`):**  
   Create the Laravel migrations, Eloquent models, and foreign-key relationships linking each `ClothingItem` to a `Designer` and a `Season / Style`, plus seed sample catalog records.
2. **Task 2 — Catalog Controller, Route & Filter Logic:**  
   Create the `/catalog` route and `ClothingItemController@index` method to query clothing items and apply dynamic query filters by `designer_id` and `season_style_id`.
3. **Task 3 — Responsive Blade View & PHPUnit Feature Test:**  
   Build the catalog Blade template using Tailwind CSS and Preline UI (displaying item cards and filter dropdowns) and write `CatalogFilterTest.php` in PHPUnit to verify unfiltered and filtered responses.

---

### Sample Kanban Board Snapshot (Mid-Sprint)

| To Do (*À faire*) | In Progress (*En cours*) | Done (*Terminé*) |
| :--- | :--- | :--- |
| **Task 3:** Build responsive catalog Blade view with Tailwind/Preline filters and write `CatalogFilterTest.php` in PHPUnit. | **Task 2:** Implement `/catalog` route and `ClothingItemController@index` filtering logic by `Designer` and `Season / Style`. | **Task 1:** Create migrations, Eloquent models, relationships, and seeders for `Designer`, `SeasonStyle`, and `ClothingItem`. |

---

## 3. Mini-Glossary

- **Sprint Goal:** The primary, measurable objective to achieve by the end of the Sprint.
- **Sprint Backlog:** The list of User Stories and decomposed technical tasks selected for the current Sprint.
- **Kanban:** A column-based visual board (*To Do*, *In Progress*, *Done*) used to track daily work progress.