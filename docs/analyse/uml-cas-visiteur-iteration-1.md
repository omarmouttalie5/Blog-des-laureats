# Use Case Diagram — Reader (Iteration 1)

- **Phase:** Analysis
- **Iteration:** Iteration 1 (Sprint 1)
- **Actor:** Reader / Learner (Youssef)
- **Project:** Blog laureats (`blog-des-laureats`)

```mermaid
usecase-beta
actor Reader("Reader / Learner (Youssef)")
systemBoundary "Use Cases: Reader (Iteration 1)"
    UC1_1("UC1.1: Browse published articles list")
    UC1_2("UC1.2: Read full published article")
end
Reader -- UC1_1
Reader -- UC1_2
UC1_2 ..> : extend UC1_1
