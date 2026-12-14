# Workshop — Discovering Product Vision and User Stories

**Reference:** T.351.112 — Agile Scrum Governance  
**Learner:** Omar Mouttalie  
**Reference Technical Project:** Fashion & Apparel Store (`Designer`, `ClothingItem`, `Season / Style`)

---

## 1. Key Concepts

### Point of View (POV)

The **Point of View (POV)** is a concise statement that clearly defines a user's need before thinking about technical solutions. It answers three questions: **who** the target user is, **what** they need, and **why** (what problem is being solved).

**Standard Template:**

> "[Target user] needs [need] in order to [benefit / solved problem]."

---

### Product Goal (Product Vision)

The **Product Goal** describes the main, overarching objective of the product. It serves as the long-term direction that gives meaning to the entire project and guides the team's decisions in every Sprint.

---

### User Story Format and INVEST Criteria

A **User Story** describes a feature from the end user's perspective, written in plain, everyday language without technical jargon.

**Standard Format:**

> "As a [user role], I want to [desired action] so that [expected benefit]."

To be well-written, a User Story must follow the **6 INVEST criteria**:

- **I — Independent:** Can be developed and delivered without heavy dependencies on another User Story.
- **N — Negotiable:** Remains open to discussion with the Product Owner to refine details.
- **V — Valuable:** Delivers clear, tangible value to the end user or project.
- **E — Estimable:** Is clear enough for the team to estimate the required effort.
- **S — Small:** Can be completed entirely within a single Sprint.
- **T — Testable:** Has specific conditions that allow objectively verifying whether it works.

---

### Acceptance Criteria

**Acceptance criteria** are a clear, verifiable list of conditions specifying what a feature must do to be considered complete (*Done*). They serve as the foundation for validation tests.

---

## 2. Concrete Application to the Technical Project

**Technical Project:** Fashion & Apparel Store (3 main entities: `Designer`, `ClothingItem`, `Season / Style`)

### Point of View (POV)

> "A fashion-conscious visitor needs a catalog organized by designer (`Designer`) and by season or style (`Season / Style`) in order to easily discover and filter clothing items (`ClothingItem`) that match their preferences."

### Product Goal (Product Vision)

> "Design and build a clear, structured online Fashion & Apparel Store allowing visitors to explore collections by designer (`Designer`) and by season/style (`Season / Style`), while enabling the administrator to efficiently manage the clothing catalog (`ClothingItem`)."

---

### User Stories and Acceptance Criteria

#### US-01 — Browse and filter clothing items by designer and season/style

**Statement:**

> "As a visitor, I want to browse the list of clothing items (`ClothingItem`) and filter them by designer (`Designer`) or by season/style (`Season / Style`) so that I can quickly find pieces that match my personal style."

**Acceptance Criteria:**

- The catalog page displays each item (`ClothingItem`) along with its name, price, designer (`Designer`), and season/style (`Season / Style`).
- The visitor can filter items by a specific designer (`Designer`) or a specific season/style (`Season / Style`).
- If no items match the selected filter, a clear message is displayed on screen.

---

#### US-02 — Add and manage a clothing item in the catalog

**Statement:**

> "As a store administrator, I want to create a clothing item (`ClothingItem`) and associate it with a designer (`Designer`) and a season/style (`Season / Style`) so that I can keep the fashion catalog up to date."

**Acceptance Criteria:**

- The creation form allows entering the details of a `ClothingItem` and selecting an existing `Designer` and `Season / Style`.
- Required fields are validated before saving to the database.
- Once saved, the new item immediately appears in the public catalog and is verified by a PHPUnit test.

---

## 3. Mini-Glossary

- **POV (Point of View):** A short sentence summarizing the target user, their need, and the desired benefit.
- **Product Goal:** The primary objective defining the overall target of the product.
- **User Story:** A simple description of a user requirement written as *"As a…, I want to… so that…"*