# Form Builder — Frontend UI Developer Assignment

A polished drag-and-drop form builder built as a Laravel Blade feature (no separate frontend framework).

---

## Setup

```bash
# 1. Install PHP dependencies
composer install

# 2. Copy environment file
cp .env.example .env
php artisan key:generate

# 3. Start the dev server
php artisan serve
```

Visit `http://localhost:8000` — the form builder opens directly.

> No npm, no Vite, no database setup required.

---

## DnD Library Choice

**Native HTML5 Drag-and-Drop API** — no third-party library.

**Rationale:**
- Zero dependencies, works out of the box within a Blade template
- The assignment explicitly said not to use a separate frontend framework; a native approach keeps the stack clean and entirely within Laravel's Blade ecosystem
- Provides `dragstart`, `dragover`, `dragenter`, `dragleave`, `drop`, and `dragend` events which are sufficient for both palette→canvas drops and canvas→canvas reordering
- No bundler or npm step needed — `php artisan serve` and it works

---

## Assumptions Made

1. "No separate frontend framework" was interpreted as no full React/Vue/Angular SPA — vanilla JS within Blade is fine
2. Tailwind CSS is loaded via CDN (consistent with a no-build-step constraint)
3. The submission URL `/api/forms/submit` is a placeholder label — no actual endpoint is needed
4. The Settings tab is rendered but marked as "Coming soon" (requirement says only Form Editor needs to be functional)
5. State/City options show as text inputs (no external geocoding API integrated)

---

## Features Implemented

### Core
- [x] Drag fields from palette onto canvas
- [x] All 18 field types rendered in palette with correct icons
- [x] Drop canvas with empty state / drag-over highlight
- [x] Field cards with live preview of the field
- [x] Drag handle for canvas reordering
- [x] Edit icon → opens Field Options panel with live updates
- [x] Duplicate field (preserves all config)
- [x] Delete field with 2-click inline confirmation
- [x] Field Options panel: label, placeholder, min/max chars, options list, required toggle, CSS class, default value
- [x] Form title input with 200-char live counter
- [x] Next → JSON modal with Copy button

### Bonus
- [x] Undo / Redo (Ctrl+Z / Ctrl+Y)
- [x] LocalStorage persistence (form survives page refresh)
- [x] Delete confirmation (double-click pattern with toast)
- [x] Drag-over visual feedback (blue border on canvas)

---

## Sample JSON Output

{
  "title": "Data collection form",
  "submissionUrl": "/api/forms/submit",
  "createdAt": "2026-06-09T20:25:45.217Z",
  "fields": [
    {
      "type": "number",
      "label": "Number",
      "placeholder": "0",
      "required": false,
      "cssClass": "",
      "defaultValue": ""
    },
    {
      "type": "text",
      "label": "Text Input",
      "placeholder": "Enter text…",
      "required": false,
      "cssClass": "",
      "minChars": "",
      "maxChars": "",
      "defaultValue": ""
    },
    {
      "type": "phone",
      "label": "Phone Number",
      "placeholder": "+91 00000 00000",
      "required": false,
      "cssClass": ""
    },
    {
      "type": "title",
      "label": "Title",
      "content": "Section Heading"
    },
    {
      "type": "newline",
      "label": "New Line"
    }
  ]
}
```

---

## File Structure

```
resources/
  views/
    form-builder.blade.php          # Main view — all layout + JS
    components/
      field-tile.blade.php          # Palette tile component
      option-field.blade.php        # Options panel field wrapper
routes/
  web.php                           # Routes form builder to /
```