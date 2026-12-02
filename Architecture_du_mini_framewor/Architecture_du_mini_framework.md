---
marp: true
theme: default
paginate: true
size: 16:9
title: Mini PHP MVC Framework - Simplified Architecture
style: |
  section {
    justify-content: flex-start;
    padding: 30px 40px;
  }
  section h1 {
    font-size: 1.1em;
    margin: 0 0 10px 0;
    color: #1e3a8a;
  }
  pre.mermaid {
    background: transparent;
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 0;
    padding: 0;
  }
  pre.mermaid svg {
    max-height: 560px;
    max-width: 100%;
    height: auto;
  }
  section pre:not(.mermaid) {
    visibility: hidden;
  }
---

# Overview: The Path of a Request

```mermaid
flowchart LR
    U(["User<br/>enters a URL"])
    A["APACHE 2.4<br/>Web server<br/>receives the HTTP request"]
    R["ROUTER<br/>Reads the URL<br/>chooses the Controller"]
    C["CONTROLLER<br/>Coordinator<br/>receives the request"]
    S["SERVICE<br/>Blog rules<br/>validates and decides"]
    M["MODEL<br/>Article / Category<br/>provides the data"]
    V["VIEW<br/>Builds the HTML page"]

    U -->|"1. URL"| A
    A -->|"2. Forwards"| R
    R -->|"3. Chooses"| C
    C -->|"4. Requests"| S
    S -->|"5. Uses"| M
    M -->|"6. Returns"| S
    S -->|"7. Result"| C
    C -->|"8. Sends the data"| V
    V -->|"9. HTML page"| U

    classDef apache fill:#e5e7eb,stroke:#4b5563,color:#111
    classDef router fill:#dbeafe,stroke:#2563eb,color:#111
    classDef controller fill:#fef3c7,stroke:#d97706,color:#111
    classDef service fill:#f3e8ff,stroke:#9333ea,color:#111
    classDef model fill:#dcfce7,stroke:#16a34a,color:#111
    classDef view fill:#fce7f3,stroke:#db2777,color:#111

    class A apache
    class R router
    class C controller
    class S service
    class M model
    class V view
```

---

---

# The Router: The Traffic Director

```mermaid
flowchart TD
    A(["Request received<br/>HTTP method + URL path"])
    D{"The Router compares it<br/>with its list of routes"}

    A --> D

    D -->|"GET /articles"| E["ArticleController<br/>index action<br/>Display the list"]
    D -->|"GET /articles/show?id=5"| F["ArticleController<br/>show action<br/>Display ONE article"]
    D -->|"POST /articles/store"| G["ArticleController<br/>store action<br/>Create an article"]
    D -->|"GET /categories"| H["CategorieController<br/>index action<br/>Display the categories"]
    D -->|"No route matches"| I["404 error<br/>Page not found"]

    classDef router fill:#dbeafe,stroke:#2563eb,color:#111
    classDef controller fill:#fef3c7,stroke:#d97706,color:#111
    classDef error fill:#fee2e2,stroke:#dc2626,color:#111

    class D router
    class E,F,G,H controller
    class I error
```

---

# The Controller: The Coordinator

```mermaid
flowchart TD
    A(["The Router calls<br/>ArticleController::show with id = 5"])
    B["1. Retrieve the information<br/>id parameter or POST form"]
    C["2. Ask the Service to do the work<br/>getArticleById 5"]
    D["3. Receive the result from the Service"]
    E["4. Choose the View<br/>articles/show.php"]
    F["5. Send the data to the View"]
    G(["HTML response ready"])

    A --> B
    B --> C
    C --> D
    D --> E
    E --> F
    F --> G

    N["The Controller does not calculate anything itself:<br/>it only coordinates"]
    C -.- N

    style A fill:#fef3c7,stroke:#d97706,color:#111
    style C fill:#f3e8ff,stroke:#9333ea,color:#111
    style E fill:#fce7f3,stroke:#db2777,color:#111
    style N fill:#fffbeb,stroke:#d97706,stroke-dasharray: 4 4,color:#111
```

---

# The Service: The Blog Rules

```mermaid
flowchart TD
    A(["The Controller calls<br/>ArticleService::createArticle"])
    B["Check the blog rules"]
    R1["Is the title non-empty?"]
    R2["Is the content long enough?"]
    R3["Does the selected category exist?"]
    D{"Is everything valid?"}
    E["Ask the Model<br/>to create the article"]
    F["Return the errors<br/>to the Controller"]
    G(["Return the result<br/>to the Controller"])

    A --> B
    B --> R1
    B --> R2
    B --> R3
    R1 --> D
    R2 --> D
    R3 --> D
    D -->|"Oui"| E
    D -->|"Non"| F
    E --> G
    F --> G

    style A fill:#f3e8ff,stroke:#9333ea,color:#111
    style B fill:#f3e8ff,stroke:#9333ea,color:#111
    style D fill:#fef3c7,stroke:#d97706,color:#111
    style E fill:#dcfce7,stroke:#16a34a,color:#111
```

---

# The Model: The Blog Objects

```mermaid
flowchart LR
    S["SERVICE<br/>requests data"]

    subgraph MODEL["MODEL: represents and provides the data"]
        direction TB
        A["Article<br/>id, title, content, categorie_id<br/>findAll: all articles<br/>findById: one article<br/>create: add an article"]
        C["Categorie<br/>id, name<br/>findAll: all categories<br/>findById: one category"]
    end

    S -->|"Requests an article"| A
    S -->|"Requests the categories"| C
    A -->|"Returns an Article object"| S
    C -->|"Returns a Categorie object"| S

    style S fill:#f3e8ff,stroke:#9333ea,color:#111
    style A fill:#dcfce7,stroke:#16a34a,color:#111
    style C fill:#dcfce7,stroke:#16a34a,color:#111
```

---

# The View: What the User Sees

```mermaid
flowchart TD
    A(["The Controller sends<br/>the article variable"])
    V["VIEW : articles/show.php"]
    T["Insert the article title"]
    CO["Insert the content"]
    CA["Insert the category name"]
    H["Complete HTML page"]
    B(["The browser displays the page"])

    A --> V
    V --> T
    V --> CO
    V --> CA
    T --> H
    CO --> H
    CA --> H
    H --> B

    N["The View only displays information:<br/>no business rules, no calculations"]
    V -.- N

    style V fill:#fce7f3,stroke:#db2777,color:#111
    style H fill:#fdf2f8,stroke:#db2777,color:#111
    style N fill:#fff1f2,stroke:#db2777,stroke-dasharray: 4 4,color:#111
```

---

# Summary: One Layer, One Responsibility

```mermaid
flowchart TB
    subgraph ROUTER["ROUTER: Where to go?"]
        R1["Reads the URL and HTTP method"]
        R2["Chooses the Controller and action"]
    end

    subgraph CONTROLLER["CONTROLLER: Who coordinates?"]
        C1["Receives the request"]
        C2["Calls the Service"]
        C3["Chooses the View"]
    end

    subgraph SERVICE["SERVICE: What is allowed?"]
        S1["Checks the blog rules"]
        S2["Calls the Models"]
    end

    subgraph MODEL["MODEL: Which data?"]
        M1["Article"]
        M2["Categorie"]
    end

    subgraph VIEW["VIEW: How to display it?"]
        V1["Builds the HTML page"]
    end

    ROUTER --> CONTROLLER
    CONTROLLER --> SERVICE
    SERVICE --> MODEL
    CONTROLLER --> VIEW
```

---

# Who Is Allowed to Communicate with Whom?

```mermaid
flowchart TD
    R["Router"]
    C["Controller"]
    S["Service"]
    M["Model"]
    V["View"]

    R -->|"Calls"| C
    C -->|"Calls"| S
    S -->|"Calls"| M
    M -->|"Returns the data"| S
    S -->|"Returns the result"| C
    C -->|"Sends the data"| V

    R -.->|"NOT ALLOWED"| M
    C -.->|"NOT ALLOWED: go through the Service"| M
    V -.->|"NOT ALLOWED"| S

    style R fill:#dbeafe,stroke:#2563eb,color:#111
    style C fill:#fef3c7,stroke:#d97706,color:#111
    style S fill:#f3e8ff,stroke:#9333ea,color:#111
    style M fill:#dcfce7,stroke:#16a34a,color:#111
    style V fill:#fce7f3,stroke:#db2777,color:#111
```


---

# Final Architecture of the Mini MVC Framework

```mermaid
flowchart LR
    U(["User<br/>HTTP URL"])
    A["APACHE 2.4<br/>public/index.php"]
    R["ROUTER"]

    subgraph CTRL["CONTROLLERS"]
        C1["ArticleController"]
        C2["CategorieController"]
    end

    subgraph SERV["SERVICES"]
        S1["ArticleService"]
        S2["CategorieService"]
    end

    subgraph MOD["MODELS"]
        M1["Article"]
        M2["Categorie"]
    end

    V["VIEWS<br/>HTML pages"]

    U --> A
    A --> R
    R --> C1
    R --> C2
    C1 --> S1
    C2 --> S2
    S1 --> M1
    S1 --> M2
    S2 --> M2
    C1 --> V
    C2 --> V
    V -->|"HTML response"| U

    style A fill:#e5e7eb,stroke:#4b5563,color:#111
    style R fill:#dbeafe,stroke:#2563eb,color:#111
    style C1 fill:#fef3c7,stroke:#d97706,color:#111
    style C2 fill:#fef3c7,stroke:#d97706,color:#111
    style S1 fill:#f3e8ff,stroke:#9333ea,color:#111
    style S2 fill:#f3e8ff,stroke:#9333ea,color:#111
    style M1 fill:#dcfce7,stroke:#16a34a,color:#111
    style M2 fill:#dcfce7,stroke:#16a34a,color:#111
    style V fill:#fce7f3,stroke:#db2777,color:#111
```

<!-- Mermaid rendering: converts ```mermaid blocks into diagrams when the page loads -->
<script type="module">
  import mermaid from 'https://cdn.jsdelivr.net/npm/mermaid@11/dist/mermaid.esm.min.mjs';
  document.querySelectorAll('code.language-mermaid').forEach((code) => {
    const pre = document.createElement('pre');
    pre.className = 'mermaid';
    pre.textContent = code.textContent;
    code.closest('pre').replaceWith(pre);
  });
  mermaid.initialize({ startOnLoad: false, securityLevel: 'loose', theme: 'default' });
  await mermaid.run({ querySelector: 'pre.mermaid' });
</script>