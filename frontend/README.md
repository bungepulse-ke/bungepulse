# Frontend Assets

BungePulse NSI uses **Blade templates** with **Tailwind CSS** (via Vite).

## Structure

```
frontend/
  └── README.md          # This file
resources/
  ├── css/app.css        # Tailwind entry point
  ├── js/app.js          # JS entry + SW registration
  └── views/             # Blade templates
```

## Development

```bash
npm install
npm run dev      # Start Vite dev server with HMR
```

## Production Build

```bash
npm run build    # Compile and minify for production
```

Output goes to `public/build/`.

## Design System

- **Dark theme**: `bg-bp-dark` (#0f172a), `bg-bp-slate` (#1e293b)
- **Accent**: `bp-accent` (#38bdf8 sky blue)
- **Severity badges**: `.bp-badge-info`, `.bp-badge-warning`, `.bp-badge-critical`, `.bp-badge-success`
- **Cards**: `.bp-card` — rounded slate containers
- **Buttons**: `.bp-btn-primary`, `.bp-btn-secondary`

## PWA

Service worker (`public/sw.js`) provides offline support. The manifest is at `public/manifest.webmanifest`.

