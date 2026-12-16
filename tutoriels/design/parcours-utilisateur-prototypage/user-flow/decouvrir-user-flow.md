# Workshop — Understanding User Flows

**Reference:** T.311.121 — Framing Requirements with Design Thinking  
**Learner:** Omar Mouttalie  
**Branch:** `sprint0`  
**Reference Technical Project:** Fashion & Apparel Store (Entities: `Designer`, `ClothingItem`, `Season / Style`)

---

## 1. Main User Scenario

A visitor arrives on the **Fashion & Apparel Store** home page to browse available clothing items (`ClothingItem`):

1. **Entry Point:** The visitor opens the home/catalog page showing featured outfits.
2. **Action (Filter / Search):** The visitor selects a `Designer` and/or a `Season / Style` filter (or enters a keyword).
3. **Decision (`{Items found?}`):**
   - **Yes:** Matching `ClothingItem` cards are displayed; the visitor clicks one to view its full details (price, designer, season/style, description).
   - **No:** An **Empty State** message appears (*"No clothing items match your filters"*) with a button to reset filters and return to the full catalog.

---

## 2. User Flow Diagram (Mermaid)

```mermaid
flowchart TD
    A[Visitor arrives on Home / Catalog Page] --> B[Browse featured ClothingItems]
    B --> C{Apply Designer or Season / Style filter?}
    C -->|No| D[Click a ClothingItem card]
    C -->|Yes| E[Filter catalog by Designer / Season / Style]
    E --> F{Matching items found?}
    F -->|Yes| G[Display filtered ClothingItem list]
    G --> D
    F -->|No| H[Show Empty State: No items found]
    H --> I[Click Reset Filters button]
    I --> B
    D --> J[View ClothingItem Detail Page]