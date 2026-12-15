# Initial Product Backlog — Blog laureats

**Reference:** T.351.117 — Agile Scrum Governance  
**Project:** Blog laureats (`blog-laureats`)  
**Branch:** `sprint0`  
**Author:** Omar Mouttalie  
**Product Owner / Pedagogical Referent:** ES-SARRAJ Fouad  

---

## 1. Backlog Rules, INVEST Criteria, and MoSCoW

### User Story Format and INVEST Criteria

Every User Story follows the standard format:

> **"As a [role], I want to [action] so that [benefit]."**

Each story is shaped around the **INVEST** criteria so it remains clear, manageable, and verifiable:

- **I — Independent:** Can be developed and delivered with minimal coupling to other stories.
- **N — Negotiable:** Details can be refined with the Product Owner before or during implementation.
- **V — Valuable:** Delivers clear value to learners, alumni, or teaching staff.
- **E — Estimable:** Clear enough for the team to size its relative effort.
- **S — Small:** Sized to fit cleanly within a single Sprint.
- **T — Testable:** Has concrete acceptance criteria that can be verified objectively.

### Estimation Scale (Fibonacci Story Points)

Stories are sized relatively using the Fibonacci sequence (**`1, 2, 3, 5, 8`**) based on complexity, effort, and uncertainty rather than fixed hours.

### MoSCoW Prioritization

- **Must Have:** Non-negotiable features required for a working MVP.
- **Should Have:** Important features with high value that are not strictly blocking for initial launch.
- **Could Have:** Desirable enhancements included if Sprint capacity allows.
- **Won't Have:** Items intentionally deferred out of the current release scope.

---

## 2. Project Epics

1. **Reading & Search (*Lecture & Recherche*):** Browsing articles, reading full stories, filtering by category, and searching/filtering dynamically.
2. **Authors & Profiles (*Auteurs & Profils*):** Alumni authentication, profile management, and browsing alumni profiles.
3. **Writing & Moderation (*Rédaction & Modération*):** Drafting/editing articles with tags, managing article statuses (`brouillon`, `en attente`, `publié`, `archivé`), and editorial review.
4. **Administration & API (*Administration & API*):** Managing roles, permissions, categories, and exposing JSON endpoints via Laravel Sanctum.

---

## 3. Initial Product Backlog (Ordered by Priority)

| ID | Epic | User Story | MoSCoW | Story Points |
| :--- | :--- | :--- | :--- | :---: |
| **US-01** | Reading & Search | **As a** visitor or learner, **I want to** read a full published article with its metadata and author details **so that I can** learn from alumni experiences in detail. | **Must Have** | **2** |
| **US-02** | Reading & Search | **As a** visitor or learner, **I want to** see the latest published articles on the home page **so that I can** quickly discover recent stories and updates. | **Must Have** | **3** |
| **US-03** | Reading & Search / Admin & API | **As a** visitor or administrator, **I want to** filter articles by category and manage categories **so that I can** browse topics easily and keep the taxonomy organized. | **Must Have** | **3** |
| **US-04** | Authors & Profiles | **As an** alumnus (*lauréat*), **I want to** log in and edit my profile (cohort, role, bio, links) **so that** readers know who is behind each article. | **Must Have** | **5** |
| **US-05** | Writing & Moderation | **As an** alumnus (*lauréat*), **I want to** write and edit articles with tags **so that I can** share structured stories and technical advice. | **Must Have** | **5** |
| **US-06** | Writing & Moderation | **As an** author or moderator, **I want to** manage an article's status across `brouillon`, `en attente`, `publié`, and `archivé` **so that** editorial publication follows a clear workflow. | **Must Have** | **5** |
| **US-07** | Reading & Search | **As a** visitor or learner, **I want to** search and filter articles without reloading the page **so that I can** find relevant content smoothly. | **Must Have** | **5** |
| **US-08** | Administration & API | **As a** trainer or administrator, **I want to** moderate pending articles and manage user roles and permissions **so that** published content and access rights stay secure and accurate. | **Must Have** | **8** |
| **US-09** | Authors & Profiles | **As a** learner or visitor, **I want to** browse an alumni directory (*annuaire des lauréats*) **so that I can** explore graduates by cohort or specialization. | **Should Have** | **3** |
| **US-10** | Reading & Search | **As a** reader, **I want to** see an estimated reading time on each article **so that I can** choose stories based on the time I have available. | **Should Have** | **1** |
| **US-11** | Administration & API | **As a** developer or client consumer, **I want to** access key blog resources through a Sanctum-authenticated JSON API **so that** external or mobile clients can integrate cleanly. | **Could Have** | **8** |
| **US-12** | Reading & Search | **As a** reader, **I want to** easily share an article link with others **so that I can** recommend useful posts to classmates or colleagues. | **Could Have** | **2** |

---

## 4. Product Owner Validation Notes

- All *Must Have* stories (`US-01` to `US-08`) are ordered to support progressive delivery across upcoming Sprints, aligned with `docs/cadrage/note-cadrage.md`, `docs/produit/vision-produit.md`, and `docs/analyse/personas.md`.
- Any scope additions or reprioritizations will be reviewed with the Product Owner (**ES-SARRAJ Fouad**) during Sprint planning and review ceremonies.