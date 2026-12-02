# Workshop Technical Sheet — Creating, Estimating, and Ordering the Product Backlog

**Reference:** T.351.113 (M5 — Collaborating within an Agile Technical Team)  
**Technical Project:** Fashion & Apparel Store (Entities: `Designer`, `ClothingItem`, `Season / Style`)  
**Author:** Omar Mouttalie  

---

## 1. Core Concepts (Summary)

### Role of the Product Backlog
The Product Backlog is the single, living, ordered list of everything needed in the product (features, technical improvements, bug fixes, requirements). Owned and prioritized by the **Product Owner**, it evolves continuously: items at the top are refined and ready for the upcoming Sprint, while items lower down remain broader and less detailed.

### Story Points Estimation vs. Fixed Hours
* **Fixed hours:** Estimating in hours leads to high human error and varies widely depending on the developer's experience. It creates an illusion of false precision and often turns estimates into rigid hourly deadlines.
* **Story Points (relative estimation):** A Story Point measures the **overall relative effort** of a User Story by combining three factors:
  1. **Technical complexity** (business rules, entity relationships, SQL queries, validation states).
  2. **Volume of work** (forms, views, controllers/routes, queries, tests).
  3. **Risk and uncertainty** (edge cases in filtering, data integrity, or status handling).

### Fibonacci Sequence (`1, 2, 3, 5, 8`)
The Fibonacci scale reflects how uncertainty grows exponentially as task size increases. It is easy to distinguish between an effort of `1` and `2`, but much harder to debate between `7` and `8`. Widening gaps (`3 -> 5 -> 8`) encourage the team to keep stories compact or split overly large stories before planning them into a Sprint.

### MoSCoW Prioritization Method
MoSCoW ranks requirements by real business value to isolate a coherent **MVP (Minimum Viable Product)** for Sprint 1:
* **Must have (M):** Non-negotiable for MVP launch; without these stories, the product lacks core functional value.
* **Should have (S):** Important with high added value, though not blocking for an initial usable release.
* **Could have (C):** Optional enhancement ("nice-to-have") included only if Sprint capacity permits.
* **Won't have (W):** Explicitly excluded from the current scope to prevent scope creep.

### Key Difference Between DoR and DoD
* **Definition of Ready (DoR) — Entry Gate (Before the Sprint):** Verifies that a User Story is clear, broken down, estimated, and equipped with acceptance criteria before entering Sprint Planning. *If DoR is not met, the team does not commit to the story.*
* **Definition of Done (DoD) — Exit Gate (End of Story / Sprint):** Defines the non-negotiable technical and functional quality standard required for a story to be declared truly finished and shippable. *If DoD is not met, the story is not "Done".*

---

## 2. Application to the Technical Project: Fashion & Apparel Store

### Estimated & Prioritized Product Backlog (MoSCoW)

| ID | User Story | Business Value | Story Points (Fibonacci) | MoSCoW | Sprint Target |
| :--- | :--- | :--- | :---: | :---: | :---: |
| **US-01** | **As a** store manager, **I want to** create, update, and delete a clothing item (`ClothingItem`) linked to a `Designer` and a `Season / Style` **so that I can** manage the main catalog. | **Very High** — Core product catalog functionality and entity relationships. | **5** | **Must** | Sprint 1 (MVP) |
| **US-02** | **As a** visitor or shopper, **I want to** browse the list of clothing items (`ClothingItem`) and filter by `Season / Style` or `Designer` **so that I can** quickly find relevant pieces. | **High** — Catalog discovery and targeted browsing. | **3** | **Must** | Sprint 1 (MVP) |
| **US-03** | **As a** catalog administrator, **I want to** manage designers (`Designer`) and seasons/styles (`Season / Style`) (create, edit, view) **so that I can** structure and maintain catalog reference data. | **High** — Relational data integrity across the catalog. | **3** | **Must** | Sprint 1 (MVP) |
| **US-04** | **As a** visitor or shopper, **I want to** view the detailed page of a clothing item (`ClothingItem`) including its `Designer` and `Season / Style` **so that I can** check its specifications before buying. | **Medium-High** — Clear product details prior to conversion. | **2** | **Should** | Sprint 1 / Sprint 2 |
| **US-05** | **As a** visitor or shopper, **I want to** search for clothing items by keyword and sort results by price or newest arrivals **so that I can** save time while browsing. | **Medium** — Enhanced search and browsing experience. | **5** | **Could** | Sprint 2 / Backlog |
| **US-06** | **As a** customer, **I want to** pay online securely and track order delivery **so that I can** complete a purchase directly on the store. | **Low (V1)** — Checkout/payment workflows excluded from V1 scope. | **8** | **Won't** | Out of V1 |

---

## 3. Quality Contracts: DoR and DoD

### Definition of Ready (DoR) — Before Starting a Story in a Sprint
* [ ] The User Story follows the standard format (*As a... I want to... So that...*) and its business value is validated by the Product Owner.
* [ ] Acceptance criteria and edge cases (e.g., required fields, valid `Designer` and `Season / Style` foreign keys) are clearly written.
* [ ] Effort is collectively estimated in Story Points using the Fibonacci sequence (`1, 2, 3, 5, 8`).
* [ ] The story is small enough to be completed within a single Sprint.
* [ ] Technical dependencies (database tables/relationships, routes/controllers, forms, and views) are identified.

### Definition of Done (DoD) — To Validate a Story at Completion
* [ ] Code is cleanly structured without unnecessary duplication, with input validation and secure database queries.
* [ ] Core flows and edge cases (CRUD operations, filtering, entity relationships) are tested and working properly.
* [ ] The UI is clear, readable, and responsive on both desktop and mobile screens.
* [ ] No regressions are introduced; code is cleanly committed and merged via Git with clear commit messages.
* [ ] The feature is demonstrated and validated against the Product Owner's acceptance criteria.