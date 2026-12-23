# ADR-01: MVC + Service Layer for Article Consultation

- **Status:** Accepted
- **Date:** 2026-12-23
- **Project:** Blog laureats (`blog-des-laureats`)
- **Context Story:** Sprint 1 — US-01 (Read an Article)

## Context
During Sprint 1 (`US-01`), readers need to browse published alumni articles and open individual article pages. Putting database queries, publication filtering, reading-time calculations, and existence/draft checks directly inside Laravel controllers would make controllers heavy, harder to reuse, and harder to test in isolation.

## Decision
Adopt **MVC + Service Layer** for article consultation, introducing a dedicated Service layer between Controllers and Eloquent Models while keeping controllers thin.

```mermaid
flowchart LR
    USER["Reader / Browser"] --> CTRL["Controller (HTTP & Presentation)"]
    CTRL --> SVC["Service Layer (Business Rules)"]
    SVC --> MODEL["Model (Data Access)"]
    MODEL --> DB[("Database")]
    CTRL --> VIEW["Blade View (HTML Rendering)"]
