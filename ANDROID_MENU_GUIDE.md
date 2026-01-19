# Android-Style App Menu Guide

This app uses Blade views and a left sidebar menu (`resources/views/backend/layout/sidebar.blade.php`). To create an Android-style app drawer menu, use one of these patterns:

## Option A: App Launcher Page (recommended)
Create a new Apps page that shows a grid of tiles (icon + label), similar to Androids app drawer.

1) **Create a view**
- New file: `resources/views/backend/apps/index.blade.php`
- Render a grid of tiles based on permissions.

Example markup:
```
<div class="app-launcher">
  <a class="app-tile" href="{{ route('products.index') }}">
    <i class="dripicons-list"></i>
    <span>Products</span>
  </a>
  <a class="app-tile" href="{{ route('sales.index') }}">
    <i class="dripicons-cart"></i>
    <span>Sales</span>
  </a>
  <!-- repeat per module/permission -->
</div>
```

2) **Add a route**
- In `routes/web.php`, add a route inside the auth group:
```
Route::get('/apps', [HomeController::class, 'apps'])->name('apps');
```
- Add a method `apps()` in `app/Http/Controllers/HomeController.php` to return the view.

3) **Add a sidebar entry**
- In `resources/views/backend/layout/sidebar.blade.php` add:
```
<li><a href="{{ route('apps') }}"><i class="dripicons-grid"></i><span>Apps</span></a></li>
```

4) **Add CSS**
- If you want quick styling, add CSS to `public/css/custom-default.css`:
```
.app-launcher{display:grid;grid-template-columns:repeat(auto-fill,minmax(120px,1fr));gap:16px}
.app-tile{display:flex;flex-direction:column;align-items:center;justify-content:center;background:#fff;border:1px solid #e4e6fc;border-radius:12px;padding:16px;color:#006989;text-decoration:none}
.app-tile i{font-size:24px;margin-bottom:8px}
.app-tile:hover{background:#006989;color:#fff}
.app-tile:hover i{color:#fff}
```
- Long term: move this to `resources/assets/sass` and rebuild via Laravel Mix.

## Option B: Replace Sidebar With Drawer Grid
Turn the sidebar into a slide-out drawer and render a grid instead of collapsible lists.

1) Replace the list in `sidebar.blade.php` with a tile grid (similar to Option A).
2) Use CSS to make the sidebar wide enough for a grid (e.g. 300360px).
3) Add search/filter at top for quick access.

## Option C: Hybrid (List + Apps)
Keep the current sidebar but add a floating Apps button that opens a modal with the grid menu.

- Add a modal to `resources/views/backend/layout/main.blade.php`.
- Trigger via a button in the navbar.
- The modal body uses the same grid as Option A.

## Permissions and visibility
Each tile should respect permissions (same as the sidebar). Use `@can(...)` around each tile.

## Icons
Reuse existing icons in the sidebar (e.g., `dripicons-*`, `fa fa-*`). Keep a consistent set.

---
If you want, I can implement Option A (apps page + route + CSS) directly.