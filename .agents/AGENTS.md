# Project Rules

- **Translations:** For any new changes or new features added to this project (or any other project), make sure that ALL static strings (including button text, labels, headers, placeholders, table headers, etc.) are fully translatable using Laravel's translation helpers (e.g. `{{ __('String') }}` in Blade or `__('String')` in PHP). Do not use hardcoded English strings directly in views or controllers if they are user-facing.
