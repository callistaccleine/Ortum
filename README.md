# Ortum CRM Dashboard

Lightweight PHP + Bootstrap dashboard starter for CRM data backed by Supabase. Designed to run on any PHP-capable host without additional frameworks.

## Getting started

1. **Install dependencies**: none beyond PHP 8+ with cURL enabled.
2. **Set environment** variables before running the app:
   ```bash
   export SUPABASE_REST_URL="https://YOUR_PROJECT_ID.supabase.co/rest/v1"
   export SUPABASE_ANON_KEY="YOUR_SUPABASE_ANON_KEY"
   # or SUPABASE_SERVICE_ROLE_KEY if the dashboard stays server-only
   ```
3. **Serve locally**:
   ```bash
   php -S localhost:8000
   ```
   Then open `http://localhost:8000/index.php`.

## Project structure

```
├── assets/              # Static CSS/JS
├── logic/
│   ├── DashboardController.php
│   └── HomeController.php
├── services/
│   └── SupabaseService.php
├── views/
│   ├── dashboard/
│   │   ├── content.php
│   │   ├── layout.php
│   │   └── partials/
│   │       ├── navbar.php
│   │       ├── scripts.php
│   │       └── sidebar.php
│   └── home/
│       ├── layout.php
│       ├── partials/
│       │   ├── footer.php
│       │   └── navbar.php
│       └── sections/
│           └── home.php
├── index.php            # Marketing home page entry point
└── dashboard.php        # CRM dashboard entry point
```

`index.php` instantiates the `HomeController` for the marketing page, while `dashboard.php` boots the `DashboardController` that fetches CRM data via `SupabaseService`.

## Supabase integration

`services/SupabaseService.php` exposes `request($method, $endpoint, $queryParams, $body)` to hit your Supabase REST endpoints (PostgREST). Update the table/view names that the dashboard controller queries (`crm_contacts`, `crm_pipeline_view`, `crm_activities`, `crm_tasks`) to match your schema.

Example: fetch all contacts named "Amelia".
```php
$contacts = $supabase->request('GET', 'contacts', [
    'select' => 'id,first_name,last_name,email,status',
    'first_name' => 'eq.Amelia'
]);
```

To write data back, pass a body payload:
```php
$newTask = $supabase->request('POST', 'crm_tasks', [], [
    'title' => 'Prep renewal',
    'owner' => 'Sophia Zhang',
    'due_date' => '2024-05-01'
]);
```

## Customizing the dashboard

- **Landing page**: `index.php` + `views/home` define the marketing front page (hero, features, pricing, footer).
- **Dashboard layout**: `dashboard.php` + `views/dashboard` wire navigation, summary cards, pipeline chart, tasks, contacts, and activity feed.
- **Styles**: edit `assets/css/styles.css` for quick theming.
- **Charts**: `assets/js/dashboard.js` renders the pipeline bar chart via Chart.js.
- **Data**: update the sample data in `logic/DashboardController.php` or extend `services/SupabaseService.php` with richer queries/auth.

Because Bootstrap and Chart.js load from CDNs, the dashboard works out-of-the-box without bundling.
