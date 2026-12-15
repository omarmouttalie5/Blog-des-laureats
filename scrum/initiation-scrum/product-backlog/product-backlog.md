# Workshop — Discovering the Product Backlog, Estimation, and MoSCoW

**Reference:** T.351.113 — Agile Scrum Governance  
**Learner:** Omar Mouttalie  
**Reference Technical Project:** Fashion & Apparel Store (Entities: `Designer`, `ClothingItem`, `Season / Style`)

---

## 1. Key Concepts

### The Product Backlog

The **Product Backlog** is the single, ordered, and living list of everything needed to build and improve the product (features, technical improvements, bug fixes). Managed and prioritized by the **Product Owner**, it evolves continuously throughout the project: items at the top are refined and ready for the next Sprint, while items lower down remain broader and less detailed.

---

### Relative Estimation (Story Points vs. Fixed Hours)

- **Fixed Hours:** Estimating in exact hours frequently leads to human error and varies widely depending on a developer's experience, creating an illusion of false precision.
- **Story Points (Relative Estimation):** A **Story Point** measures the overall relative effort of a User Story by combining three factors:
  1. **Technical complexity** (business rules, entity relationships, SQL queries, validation).
  2. **Volume of work** (forms, views, routes/controllers, tests).
  3. **Risk and uncertainty** (edge cases in filtering or data integrity).

#### The Fibonacci Sequence (`1, 2, 3, 5, 8`)

The Fibonacci scale reflects how uncertainty increases rapidly as task size grows. Widening gaps (`3 -> 5 -> 8`) encourage the team to keep User Stories compact or split overly large stories before planning them into a Sprint.

---

### MoSCoW Prioritization Method

The **MoSCoW** method ranks requirements by business value in order to isolate a coherent **MVP (Minimum Viable Product)** for the first Sprint:

- **M — Must have:** Vital features required for MVP launch; without them, the product lacks core functional value.
- **S — Should have:** Important features with high added value, though not blocking for an initial usable release.
- **C — Could have:** Optional enhancements ("nice-to-have") included only if Sprint capacity permits.
- **W — Won't have:** Items deliberately excluded from the current scope to prevent scope creep.

---

### Difference Between DoR and DoD

- **Definition of Ready (DoR) — Entry Gate (Before the Sprint):** Verifies that a User Story is clear, broken down, estimated, and equipped with acceptance criteria before entering *Sprint Planning*.
- **Definition of Done (DoD) — Exit Gate (End of Story / Sprint):** Defines the technical and functional quality standards required to declare a User Story truly finished and shippable.

---

## 2. Concrete Application to the Technical Project: Fashion & Apparel Store

### Estimated & Prioritized Product Backlog (MoSCoW)

| ID | User Story | Business Value | Estimation (Story Points) | MoSCoW Priority | Target |
| :--- | :--- | :--- | :---: | :---: | :--- |
| **US-01** | **As a** store manager, **I want to** create, update, and delete a clothing item (`ClothingItem`) linked to a designer (`Designer`) and a season/style (`Season / Style`) **so that I can** manage the main catalog. | **Very High** — Core catalog and entity relationships. | **5** | **Must have** | Sprint 1 (MVP) |
| **US-02** | **As a** visitor, **I want to** browse the list of clothing items (`ClothingItem`) and filter by season/style (`Season / Style`) or designer (`Designer`) **so that I can** quickly find pieces matching my style. | **High** — Catalog discovery and targeted browsing. | **3** | **Must have** | Sprint 1 (MVP) |
| **US-03** | **As a** catalog administrator, **I want to** manage designers (`Designer`) and seasons/styles (`Season / Style`) (create, edit, view) **so that I can** structure store reference data. | **High** — Relational consistency across the catalog. | **3** | **Must have** | Sprint 1 (MVP) |
| **US-04** | **As a** visitor, **I want to** view the detail page of a clothing item (`ClothingItem`) including its designer (`Designer`) and season/style (`Season / Style`) **so that I can** inspect its full specifications. | **Medium-High** — Detailed item inspection. | **2** | **Should have** | Sprint 1 / Sprint 2 |
| **US-05** | **As a** visitor, **I want to** search for a clothing item (`ClothingItem`) by keyword and sort results by price or newest arrivals **so that I can** save time while browsing. | **Medium** — Enhanced search experience. | **5** | **Could have** | Sprint 2 / Backlog |
| **US-06** | **As a** customer, **I want to** pay for items online securely and track delivery **so that I can** complete a purchase directly on the site. | **Low (V1)** — Payment and delivery excluded from V1 scope. | **8** | **Won't have** | Out of V1 |

---

## 3. Quality Contracts: DoR and DoD

### Definition of Ready (DoR) — Before Starting a User Story

- [ ] The User Story follows the standard format (*As a…, I want to… so that…*) and its business value is validated by the Product Owner.
- [ ] Acceptance criteria and edge cases (required fields, valid `Designer` and `Season / Style` foreign keys) are clearly defined.
- [ ] Effort is estimated in Story Points using the Fibonacci sequence (`1, 2, 3, 5, 8`).
- [ ] The story is small enough to be completed entirely within a single Sprint.
- [ ] Technical dependencies (tables, relationships, routes/controllers, forms, and views) are identified.

### Definition of Done (DoD) — To Validate a Completed User Story

- [ ] Code is clean and structured without unnecessary duplication, with input validation and secure queries.
- [ ] Core features and edge cases (CRUD operations, filtering, entity relationships) are tested with PHPUnit and work without errors.
- [ ] The UI is clear, readable, and responsive on both desktop and mobile screens.
- [ ] No regressions are introduced; code is committed to Git with clear commit messages.
- [ ] The feature is demonstrated and validated against the Product Owner's acceptance criteria.

---

## 4. Mini-Glossary

- **Product Backlog:** A single, prioritized list of all features and tasks needed for the product.
- **Story Points:** A relative estimation unit measuring the complexity, effort, and uncertainty of a User Story.
- **MoSCoW:** A prioritization method grouping requirements into 4 levels (*Must have*, *Should have*, *Could have*, *Won't have*).