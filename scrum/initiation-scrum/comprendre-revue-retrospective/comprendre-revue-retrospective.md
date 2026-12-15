# Workshop — Understanding Sprint Review and Sprint Retrospective

**Reference:** T.351.115 — Agile Scrum Governance  
**Learner:** Omar Mouttalie  
**Reference Technical Project:** Fashion & Apparel Store (Entities: `Designer`, `ClothingItem`, `Season / Style`)

---

## 1. Key Concepts

### Sprint Review

The **Sprint Review** is a live demonstration ceremony held at the end of a Sprint. Its purpose is to inspect the **product increment** (*what was built*):

- The developer demonstrates working, tested features to the **Product Owner** (trainer) rather than showing unfinished code or slides alone.
- The Product Owner checks each completed User Story against its **Acceptance Criteria** and **Definition of Done (DoD)**.
- Based on the demonstration, the Product Owner gives a **Go / No-Go** validation to approve the increment and move forward to the next Sprint, while adjusting the **Product Backlog** if new feedback emerges.

---

### Sprint Retrospective

The **Sprint Retrospective** is a short internal review held immediately after the Sprint Review. Its purpose is to inspect **the process and organization** (*how the team worked*):

- **What went well:** Practices, tools, or workflows that helped deliver the Sprint smoothly.
- **What caused friction or blockers:** Difficulties, delays, or technical bottlenecks encountered during the Sprint.
- **Concrete Improvement Action:** One specific, actionable change to apply in the very next Sprint to work more effectively.

---

### Difference Between Sprint Review and Sprint Retrospective

| Criteria | Sprint Review | Sprint Retrospective |
| :--- | :--- | :--- |
| **Main Focus** | **The Product** (*what* was built) | **The Process** (*how* the work was done) |
| **Participants** | Developer / Scrum Team + Product Owner (Trainer) | Developer / Scrum Team (internal reflection) |
| **Expected Output** | Feedback on features, updated Product Backlog, and **Go / No-Go** decision | **1 concrete improvement action** for the next Sprint |

---

## 2. Concrete Application to the Technical Project: Fashion & Apparel Store

### Example of a Sprint Review Demonstration

At the end of Sprint 1 for the **Fashion & Apparel Store**, the live demonstration to the Product Owner (trainer) covers the completed MVP stories:

1. **Live Catalog Walkthrough:** Open the `/catalog` route in the browser to show the list of `ClothingItem` records displaying each item's name, price, `Designer`, and `Season / Style`.
2. **Interactive Filtering Demo:** Filter items dynamically by selecting a specific `Designer` and a `Season / Style`, then demonstrate the empty-state message when no items match.
3. **Admin CRUD Demo:** Create a new `ClothingItem` linked to an existing `Designer` and `Season / Style` via the admin form and verify it appears immediately in the public catalog.
4. **Automated Quality Proof:** Run `php artisan test` in the terminal to confirm all PHPUnit feature tests pass (`PASS`) before requesting the **Go** validation for Sprint 2.

---

### Example of a Sprint Retrospective & Improvement Action

- **What went well:** Defining the Eloquent relationships (`Designer`, `ClothingItem`, `Season / Style`) and seeders first made building the catalog view and filter queries fast and straightforward.
- **What caused friction:** Writing the PHPUnit filter tests at the very end of the Sprint revealed a missing edge case when invalid filter IDs were passed in the query string, requiring last-minute fixes.
- **Improvement Action for Sprint 2:** Write and run the PHPUnit feature test immediately after implementing each controller method (before moving on to UI styling) so edge cases are caught early.

---

## 3. Mini-Glossary

- **Sprint Review:** End-of-Sprint demonstration of completed, working features to the Product Owner (trainer) for feedback and validation.
- **Go / No-Go:** Validation decision confirming whether the Sprint deliverables meet quality criteria and allow moving to the next Sprint.
- **Sprint Retrospective:** Short end-of-Sprint reflection aimed at identifying strengths, blockers, and one concrete process improvement for the next Sprint.