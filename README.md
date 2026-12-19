# EVO Soluções Protéticas

Responsive Portuguese-language website for the EVO dental prosthetics laboratory in Boa Viagem, Recife.

## Run locally

```bash
npm install
npm run dev
```

## Production build

```bash
npm run build
npm run preview
```

The 3D crown-on-implant viewer is rendered locally with Three.js and supports pointer/touch drag, zoom slider, and mouse-wheel zoom. The contact form validates required fields in the browser and prepares a WhatsApp message for the EVO number. The supplied presentation PDF is available in Downloads.

## Content updates

Blog posts and download listings are loaded at runtime from `public/content/blog.json` and `public/content/downloads.json`; these can be replaced with a CMS/API feed later. Service listings remain local in `src/main.jsx`. Replace the demonstrative 3D geometry in `ToothScene` with approved `.glb` files when production models are available.
