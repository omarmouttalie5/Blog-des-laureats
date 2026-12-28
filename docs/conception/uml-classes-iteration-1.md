# Static Class Diagram — Blog laureats (Iteration 1)

- **Phase:** Design (Static View)
- **Iteration:** Iteration 1 (Sprint 1)
- **Project:** Blog laureats (`blog-des-laureats`)
- **Based on:** `docs/analyse/uml-cas-sprint-1-iteration-1.md` (`UC1.1`, `UC1.2`)

```mermaid
classDiagram
    class Article {
        +int id
        +string title
        +string slug
        +text excerpt
        +longText content
        +string author_name
        +int reading_time
        +boolean is_published
        +datetime published_at
    }
