# Sprint 0 Planning & Tracking — Blog laureats

**Reference:** T.351.118 — Agile Scrum Governance  
**Project:** Blog laureats (`blog-laureats`)  
**Sprint:** Sprint 0 — Framing, Home Page Mockup & Technical Setup  
**Branch:** `sprint0`  
**Developer:** Omar Mouttalie  
**Product Owner / Pedagogical Referent:** ES-SARRAJ Fouad  

---

## 1. General Information & Sprint 0 Goal

### Sprint 0 Goal

> "Prepare the project workspace and documentation on Git, define the Product Vision and initial Product Backlog, design the UI Kit and home page mockup for **Blog laureats**, and set up a working Laravel + MySQL + PHPUnit environment validated by a passing automated test on `/hello`."

---

## 2. Planned Work (Sprint 0 Backlog)

### Block 1 — Project Preparation & Workspace Setup
- **S0-01:** Initialize the Git repository, branch structure (`sprint0`), and project documentation folders (`docs/`, `scrum/`, `sprints/`, `maquettes/`, `src/`).
- **S0-02:** Write the scoping note (`docs/cadrage/note-cadrage.md`) defining project objectives, target audience, and In-Scope / Out-of-Scope boundaries.
- **S0-03:** Document the technical stack (`docs/technique/stack-technique.md`) explaining the role of Laravel, MySQL, Tailwind CSS, Preline UI, Alpine.js, PHPUnit, and Git.

### Block 2 — Agile Governance & User Research
- **S0-04:** Formalize the Product Vision (`docs/produit/vision-produit.md`) with the Product Owner (POV, Product Goal, pillars, and measurable V1 targets).
- **S0-05:** Build the initial Product Backlog (`scrum/product-backlog.md`) grouped into 4 Epics with INVEST User Stories (`US-01` to `US-12`), Fibonacci Story Points, and MoSCoW prioritization.
- **S0-06:** Create the Empathy Map (`docs/analyse/carte-empathie.md`) and User Personas (`docs/analyse/personas.md`) representing learners, graduated alumni, and teaching staff.

### Block 3 — User Flow & Home Page Mockup
- **S0-07:** Design the home page User Flow (`docs/design/user-flow-accueil.md`) mapping visitor and learner navigation paths.
- **S0-08:** Define the UI Kit (`maquettes/ui-kit.html`) using Tailwind CSS and Preline UI (color palette, typography, buttons, cards, badges).
- **S0-09:** Build the static responsive home page mockup (`maquettes/accueil.html`) showcasing featured articles, category filters, and alumni highlights.

### Block 4 — Technical Environment Setup (Laravel, MySQL & PHPUnit)
- **S0-10:** Install Laravel in `src/` and configure the MySQL database connection in `.env`.
- **S0-11:** Create the `/hello` route and Blade view confirming the application runs cleanly in the browser.
- **S0-12:** Configure PHPUnit and write/execute `HelloWorldTest` to verify the `/hello` route returns HTTP `200` with expected content.

---

## 3. Sprint 0 Validation Criteria (Definition of Done)

Sprint 0 is considered **Done** when all of the following criteria are met and reviewed with the Product Owner (**ES-SARRAJ Fouad**):

- [ ] All framing, Agile, user research, and design documents are saved in their expected repository paths (`docs/`, `scrum/`, `sprints/`).
- [ ] The UI Kit and responsive home page mockup (`maquettes/accueil.html`) render cleanly on desktop and mobile screens.
- [ ] Laravel is installed and connected to MySQL without configuration errors.
- [ ] The `/hello` route displays properly in the browser and `php artisan test` passes (`HelloWorldTest` green).
- [ ] All Sprint 0 deliverables are cleanly committed and pushed to the `sprint0` branch with clear commit messages.
- [ ] The Sprint 0 deliverables are presented and validated (Go) by the Product Owner.
