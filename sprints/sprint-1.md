# Sprint 1 Plan — Blog laureats

**Reference:** T.352.131 — Plan Sprint 1, Break Down US-01, and Publish GitHub Issues  
**Project:** Blog laureats (`blog-des-laureats`)  
**Guidance Level:** Discover (Imitate)  
**Target Story:** US-01 — Read an Article (Epic 1, 2 pts)  

## Sprint Goal
Deliver an end-to-end, database-backed reading experience for published alumni articles in Laravel 13 (`src/`), organized with MVC + Service layer, styled with Tailwind CSS, and verified with PHPUnit.

## Acceptance Criteria (US-01)
- A visitor can view the homepage listing published articles and open a full article detail view.
- Each article displays title, category, author/cohort metadata, publication date, and full body text.
- Missing or unpublished article IDs/slugs return a clean HTTP 404 response.
- Automated PHPUnit tests cover `ArticleService` and article reading routes against `blog_laureats_test`.

## Task Breakdown, GitHub Issues & Commit Messages

| Issue | Track | Task Title | Planned Commit Message |
| :--- | :--- | :--- | :--- |
| `#1` | Design | Document MVC + Service ADR-01 and Sprint 1 UML diagrams (`US-01`) | `docs: add ADR-01 and Sprint 1 UML diagrams for US-01 (Closes #1)` |
| `#2` | Database | Create `articles` migration, `Article` model, factory, and seeder (`US-01`) | `feat: add articles migration, model, factory, and seeder (Closes #2)` |
| `#3` | Back-end | Implement `ArticleService`, `HomeController`, `ArticleController`, and routes (`US-01`) | `feat: add ArticleService and article reading routes (Closes #3)` |
| `#4` | Front-end | Build Blade master layout, homepage list, article detail view, and 404 page (`US-01`) | `feat: add Blade views and pagination for US-01 (Closes #4)` |
| `#5` | Tests | Add PHPUnit unit (`ArticleServiceTest`) and feature (`ArticleConsultationTest`) tests (`US-01`) | `test: add unit and feature tests for US-01 (Closes #5)` |
| `#6` | Closure | Verify DoD report, run Sprint 1 Review demo, and record Retrospective 1 (`US-01`) | `docs: add Sprint 1 DoD report and retrospective notes (Closes #6)` |

## Definition of Done (DoD)
- Code lives under `src/` following MVC + Service separation with no raw queries in Blade views.
- Migrations run cleanly on both `blog_laureats` and `blog_laureats_test`.
- `php artisan test` passes 100% using `.env.testing`.
- Responsive layout checked on mobile and desktop with no broken links or console errors.
- All Sprint 1 Issues are closed via `Closes #X` commits and documented for Sprint Review 1.
