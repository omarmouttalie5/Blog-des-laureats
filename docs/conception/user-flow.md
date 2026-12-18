# Homepage User Flow — Blog laureats

**Reference:** T.311.123 — Créer le User Flow de la page d’accueil du Blog  
**Project:** Blog laureats (`blog-des-laureats`)  
**Branch:** `sprint0`  
**Author:** Omar Mouttalie  

---

## 1. Actors & Goals on the Homepage (`/`)

| Actor | Role | Primary Goal on `/` |
| :--- | :--- | :--- |
| **Youssef** | Learner (21) | Quickly find concrete alumni feedback on interviews, internships, and career paths by filtering by category or searching keywords. |
| **Sara** | Alumni Developer (24) | Verify her published articles, check how her public profile appears, or click *Espace Lauréat* (`/login`) to manage/write content. |
| **Visitor** | Prospective student / recruiter | Discover Solicode Tangier, understand the platform's purpose in seconds, and read alumni success stories without needing an account. |

---

## 2. Mermaid Diagram (`flowchart TD`)

```mermaid
flowchart TD
    Start(["User arrives on Homepage (/)"]) --> Navbar["Navbar: Logo, Categories, Search, 'Espace Lauréat' (/login)"]
    Navbar --> Hero["Hero Section: Value proposition & impact indicators"]

    Hero --> Choice{"User Action"}

    %% Authentication branch
    Choice -->|"Clicks 'Espace Lauréat'"| Login["Navigate to /login"]
    Login --> AuthCheck{"Valid Credentials?"}
    AuthCheck -->|"Yes"| Dashboard["Redirect to Alumni Dashboard"]
    AuthCheck -->|"No"| LoginError["Show inline error message"] --> Login

    %% Browsing & Filtering branch
    Choice -->|"Scrolls or selects category / types keyword"| Filter["Apply Category Filter or Live Search (Alpine.js)"]
    Filter --> MatchCheck{"Any matching articles?"}

    %% Empty State
    MatchCheck -->|"No (0 results)"| EmptyState["Display Empty State: 'No articles found' + 'Reset filters' button"]
    EmptyState -->|"Clicks 'Reset filters'"| Reset["Reset to 'All' articles"] --> Grid

    %% Article Grid
    MatchCheck -->|"Yes (>= 1 result)"| Grid["Article Grid: Responsive cards (Title, Excerpt, Category badge, Author)"]
    Grid --> Paginate{"More than 1 page?"}
    Paginate -->|"Yes"| PageNav["Pagination controls (Previous / Next)"] --> Grid
    Paginate -->|"No"| CardAction{"Clicks an article card?"}
    Grid --> CardAction

    %% Reading & Profile flow
    CardAction -->|"Clicks Article Card"| Modal["Quick-Read Modal: Full article content, metadata & close button"]
    CardAction -->|"Clicks Author Name / Avatar"| Profile["Alumni Profile View: Bio, Cohort, LinkedIn / GitHub links"]
    Modal -->|"Clicks Author link"| Profile
    Modal -->|"Clicks Close / Esc"| Grid
    Profile -->|"Clicks Back to Home"| Grid