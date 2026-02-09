# Page Design — Laravel Portfolio Website (Desktop-first)

## Global styles (all pages)
- Layout system: CSS Grid for page scaffolding (header/main/footer) + Flexbox for component alignment; max-width container (e.g., 1120–1200px) centered.
- Spacing: 8px base unit; section padding 64px desktop / 32px mobile.
- Typography: H1 44/52, H2 32/40, H3 22/30, body 16/26, small 14/22.
- Colors (light): background #0B0F19, surface #121A2A, text #E6EAF2, muted #A6B0C3, accent #6EE7FF.
- Buttons: primary (accent bg, dark text), secondary (transparent + 1px border), hover = +8% brightness, focus ring 2px accent.
- Links: underline on hover; external-link icon optional.
- Components: sticky header, section titles with short supporting text, card system for projects.

## Shared meta defaults
- OG: title = "{Page} | Your Name", description = page summary, image = /og.png (placeholder).

---

## Home
- Meta: title "Home | Your Name"; description "Portfolio of Your Name — projects, resume, and contact.".
- Page structure: 
  1) Sticky header nav
  2) Hero (2-column)
  3) Featured projects (card grid)
  4) CTA band
  5) Footer
- Sections & components:
  - Header: left brand (name/logo), right nav items, active state underline.
  - Hero: left (H1 name + role + 2-line tagline), CTAs (View Projects, Download Resume, Contact); right (profile image or abstract illustration).
  - Featured projects: 3–6 project cards; each card: title, 2-line description, tech chips, links.
  - CTA band: short text + button to Contact.
  - Footer: small text + social icons.

## About
- Meta: title "About | Your Name"; description "Background, skills, and highlights.".
- Page structure: header + stacked sections.
- Sections & components:
  - Intro: portrait (optional) + bio paragraphs.
  - Skills: grouped chips (Languages/Frameworks/Tools) with consistent chip styling.
  - Highlights: timeline list (role/school, org, dates, 1-line impact).

## Projects
- Meta: title "Projects | Your Name"; description "Selected work and case highlights.".
- Page structure: header + toolbar + grid.
- Sections & components:
  - Toolbar: search (optional) and tag filter pills; counts (e.g., "8 projects").
  - Project grid: 2–3 columns desktop, 1 column mobile; card includes: title, short summary, tech stack, your role, 1–2 action links (Demo/Repo).
  - Empty state: friendly message if no projects match filter.

## Resume
- Meta: title "Resume | Your Name"; description "Resume preview and download.".
- Page structure: header + single-column content.
- Sections & components:
  - Header row: title + Download PDF button.
  - Preview: embedded PDF (object/embed) with fallback link; or HTML resume sections if PDF unavailable.
  - Accessibility: ensure download button has clear label and file size (optional).

## Contact
- Meta: title "Contact | Your Name"; description "Send a message or reach out via links.".
- Page structure: 2-column (form left, info right) on desktop; stacked on mobile.
- Sections & components:
  - Contact form: fields (Name, Email, Message), inline validation errors, submit button; success banner after submit.
  - Contact info: email address (mailto), social links (GitHub, LinkedIn), location/timezone (optional).
  - Anti-spam (minimal): honeypot hidden field; rate-limit message on server (optional).