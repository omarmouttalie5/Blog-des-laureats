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
    font-size: 2.2em;
    margin-bottom: 0.3em;
  }
  h2 {
  
    color: #be95c4;
    font-size: 1.55em;
    border-bottom: 2px solid rgba(190, 149, 196, 0.35);
    padding-bottom: 8px;
    margin-bottom: 20px;
  }
  table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.74em;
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
    padding: 9px 12px;
    text-align: left;
  }
  table td {
    background-color: transparent !important;
    color: #f4f1ff !important;
    border: 1px solid rgba(200, 182, 255, 0.25) !important;
    padding: 8px 12px;
    text-align: left;
  }
  code {
    background-color: rgba(200, 182, 255, 0.18) !important;
    color: #e2d6ff !important;
    padding: 2px 6px;
    border-radius: 4px;
    font-size: 0.92em;
  }
  strong {
    color: #c8b6ff;
  }
  .cols {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 28px;
  }
  .card {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(200, 182, 255, 0.22);
    border-radius: 12px;
    padding: 18px 22px;
  }
---

# Creating, Estimating, and Ordering the Product Backlog
### Agile Scrum Governance
**Technical Project:** Fashion & Apparel Store (`Designer`, `ClothingItem`, `Season / Style`)

---

## 1. Product Backlog & Story Points (Fibonacci)

* **Product Backlog:** Single, living, ordered list of requirements owned and prioritized by the **Product Owner**.
* **Story Points vs. Hours:** Measures **relative effort** (complexity + volume + uncertainty), never an hourly stopwatch.
* **Fibonacci Sequence (`1, 2, 3, 5, 8`):** Captures growing uncertainty on larger tasks and encourages splitting oversized stories.

---

## 2. MoSCoW Prioritization & DoR / DoD

<div class="cols">
  <div class="card">
    <h3>MoSCoW (Sprint 1 MVP)</h3>
    <ul>
      <li><strong>Must:</strong> Essential for MVP launch</li>
      <li><strong>Should:</strong> High value, not immediately blocking</li>
      <li><strong>Could:</strong> Enhancement if Sprint capacity allows</li>
      <li><strong>Won't:</strong> Excluded from V1 (prevents scope creep)</li>
    </ul>
  </div>
  <div class="card">
    <h3>DoR vs. DoD</h3>
    <ul>
      <li><strong>DoR (Entry):</strong> Story is clear, testable, and estimated before the Sprint.</li>
      <li><strong>DoD (Exit):</strong> Clean code, verified tests, responsive UI, and review complete before "Done".</li>
    </ul>
  </div>
</div>

---

## 3. Backlog — Fashion & Apparel Store

| ID | User Story (Summary) | Business Value | Points | MoSCoW |
| :--- | :--- | :--- | :---: | :---: |
| **US-01** | CRUD `ClothingItem` linked to `Designer` & `Season / Style` | Very High (core catalog) | **5** | **Must** |
| **US-02** | List & filter `ClothingItem` by `Season / Style` / `Designer` | High (catalog browsing) | **3** | **Must** |
| **US-03** | Manage `Designer` and `Season / Style` reference records | High (data integrity) | **3** | **Must** |
| **US-04 / US-05** | Item detail view (`2 pts`, **Should**) / Search & sort (`5 pts`, **Could**) | Medium to High | **2 / 5** | **Should / Could** |
| **US-06** | Online checkout and delivery tracking | Out of V1 | **8** | **Won't** |

---

## 4. DoR & DoD Contracts — Fashion & Apparel Store

<div class="cols">
  <div class="card">
    <h3>Definition of Ready (DoR)</h3>
    <ul>
      <li>Complete <em>As a / I want to / So that</em> format</li>
      <li>Clear acceptance criteria & entity relationships</li>
      <li>Estimated in Story Points (Fibonacci)</li>
      <li>Fits within one Sprint, dependencies identified</li>
    </ul>
  </div>
  <div class="card">
    <h3>Definition of Done (DoD)</h3>
    <ul>
      <li>Clean, validated, and secure code</li>
      <li>CRUD, filters, and edge cases tested</li>
      <li>Responsive display on desktop & mobile</li>
      <li>Clean Git commit/merge & PO validation</li>
    </ul>
  </div>
</div>