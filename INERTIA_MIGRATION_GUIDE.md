# Inertia.js Migration Guide

## What is Inertia.js?

Inertia.js is a **glue layer** that connects your Laravel backend to a Vue/React/Svelte frontend. It lets you build modern SPAs while keeping your Laravel routing, controllers, and validation.

**Key Point**: You keep your Laravel backend exactly as it is. You only replace the Blade views with Vue/React components.

---

## What Changes with Inertia?

### What STAYS THE SAME:
- ✅ Laravel routes (`routes/web.php`)
- ✅ Laravel controllers
- ✅ Laravel middleware
- ✅ Laravel validation
- ✅ Laravel authentication
- ✅ Database models and queries
- ✅ Business logic

### What CHANGES:
- ❌ Blade views → React/Vue components
- ❌ jQuery plugins → React/Vue equivalents
- ❌ DataTables → React Table / TanStack Table
- ❌ Bootstrap modals → React/Vue modal components
- ❌ Form handling → Inertia forms

---

## The Work Involved

### 1. Initial Setup (1-2 hours)

```bash
# Install Inertia server-side
composer require inertiajs/inertia-laravel

# Install Inertia client-side (with React)
npm install @inertiajs/react react react-dom

# Or with Vue
npm install @inertiajs/vue3 vue
```

### 2. Convert Each Blade View to React/Vue (The Big Work)

**Example: Converting a simple page**

**Before (Blade):**
```php
// resources/views/backend/dashboard.blade.php
@extends('backend.layout.main')
@section('content')
<div class="container">
    <h1>Dashboard</h1>
    <p>Welcome, {{ $user->name }}</p>
    <div class="stats">
        <div class="stat">Sales: {{ $sales_count }}</div>
        <div class="stat">Products: {{ $products_count }}</div>
    </div>
</div>
@endsection
```

**After (React):**
```jsx
// resources/js/Pages/Dashboard.jsx
import { Head } from '@inertiajs/react'
import Layout from '@/Layouts/MainLayout'

export default function Dashboard({ user, sales_count, products_count }) {
  return (
    <Layout>
      <Head title="Dashboard" />
      <div className="container">
        <h1>Dashboard</h1>
        <p>Welcome, {user.name}</p>
        <div className="stats">
          <div className="stat">Sales: {sales_count}</div>
          <div className="stat">Products: {products_count}</div>
        </div>
      </div>
    </Layout>
  )
}
```

**Controller stays almost the same:**
```php
// Before
public function dashboard() {
    return view('backend.dashboard', [
        'user' => auth()->user(),
        'sales_count' => Sale::count(),
        'products_count' => Product::count(),
    ]);
}

// After
public function dashboard() {
    return Inertia::render('Dashboard', [
        'user' => auth()->user(),
        'sales_count' => Sale::count(),
        'products_count' => Product::count(),
    ]);
}
```

### 3. Replace jQuery Plugins

| Current (jQuery) | Inertia/React Equivalent |
|------------------|--------------------------|
| DataTables | TanStack Table, AG Grid, or React Table |
| Bootstrap Modals | Headless UI, Radix UI, or custom React modal |
| Select2/Selectpicker | React Select, Headless UI Listbox |
| Datepicker | React Datepicker, Day.js picker |
| Chart.js | Recharts, Chart.js with react-chartjs-2 |
| Form validation | Inertia forms + Laravel validation |

---

## Estimated Timeline

For your app with ~80+ pages:

| Phase | Work | Time Estimate |
|-------|------|---------------|
| Setup | Install Inertia, configure build | 1-2 days |
| Layout | Convert main layout to React | 2-3 days |
| Simple pages | Pages without DataTables | 1-2 weeks |
| Complex pages | Pages with DataTables, forms | 3-4 weeks |
| Testing | Fix bugs, edge cases | 1-2 weeks |
| **Total** | | **6-10 weeks** |

---

## Incremental Migration Strategy

You don't have to convert everything at once. Here's a practical approach:

### Phase 1: Setup & Coexistence (Week 1)
1. Install Inertia
2. Keep Blade views working
3. Create React layout components
4. Convert 1-2 simple pages as proof of concept

### Phase 2: Core Pages (Weeks 2-4)
1. Dashboard
2. Settings pages
3. Simple list pages (without DataTables)

### Phase 3: Complex Pages (Weeks 5-8)
1. Pages with DataTables → React Table
2. Pages with complex forms
3. Modal-heavy pages

### Phase 4: Polish (Weeks 9-10)
1. Fix edge cases
2. Performance optimization
3. Remove old Blade files

---

## Code Example: DataTable Page Migration

### Before (Blade + jQuery DataTables):
```php
// Controller
public function index() {
    return view('backend.products.index');
}

public function productData(Request $request) {
    // Server-side DataTables processing
    return response()->json($data);
}
```

```html
<!-- Blade view -->
<table id="product-table">...</table>
<script>
$('#product-table').DataTable({
    serverSide: true,
    ajax: '/products/data'
});
</script>
```

### After (Inertia + React Table):
```php
// Controller
public function index(Request $request) {
    $products = Product::query()
        ->when($request->search, fn($q) => $q->where('name', 'like', "%{$request->search}%"))
        ->paginate($request->per_page ?? 10);
    
    return Inertia::render('Products/Index', [
        'products' => $products,
        'filters' => $request->only(['search', 'per_page']),
    ]);
}
```

```jsx
// React component
import { router } from '@inertiajs/react'
import { useTable, usePagination, useSortBy } from 'react-table'

export default function ProductsIndex({ products, filters }) {
  const handleSearch = (value) => {
    router.get('/products', { search: value }, { preserveState: true })
  }
  
  return (
    <div>
      <input 
        type="text" 
        defaultValue={filters.search}
        onChange={(e) => handleSearch(e.target.value)}
      />
      <table>
        {products.data.map(product => (
          <tr key={product.id}>
            <td>{product.name}</td>
            <td>{product.price}</td>
          </tr>
        ))}
      </table>
      <Pagination links={products.links} />
    </div>
  )
}
```

---

## Pros and Cons

### Pros:
- ✅ True SPA experience (no page reloads)
- ✅ Faster navigation
- ✅ Better user experience
- ✅ Keep Laravel backend
- ✅ Modern frontend tooling
- ✅ Better state management
- ✅ Easier testing

### Cons:
- ❌ Significant rewrite effort (6-10 weeks)
- ❌ Need to learn React/Vue
- ❌ Need to find React equivalents for jQuery plugins
- ❌ More complex build setup
- ❌ Larger JavaScript bundle
- ❌ SEO considerations (though Inertia handles this)

---

## Recommendation

### If you want SPA experience NOW:
The current setup with **link prefetching** provides faster perceived performance without the rewrite effort. This is good enough for most use cases.

### If you're building NEW features:
Consider building new features with Inertia/React and gradually migrating old pages.

### If you're doing a major redesign:
This is the perfect time to migrate to Inertia. You're rewriting the frontend anyway.

### If performance is critical:
The biggest performance gains come from:
1. Database optimization (indexes, query optimization)
2. Caching (Redis, OPcache)
3. CDN for static assets
4. Server optimization (PHP-FPM tuning)

These provide more impact than SPA navigation for most apps.

---

## Alternative: Livewire (Easier Migration)

If you want reactive components without learning React/Vue, consider **Livewire**:

```php
// Livewire component
class ProductsTable extends Component
{
    public $search = '';
    
    public function render()
    {
        return view('livewire.products-table', [
            'products' => Product::where('name', 'like', "%{$this->search}%")->paginate(10)
        ]);
    }
}
```

```html
<!-- Blade view -->
<div>
    <input wire:model.debounce.300ms="search" type="text">
    <table>
        @foreach($products as $product)
            <tr>
                <td>{{ $product->name }}</td>
            </tr>
        @endforeach
    </table>
</div>
```

Livewire:
- ✅ Uses Blade (no React/Vue to learn)
- ✅ Incremental adoption
- ✅ Works with existing jQuery
- ❌ Not a full SPA
- ❌ More server round-trips

---

## Conclusion

**Inertia.js migration is a significant undertaking** (6-10 weeks for your app). It's worth it if:
1. You're planning a major redesign anyway
2. You have React/Vue expertise on the team
3. SPA experience is a critical requirement

For now, the **link prefetching** approach gives you faster navigation with zero migration effort.
