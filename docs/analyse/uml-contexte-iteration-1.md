# Context Diagram — Blog laureats (Iteration 1)

- **Phase:** Analysis
- **Iteration:** Iteration 1 (Sprint 1)
- **Project:** Blog laureats (`blog-des-laureats`)

```mermaid
usecase-beta
actor Reader("Reader / Learner (Youssef)")
actor Alumni("Alumni Author (Sara)")
actor Moderator("Moderator / Admin (Karim)")
Blog[Blog laureats]
Reader -- Reads published articles -- Blog
Alumni -- Writes and tracks articles -- Blog
Moderator -- Moderates articles and categories -- Blog
