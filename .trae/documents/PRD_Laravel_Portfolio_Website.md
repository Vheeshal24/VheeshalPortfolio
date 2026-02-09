## 1. Product Overview
A personal portfolio website built with Laravel to present your background, selected projects, and resume, and to let visitors contact you.
Content is primarily static and sourced from the repository (currently the repo contains the Laravel skeleton; no personal/project copy was found).

## 2. Core Features

### 2.1 User Roles
This product does not require user accounts.

### 2.2 Feature Module
The portfolio requirements consist of the following main pages:
1. **Home**: hero/intro, featured projects preview, primary navigation.
2. **About**: bio, skills/stack, highlights (education/experience summary).
3. **Projects**: projects list with links and key details.
4. **Resume**: resume viewer and download.
5. **Contact**: contact form and social/contact links.

### 2.3 Page Details
| Page Name | Module Name | Feature description |
|---|---|---|
| Home | Header navigation | Provide persistent navigation to Home/About/Projects/Resume/Contact. |
| Home | Hero introduction | Present your name/title/tagline and primary CTAs (View Projects, Download Resume, Contact). |
| Home | Featured projects | Show a small curated subset of projects with link out to full Projects page. |
| Home | Footer | Show copyright and key links (GitHub/LinkedIn/email) if available. |
| About | Bio section | Describe your background and what you do in 1–3 paragraphs. |
| About | Skills & tools | List core skills/stack as grouped chips (e.g., Languages, Frameworks, Tools). |
| About | Highlights | Summarize experience/education as a concise timeline or bullet list. |
| Projects | Project gallery/list | List projects with: title, short description, tech stack, role, and external links (live/demo and/or repo). |
| Projects | Filtering (lightweight) | Allow client-side filter by tag/tech (optional if few projects). |
| Resume | Resume preview | Render resume content (HTML) or embed PDF for on-page viewing. |
| Resume | Download resume | Provide a single button to download PDF. |
| Contact | Contact form | Collect name, email, message; validate; show success/error states. |
| Contact | Direct contact links | Provide mailto link and social links when available. |

## 3. Core Process
Visitor flow:
- A visitor lands on Home, understands who you are, and uses the main CTA to either view Projects, read About, or open Resume.
- From Projects, the visitor scans items, optionally filters by tech, and opens external links for repos/demos.
- From Resume, the visitor previews and downloads the PDF.
- From Contact, the visitor sends you a message via a form and/or uses direct links.

```mermaid
graph TD
  A["Home"] --> B["About"]
  A --> C["Projects"]
  A --> D["Resume"]
  A --> E["Contact"]
  B --> C
  C --> D
  D --> E
  E --> A
```