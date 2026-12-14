---
marp: true
theme: default
paginate: true
header: "Solicode N3 - Sprint Review 0: Scoping and Home Page Mockup"
footer: "Supervisor: ESSARRAJ Fouad | Solicode Tangier"
---

<!-- _class: lead -->
# Sprint Review 0: Alumni Blog
### Scoping, User Empathy, and Home Page Mockup

- **Learner:** Solicode Learner
- **Supervisor:** ESSARRAJ Fouad
- **Institution:** Solicode Tangier
- **Field:** Web Development & Agile Project Management
- **Competency:** Scope a digital product and prototype the interface
- **Date:** 2026-12-03

---

# 1. Sprint 0 Goal

- **Timebox:** 10 working days (80 indicative hours).
- **Objectives:**
  - Scope the initial boundaries of the *Alumni Blog*.
  - Understand users through Design Thinking.
  - Prioritize the Product Backlog using MoSCoW.
  - Deliver a validated, responsive HTML/CSS mockup.
- **Sprint 0 Commitment:** 4 priority User Stories (**11 Story Points**).

---

# 2. Product Scope (In / Out-of-Scope)

- **In-Scope (Targeted MVP):**
  - Dynamic home page featuring recent articles and category filters.
  - Detailed article reading view and public alumni profiles.
  - Writing workspace with a validation workflow (*Draft*, *Submitted*, *Published*).
- **Out-of-Scope (Formal Exclusions):**
  - Instant messaging or forums between members.
  - Native mobile app during the initial web sprints.
  - Monetization, ads, or anonymous comments.

---

- **Items surfaced or clarified during discussions, to be reviewed before any scope integration:**
  - Practical content on internship searches, interview preparation, and understanding the job market.
  - A searchable alumni directory with filters, as well as potential visibility for recruiters.
  - Showcase of public portfolios and verification of profiles/content by administration.
- **Status:** These items are complementary needs or leads; they do not replace the initial MVP scope.
  
---

# 3. Validated Tech Stack

- **Backend:** Laravel 13 (PHP 8.2+), MVC architecture + Service layer.
- **Database:** MySQL (Articles, Categories, Users relationships).
- **Frontend / UI:** Tailwind CSS and **Preline UI** library.
- **Client Interactivity:** Alpine.js for filters, menus, and modals.
- **Security:** Laravel Policies / Gates and **Spatie RBAC** roles.
- **Testing:** PHPUnit for unit and feature tests.
- **Mobile:** Kotlin

---

# 4. User Immersion & Empathy Report

- **Field panel:** 9 interviews (6 learners, 1 administrator, 2 instructors).

- **Identified pain points:**
  - Loss of contact after graduation and profiles not updated proactively.
  - Low engagement with already-shared opportunities and lack of coordinated follow-up.
  - Difficulty finding concrete insights into the Moroccan job market and alumni career paths.

---

- **Selected opportunities:**
  - **For learners:** Clean and modern interface, short articles, filters (views, age), alumni profiles, dark mode, and comments.
  - **For instructors:** Stay in touch, track career status, filter by graduation year/company, and coordinate with the Career Center.
  - **For the administrator:** Alumni directory, verified public portfolios, and personal data protection.

- **Point to explore further:** The need goes beyond reading articles; learners are looking for concrete experiences and support with career placement.

---

# 5. Target Personas & Product Vision

- **Youssef (Learner, 21):** Looking for concrete feedback on interviews and internships.

- **Karim (Instructor, 36):** Wants to unite cohorts and ensure technical quality.

- **Aziz (Administrator, 40):** Verifies accounts, reviews portfolios, and protects personal data.

- **Nabil (Recruiter):** Browses public skills and portfolios and filters profiles matching hiring needs.

- **Product Goal:** Provide a sustainable institutional media platform, structured by categories and moderated by the school.


---

# 6. MoSCoW Product Backlog (Sprint 0 Focus)

- **US-01 (Must — 3 SP):** View the list of published articles on the home page.
- **US-02 (Must — 2 SP):** Read a full article along with the author's profile card.
- **US-03 (Must — 3 SP):** Filter articles by thematic category.
- **US-08 (Must — 3 SP):** Have a clear category reference system.
- **Total prototyped:** 11 / 11 Story Points.

---

# 7. UI Kit & User Flow

- **UI Kit (`ui-kit.md`):**
  - Primary color `indigo-600`, neutrals `slate-50 / slate-900`.
  - Semantic badges: Career (`emerald`), Laravel (`amber`), Architecture (`sky`).
  - Contrast ratios compliant with **WCAG AA** (greater than 4.5:1).
- **User Flow (`user-flow.md`):**
  - Hero Landing $\rightarrow$ Search / Filters $\rightarrow$ Article Grid $\rightarrow$ Quick-Read Modal.

---

# 8. Live Mockup Demonstration

- **Executable file:** `docs/conception/maquettes/index.html`.
- **Scenarios demonstrated live:**
  1. Loading the Hero Section and the 4 impact metrics.
  2. Instant category filtering with Alpine.js and resetting via "All".
  3. Live text search across article cards.
  4. Opening and closing the full-reading modal.
  5. Mobile responsive layout (375px) and hamburger menu.

---

# 9. Usability Testing & DoD Audit

- **User testing (4 participants):**
  - 4/4 understood the home page in under 5 seconds.
  - 4/4 filtered, searched, and opened a modal without friction.
  - 4/4 validated readability on a 375px mobile screen.
- **Definition of Done Audit:** **6 / 6 criteria met** (standalone HTML/CSS, responsive, zero JS errors, WCAG AA, UI Kit/User Flow sync, PO approval).

---

<!-- _class: lead -->
# 10. Go / No-Go Decision & Heading into Sprint 1

- **Team decision:** **GO!** (11 / 11 Story Points accepted).
- **Action items from Retrospective 0:**
  - Maintain a strict 2-layer architecture (Controller $\rightarrow$ Service).
  - Write Laravel feature tests for every new route right away.
  - Make clear, atomic commits on the sprint branch.
- **Methodological actions decided after the Sprint Review:**
  - Prepare concrete usage scenarios for upcoming user tests.
  - Prioritize open-ended questions instead of simply asking if users like the interface.
  - Observe real behaviors and friction points, then adjust the backlog based on the feedback gathered.
