## 1.Architecture design

```mermaid
graph TD
  A["User Browser"] --> B["Laravel Web Application"]
  B --> C["Blade Templates"]
  B --> D["Static Content (Config/JSON)"]
  B --> E["Email Service (SMTP)"]
  F["Vite Build"] --> G["Tailwind CSS + JS Assets"]
  B --> G

  subgraph "Client Layer"
    A
  end

  subgraph "Application Layer"
    B
    C
    D
  end

  subgraph "Build Tooling"
    F
    G
  end

  subgraph "External Services"
    E
  end
```

## 2.Technology Description

* Frontend: Blade templates + tailwindcss (via Vite) + minimal vanilla JS (or Alpine.js if needed)

* Backend: Laravel\@12 (PHP\@8.2)

* Database: None required for a static portfolio (optional only if you later store contact submissions)

## 3.Route definitions

| Route         | Purpose                                                      |
| ------------- | ------------------------------------------------------------ |
| /             | Home page (intro + featured projects)                        |
| /about        | About page (bio + skills + highlights)                       |
| /projects     | Projects page (project list + links)                         |
| /resume       | Resume page (preview + download link)                        |
| /contact      | Contact page (form + direct links)                           |
| POST /contact | Submit contact form (validate + send email + return success) |

## 4.API definitions (If it includes backend services)

### 4.1 Contact submission (web)

```
POST /contact
```

Request (form-encoded):

| Param Name | Param Type | isRequired | Description     |
| ---------- | ---------: | ---------: | --------------- |
| name       |     string |       true | Visitor name    |
| email      |     string |       true | Visitor email   |
| message    |     string |       true | Visitor message |

Response (HTML):

* Success: redirect back with confirmation banner

* Error: re-render with validation errors

## 5.Server architecture diagram (If it includes backend services)

```mermaid
graph TD
  A["Browser"] --> B["Routes"]
  B --> C["Controllers"]
  C --> D["View Models / DTOs"]
  D --> E["Blade Views"]
  C --> F["Mail Service"]
  F --> G["SMTP Provider"]

  subgraph "Laravel App"
    B
    C
    D
    E
    F
  end
```

## 6.Data model(if applicable)

Not applicable for the current portfolio scope (static pages + email contact).
