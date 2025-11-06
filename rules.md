# Project Rules & Coding Standards

_Last updated: 2025-11-06 (IST)_

## Naming
- **Classes / Traits / Enums**: **PascalCase** (Laravel convention).
- **Methods / Variables / Functions**: **camelCase**.
- **Tables**: plural **snake_case** (e.g., `session_templates`).
- **Columns**: **snake_case** with **descriptive** names (avoid abbreviations).
- **Foreign Keys**: `<singular_model>_id` (e.g., `user_id`, `session_id`).

> You noted camelCase classes; we align with **Laravel conventions** (PascalCase) to keep autoloading & artisan generators happy. Say the word if you want to override.

## PHP (Laravel)
- Add `declare(strict_types=1);` to **every** PHP file.
- **Allman braces** for **classes and functions** (opening brace on a **new line**). Control structures stay PSR‑12 (same line) due to tool limits.
- **Never** use **nested ternary** operators.
- Typed properties/returns; avoid `mixed` where possible.
- Minimal docblocks; use them for generics/collection shapes when needed.
- Follow Laravel folder conventions.

### Pint (`.pint.json`) — Allman for classes and functions
```json
{
  "preset": "laravel",
  "rules": {
    "braces_position": {
      "classes_opening_brace": "next_line_unless_newline_at_signature_end",
      "functions_opening_brace": "next_line_unless_newline_at_signature_end",
      "anonymous_classes_opening_brace": "next_line_unless_newline_at_signature_end",
      "anonymous_functions_opening_brace": "next_line_unless_newline_at_signature_end",
      "allow_single_line_empty_anonymous_classes": false,
      "allow_single_line_anonymous_functions": false
    },
    "control_structure_continuation_position": { "position": "next_line" },
    "no_useless_else": true,
    "no_superfluous_elseif": true
  }
}
```

## JavaScript / TypeScript (Vue 3.5)
- Use **TypeScript**. Extract complex types to `types/*.d.ts`; keep short types inline.
- **ESLint** rules:
```json
{
  "rules": {
    "brace-style": ["error", "allman", { "allowSingleLine": true }],
    "no-nested-ternary": "error",
    "camelcase": ["error", { "properties": "never", "ignoreDestructuring": true }]
  }
}
```
- Enable `strict` in `tsconfig.json`.

## Database
- Explicit column types; avoid `nullable` unless truly optional.
- Timestamps: Postgres `timestamptz`; store instants in **UTC**.
- Index FKs and frequent filters; add composite indices where needed.

## Git Practices
- Feature branches; small, focused PRs.
- No secrets in commits; use `.env`.
- Run **Pint**, **Larastan**, and **ESLint** before committing.
