# Morphakis Prototype Website

[![GitHub Repository](https://img.shields.io/badge/GitHub-SandeepProjects%2Fmorpakis--prototype--website-181717?style=flat&logo=github)](https://github.com/SandeepProjects/morpakis-prototype-website)

A modern, authentic, bilingual (English/Greek) PHP 8+ website for **Morphakis** (Charalampos Morphakis Limited), crafted from scratch and grounded in the client's official product catalogues.
Repository: [https://github.com/SandeepProjects/morpakis-prototype-website](https://github.com/SandeepProjects/morpakis-prototype-website)

## Heritage & Source of Truth

- **Heritage**: Family food-production and pickling experience since **1957** (over 50–60 years of heritage and two generations of family tradition in Meneou, Larnaca).
- **Company Incorporation**: 13 July 1977 (Registration HE 9720).
- **Source of Truth**: All product data, bilingual terminology, pack sizes, barcodes, and product photography are extracted directly from the five official client catalogues:
  1. *Canned Foods Catalogue* (`CANNED FOODS CATALOGUE.pdf`)
  2. *Jams, Jellies and Marmalades Catalogue* (`JAMS CATALOGUE.pdf`)
  3. *Pickled & Brined Products Catalogue* (`PICKLED PRODUCTS CATALOGUE.pdf`)
  4. *Sauces & Condiments Catalogue* (`SAUCES CATALOGUE.pdf`)
  5. *Cyprus Table Sweets Catalogue* (`TABLE SWEETS CATALOGUE.pdf`)

## Tech Stack & Architecture

- **Backend**: PHP 8.4+ (vanilla PHP, modular layout components, no heavyweight framework).
- **Frontend**: Semantic HTML5, Vanilla CSS design system with custom properties, responsive Grid/Flexbox layouts, and lightweight vanilla JavaScript.
- **Data Layer**: Structured PHP associative data layer (`data/products.php`) with complete catalogue source mapping.
- **Security**: CSRF tokens, server-side validation, sanitized output (`htmlspecialchars`), and anti-spam honeypot.
- **SEO & Performance**: Open Graph metadata, canonical links, Schema.org (`Organization`, `Product`, `BreadcrumbList`), XML sitemap, `robots.txt`, and WebP-optimized imagery with explicit dimensions.

## Directory Structure

```
morpakis-prototype-website/
├── assets/
│   └── masters/              # Extracted high-resolution original catalogue assets
├── data/
│   └── products.php          # Authoritative catalogue product inventory
├── handlers/
│   └── contact-submit.php    # CSRF-protected form handler
├── includes/
│   ├── config.php            # Core config, bilingual helpers, security utils
│   ├── header.php            # Responsive header with EN/EL switcher
│   ├── footer.php            # Footer with contact details and Schema.org
│   └── product-card.php      # Reusable product card component
├── public/                   # Web root
│   ├── assets/
│   │   ├── brand/            # Official Morphakis logo and Cypriot seals
│   │   ├── lifestyle/        # Extracted editorial Mediterranean imagery
│   │   ├── products/         # Web-optimized transparent product imagery
│   │   └── icons/            # Lightweight UI SVG icons
│   ├── css/
│   │   └── style.css         # Complete responsive design system
│   ├── js/
│   │   └── main.js           # Client-side filtering, drawer, interactions
│   ├── index.php             # Home page
│   ├── products.php          # Full product catalogue with live filters
│   ├── product.php           # Individual product detail template
│   ├── about.php             # Our Story (1957 heritage & 1977 company)
│   ├── quality.php           # Quality, production facilities & standards
│   ├── wholesale.php         # Wholesale, food-service & export
│   ├── contact.php           # Contact & trade inquiry form
│   ├── recipes.php           # Serving inspiration from catalogue notes
│   ├── privacy.php           # Privacy notice placeholder
│   ├── terms.php             # Terms of use placeholder
│   ├── sitemap.xml           # Search engine sitemap
│   └── robots.txt            # Search engine directives
├── .gitignore
└── README.md
```

## Running Locally

To run the website locally using PHP's built-in web server:

```bash
# From within the repository root:
php -S localhost:8000 -t public
```

Then navigate in your browser to:
[http://localhost:8000](http://localhost:8000)

## Testing & Quality Assurance

- **PHP Syntax Check**:
  ```bash
  Get-ChildItem -Recurse -Filter "*.php" | ForEach-Object { php -l $_.FullName }
  ```
- **Responsive Breakpoints Verified**: 360px, 390px, 768px, 1024px, 1280px, 1440px+.
- **Language Support**: Tested in English (`?lang=en`) and Greek (`?lang=el`).
