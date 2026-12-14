# Sprint 0 Presentation — Critical Review

## 1. Main Problems

| Priority | Problem | Reasonable Fix |
|---|---|---|
| Critical | It calls the work a **Sprint 0 Review**, although the repository currently lists only **Sprint 1** as active in [sprints/sprints.md](sprints/sprints.md). | Rename it to **Initial Project Framing** unless a formal Sprint 0 is approved. |
| Critical | It presents 10 interviews, 4/4 usability tests, 6/6 DoD criteria, PO approval, and a GO decision as completed facts. | Only present results that have evidence. Otherwise mark them as planned or pending validation. |
| Critical | It references missing files: `docs/conception/maquettes/index.html`, `ui-kit.md`, and `user-flow.md`. | Create these files or remove the references. |
| Critical | It assigns US-01, US-02, US-03, and US-08, plus 11 Story Points, to this project. | Create a real, project-specific backlog with acceptance criteria and confirmed estimates. |
| Critical | The live mockup is presented as executable, but no mockup or source code exists in [docs/conception/](docs/conception/) or [src/](src/). | Create the mockup or clearly present it as a future demonstration. |
| High | It claims WCAG AA compliance, 375 px responsiveness, and zero JavaScript errors without test evidence. | Perform and document accessibility, responsive, and browser tests before making these claims. |
| High | It proposes Laravel 13, PHP 8.2+, Spatie RBAC, and a Service layer as already validated decisions. | Verify versions and dependencies in `composer.json` and distinguish approved decisions from future proposals. |
| High | It describes a sprint roadmap that differs from the official Sprint 1 objective in [sprints/sprints.md](sprints/sprints.md). | Align the next steps with the official Sprint 1 scope: repository setup, framing, diagrams, issues, architecture, and article detail page. |
| Medium | Draft, submitted, and published states are mentioned without rules or acceptance criteria. | Define the states, allowed transitions, and responsible roles. |
| Medium | Personas include specific ages and detailed preferences without an interview report or supporting data. | Mark unverified details as hypotheses or provide real interview findings. |
| Medium | Some terminology and roadmap actions appear copied from a generic Laravel or fashion-store workshop. | Rewrite the presentation specifically for the Alumni Blog and remove unrelated examples. |

## 2. Unsupported or Unclear Claims

The following should be removed or corrected:

- `10 interviews`
- `4/4 participants understood the page in five seconds`
- `4/4 completed filtering, search, and modal tasks`
- `375 px mobile validation`
- `Zero JavaScript errors`
- `WCAG AA compliant`
- `GO — 11/11 Story Points accepted`
- `US-08 — clear category system`

Use cautious wording until evidence exists:

- `Planned usability test`
- `To be measured`
- `Subject to PO validation`
- `Proposed estimate`
- `To be tested`

## 3. Evidence to Add

- The real Product Backlog with acceptance criteria.
- Interview guide or interview summary.
- Usability-test protocol and results.
- Screenshots or a working prototype.
- Contrast and accessibility audit.
- Mobile test results.
- PO approval record.
- Verified technology versions.

## 4. Recommended Presentation Structure

```md
# Initial Framing — Alumni Blog

1. Problem and project context
2. Validated scope
3. Assumptions and open questions
4. Interview findings and personas
5. Product vision and backlog
6. Validated technology choices
7. Prototype or mockup
8. Usability-test results
9. Risks and decisions
10. Next step: approved Sprint 1
```

## 5. Immediate Corrections

- Replace the Sprint 0 Review format with **Initial Project Framing**.
- Remove fictional or unsupported metrics.
- Replace missing file references.
- Replace the 11-point backlog with a validated Product Backlog.
- Add evidence before announcing a GO decision.
- Use English consistently.
- Align the roadmap with the actual [Sprint 1 scope](sprints/sprints.md).
