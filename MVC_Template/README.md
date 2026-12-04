# Domain Manager — MVC Slides

This project manages domains. It supports two actions:

- **CREATE:** add a domain.
- **READ:** show all domains.

There are no Update or Delete actions.

---

## Slide 1 — The application structure

The frontend is in its own folder. The backend receives requests, works with the database, and returns a response.

```mermaid
flowchart LR
    Browser["Browser"] --> Frontend["frontend/<br/>index.html + script.js"]
    Frontend --> API["backend/API/api.php"]
    API --> Controller["backend/Controllers"]
    Controller --> Service["backend/Services"]
    Service --> Model["backend/Model"]
    Model --> Database[("MySQL database")]
    Database --> Model
```

---

## Slide 2 — Project folders

This is the new folder structure. `Data/` keeps the existing database script and sample JSON file.

```text
mvc/
├── frontend/
│   ├── index.html
│   └── script.js
└── backend/
    ├── Config/
    │   └── Database.php
    ├── Model/
    │   ├── Domaine.php
    │   └── DomaineDAO.php
    ├── Controllers/
    │   └── DomaineController.php
    ├── Services/
    │   ├── BaseService.php
    │   └── DomaineService.php
    ├── API/
    │   └── api.php
    └── Data/
        ├── database.sql
        └── Domaines.json
```

```mermaid
flowchart TB
    Root["mvc/"] --> Frontend["frontend/"]
    Frontend --> HTML["index.html"]
    Frontend --> JS["script.js"]
    Root --> Backend["backend/"]
    Backend --> Config["Config/"]
    Backend --> Model["Model/"]
    Backend --> Controllers["Controllers/"]
    Backend --> Services["Services/"]
    Backend --> API["API/"]
    Backend --> Data["Data/"]
```

---

## Slide 3 — What each folder does

Each folder has one clear job. This helps keep the project organized.

```mermaid
flowchart LR
    Frontend["frontend<br/>shows the page and sends requests"] --> API["API<br/>starts the backend request"]
    API --> Controllers["Controllers<br/>checks the URL and method, then handles the request"]
    Controllers --> Services["Services<br/>checks input and rules"]
    Services --> Model["Model<br/>works with domain data"]
    Model --> Config["Config<br/>provides database connection"]
    Config --> DB[("MySQL")]
```

- **frontend:** `index.html` displays the form and table. `script.js` sends API requests.
- **Config:** `Database.php` creates the database connection.
- **Model:** `Domaine.php` and `DomaineDAO.php` represent domain data and read or insert it.
- **Controllers:** `DomaineController.php` checks the URL and method, then calls the right service action.
- **Services:** `DomaineService.php` checks the data and applies the domain rules. `BaseService.php` contains shared service logic.
- **API:** `api.php` passes the URL and HTTP method directly to the controller.
- **Data:** keeps the SQL setup and sample JSON files.

---

## Slide 4 — CREATE: add a domain

The user submits the form. The service checks the name and description. The model inserts the new domain in the database.

```mermaid
sequenceDiagram
    actor User
    participant Page as frontend/index.html
    participant JS as frontend/script.js
    participant API as backend/API/api.php
    participant Controller as DomaineController
    participant Service as DomaineService
    participant Model as DomaineDAO
    participant DB as MySQL

    User->>Page: Enter domain details
    Page->>JS: Submit form
    JS->>API: POST /domaines
    API->>Controller: Check request and call create action
    Controller->>Service: Validate and create
    Service->>Model: Insert domain
    Model->>DB: INSERT domain row
    DB-->>Model: Insert result
    Model-->>Service: Result
    Service-->>Controller: Success response
    Controller-->>JS: JSON response
    JS-->>Page: Show result and refresh list
```

---

## Slide 5 — READ: show all domains

When the page opens, the frontend requests the domain list. The model reads the rows from the database, and the page displays them in a table.

```mermaid
sequenceDiagram
    actor User
    participant Page as frontend/index.html
    participant JS as frontend/script.js
    participant API as backend/API/api.php
    participant Controller as DomaineController
    participant Service as DomaineService
    participant Model as DomaineDAO
    participant DB as MySQL

    User->>Page: Open the page
    Page->>JS: Load domains
    JS->>API: GET /domaines
    API->>Controller: Check request and call read action
    Controller->>Service: Request domain list
    Service->>Model: Read all domains
    Model->>DB: SELECT domain rows
    DB-->>Model: Domain rows
    Model-->>Service: Domain list
    Service-->>Controller: Domain list
    Controller-->>JS: JSON response
    JS-->>Page: Display table rows
```

---

## Slide 6 — Only CREATE and READ

The URL is `/domaines` for both actions. The HTTP method selects the action.

```mermaid
flowchart TD
    Request["/domaines"] --> Method{"HTTP method"}
    Method -->|POST| Create["CREATE<br/>Add one domain"]
    Method -->|GET| Read["READ<br/>Get all domains"]
    Create --> DB[("domains table")]
    Read --> DB
    DB -->|domain rows| Read
```

| Action | Method | Path | Result |
|---|---|---|---|
| Create a domain | `POST` | `/domaines` | Adds a domain |
| Read all domains | `GET` | `/domaines` | Returns the domain list |

Update and Delete are not included.

---

## Slide 7 — What changed

The existing files were moved into the requested folders. PHP include paths, the script path, and the API URL were updated to use the new locations. The project still only supports CREATE and READ.

```mermaid
flowchart LR
    Old["Old folders and file paths"] --> Move["Move files into frontend/ and backend/"]
    Move --> Includes["Update PHP include paths"]
    Move --> FrontendPaths["Update script and API paths"]
    Includes --> Result["New MVC folder structure"]
    FrontendPaths --> Result
    Result --> Scope["CREATE and READ only"]
```
