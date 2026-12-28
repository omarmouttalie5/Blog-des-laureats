# Use Case Diagram — Sprint 1 Scope (Iteration 1)

- **Phase:** Analysis
- **Iteration:** Iteration 1 (Sprint 1)
- **Story:** US-01 — Read an Article
- **Project:** Blog laureats (`blog-des-laureats`)

```mermaid
usecase-beta
actor Reader("Reader / Learner (Youssef)")
systemBoundary "Scope: Sprint 1"
    UC1_1("UC1.1: Browse published articles list")
    UC1_2("UC1.2: Read full published article")
end
Reader -- UC1_1
Reader -- UC1_2
UC1_2 ..> : extend UC1_1
