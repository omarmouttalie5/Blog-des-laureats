# Workshop Technical Sheet — Planning, Breaking Down, and Executing a Development Sprint


**Technical Project:** Fashion & Apparel Store (Entities: `Designer`, `ClothingItem`, `Season / Style`)
**Author:** Omar Mouttalie

---

## 1. Core Concepts (Summary)

### Role of the Sprint Goal
The **Sprint Goal** is a short, clear, value-driven objective for the Sprint. It gives the team a shared north star, keeps everyone focused on delivering a coherent increment rather than disconnected tasks, and guides day-to-day decisions when priorities or technical surprises appear.

### Golden Rule of Micro-Task Breakdown (1 to 3 Hours)
At the start of the Sprint, the team takes selected User Stories from the Product Backlog into the **Sprint Backlog** and breaks each story down into **2 to 4 small technical micro-tasks (1 to 3 hours each)**. Keeping micro-tasks short makes daily progress concrete, surfaces technical assumptions early, and prevents work from stalling silently in mid-flight.

### Kanban Board & Work-In-Progress (WIP) Limits
A **Kanban board** provides visual management of task flow across columns (for example: *To Do*, *In Progress*, *Review / Testing*, *Done*). **WIP (Work-In-Progress) limits** restrict the maximum number of active items in a column—especially *In Progress*—so the team finishes started work, spots bottlenecks immediately, and avoids costly context switching.

### The 15-Minute Daily Scrum Protocol
The **Daily Scrum** is a focused 15-minute daily check-in used by the development team to synchronize work toward the Sprint Goal and resolve impediments fast. Each member covers three questions:
1. **Yesterday:** What did I complete toward achieving the Sprint Goal?
2. **Today:** What will I focus on today toward achieving the Sprint Goal?
3. **Blockers:** What obstacles or dependencies are blocking or slowing down progress?

---

## 2. Sprint Plan & Execution — Fashion & Apparel Store

### Sprint 1 Goal
> **Sprint Goal:** Deliver a working catalog MVP where a store manager can maintain `ClothingItem` records linked to `Designer` and `Season / Style` reference data, and visitors can browse and filter items by season/style or designer.

### Sprint Backlog & Micro-Task Breakdown (1–3 Hours Each)

| Story ID | User Story (Sprint 1 Selection) | Micro-Task | Est. Hours |
| :--- | :--- | :--- | :---: |
| **US-01** | **As a** store manager, **I want to** create, update, and delete a `ClothingItem` linked to a `Designer` and `Season / Style` **so that I can** manage the main catalog. | **T1.1:** Design schema & relationships (`ClothingItem` <-> `Designer`, `Season / Style`) | 2h |
| | | **T1.2:** Build create/edit forms with validation & foreign-key checks | 3h |
| | | **T1.3:** Implement update, delete, and CRUD verification tests | 2h |
| **US-02** | **As a** visitor or shopper, **I want to** browse `ClothingItem` records and filter by `Season / Style` or `Designer` **so that I can** quickly find relevant items. | **T2.1:** Build catalog index query & filter logic (`Season / Style`, `Designer`) | 2h |
| | | **T2.2:** Create responsive catalog grid & filter controls UI | 2h |
| | | **T2.3:** Test combined filters and empty-state results | 1.5h |
| **US-03** | **As a** catalog administrator, **I want to** manage `Designer` and `Season / Style` records **so that I can** keep reference data structured and accurate. | **T3.1:** Create `Designer` and `Season / Style` CRUD controllers & routes | 2.5h |
| | | **T3.2:** Build admin management views & test reference deletion rules | 2h |

### Kanban Flow & WIP Limits

| Column | WIP Limit | Purpose & Flow Rule |
| :--- | :---: | :--- |
| **To Do** | — | Ready micro-tasks ordered by priority for the current Sprint. |
| **In Progress** | **Max 2** | Active tasks currently being coded (1–3h each). Pull a new task only when capacity opens. |
| **Review / Testing** | **Max 2** | Tasks awaiting validation, edge-case checks, or UI/logic review before closing. |
| **Done** | — | Verified tasks meeting the Definition of Done and advancing the Sprint Goal. |

### Simulated Daily Scrum & Blocker Resolution

* **Context:** Mid-Sprint 1 Daily Scrum (12 minutes) on the *Fashion & Apparel Store* catalog MVP.
* **Update:**
  * *Yesterday:* Finished `T1.1` (schema and relationships for `ClothingItem`, `Designer`, and `Season / Style`) and started `T2.1` (filtering by `Season / Style` and `Designer`).
  * *Today:* Complete `T2.1` and start `T2.2` (responsive catalog UI).
  * *Blocker identified:* Filtering by both `Season / Style` and `Designer` at the same time returns inconsistent results when one filter parameter is empty or combined with an inactive record.
* **Resolution:** Pair for 30 minutes right after the Daily Scrum to isolate the query condition logic, write a test case for single vs. combined filters, and keep *In Progress* within the WIP limit of `2`.