---
marp: true
theme: default
paginate: true
size: 16:9
style: |
  section {
    background: linear-gradient(135deg, #0b0914 0%, #1b1430 60%, #2a1b47 100%);
    color: #f4f1ff;
    font-family: 'Segoe UI', Arial, sans-serif;
    padding: 48px 60px;
  }
  h1 {
    color: #c8b6ff;
    font-size: 2.15em;
    margin-bottom: 0.25em;
  }
  h2 {
    color: #be95c4;
    font-size: 1.5em;
    border-bottom: 2px solid rgba(190, 149, 196, 0.35);
    padding-bottom: 8px;
    margin-bottom: 18px;
  }
  table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.72em;
    background-color: #161128 !important;
    color: #f4f1ff !important;
  }
  table tr,
  table tbody tr:nth-child(odd),
  table tbody tr:nth-child(even) {
    background-color: #161128 !important;
  }
  table tbody tr:nth-child(even) {
    background-color: #1f1838 !important;
  }
  table th {
    background-color: #4b3d73 !important;
    color: #ffffff !important;
    border: 1px solid rgba(200, 182, 255, 0.35) !important;
    padding: 8px 10px;
    text-align: left;
  }
  table td {
    background-color: transparent !important;
    color: #f4f1ff !important;
    border: 1px solid rgba(200, 182, 255, 0.25) !important;
    padding: 7px 10px;
    text-align: left;
  }
  code {
    background-color: rgba(200, 182, 255, 0.18) !important;
    color: #e2d6ff !important;
    padding: 2px 6px;
    border-radius: 4px;
    font-size: 0.9em;
  }
  strong {
    color: #c8b6ff;
  }
  .cols {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 26px;
  }
  .card {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(200, 182, 255, 0.22);
    border-radius: 12px;
    padding: 16px 20px;
  }
  .goal-box {
    background: rgba(94, 84, 142, 0.28);
    border-left: 4px solid #c8b6ff;
    border-radius: 8px;
    padding: 14px 18px;
    margin-bottom: 16px;
  }
---

# Planning, Breaking Down & Executing a Sprint
### Workshop T.351.114 — Agile Scrum Governance
**Technical Project:** Fashion & Apparel Store (`Designer`, `ClothingItem`, `Season / Style`)

---

## 1. Sprint Goal, Micro-Tasks & Kanban WIP

* **Sprint Goal:** Clear, value-focused objective aligning the team on what the Sprint must achieve.
* **Micro-Task Rule (1–3h):** Break each User Story into **2 to 4 short technical tasks** for daily visibility and lower risk.
* **Kanban & WIP Limits:** Visual flow columns with **WIP limits** cap active work so items finish instead of piling up.

---

## 2. Sprint 1 Goal & Micro-Tasks — Fashion & Apparel Store

<div class="goal-box">
  <strong>Sprint 1 Goal:</strong> Deliver a working catalog MVP with CRUD on <code>ClothingItem</code>, <code>Designer</code>, and <code>Season / Style</code>, plus filtering by season/style or designer.
</div>

| Story | Micro-Task (1–3h each) | Est. |
| :--- | :--- | :---: |
| **US-01** | Schema & relations (`ClothingItem` / `Designer` / `Season / Style`) + Form/validation + CRUD & tests | `2h / 3h / 2h` |
| **US-02** | Filter query (`Season / Style` & `Designer`) + Catalog UI + Filter & empty-state tests | `2h / 2h / 1.5h` |
| **US-03** | `Designer` & `Season / Style` routes/controllers + Admin views & reference rules | `2.5h / 2h` |

---

## 3. Kanban Board & Daily Scrum (15 Min)

<div class="cols">
  <div class="card">
    <h3>Kanban Flow & WIP Limits</h3>
    <ul>
      <li><strong>To Do:</strong> Prioritized 1–3h tasks</li>
      <li><strong>In Progress (WIP: 2):</strong> Active coding only</li>
      <li><strong>Review / Testing (WIP: 2):</strong> Checks & validation</li>
      <li><strong>Done:</strong> Meets DoD & Sprint Goal</li>
    </ul>
  </div>
  <div class="card">
    <h3>Daily Scrum (3 Questions)</h3>
    <ul>
      <li><strong>Yesterday:</strong> Completed schema &amp; started filter query</li>
      <li><strong>Today:</strong> Finish filter query &amp; start catalog UI</li>
      <li><strong>Blocker:</strong> Combined filter edge case -> 30-min pairing &amp; test fixes it</li>
    </ul>
  </div>
</div>