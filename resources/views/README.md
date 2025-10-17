# View Structure Documentation

## 📁 Struktur Folder Views

```
resources/views/
├── layouts/
│   ├── app.blade.php          # Main layout template
│   ├── guest.blade.php        # Guest layout (login, register)
│   ├── navigation.blade.php   # Navigation component
│   └── partials/              # Layout partials
│       ├── head.blade.php     # Meta tags, CSS, title
│       ├── navbar.blade.php   # Top navigation bar
│       ├── sidebar.blade.php  # Sidebar navigation
│       ├── footer.blade.php   # Footer content
│       └── scripts.blade.php  # JavaScript files
├── components/                # Reusable components
│   ├── alert.blade.php        # Alert component
│   ├── badge.blade.php        # Badge component
│   ├── button.blade.php       # Button component
│   └── card.blade.php         # Card component
├── auth/                      # Authentication views
│   ├── login.blade.php
│   ├── register.blade.php
│   └── ...
├── dashboard.blade.php        # Dashboard page
├── welcome.blade.php          # Welcome page
└── README.md                  # This documentation
```

## 🎯 Best Practices

### 1. **Layout Structure**
- **`app.blade.php`**: Main layout untuk authenticated users
- **`guest.blade.php`**: Layout untuk halaman login/register
- **Partials**: Komponen yang dapat digunakan ulang

### 2. **Component Usage**

#### Card Component
```blade
<x-card title="Card Title" subtitle="Card Subtitle" class="mb-3">
    <p>Card content goes here</p>
</x-card>
```

#### Button Component
```blade
<x-button variant="primary" size="lg" icon="ri-add-line">
    Add New Item
</x-button>

<x-button variant="outline-danger" href="/delete" target="_blank">
    Delete
</x-button>
```

#### Alert Component
```blade
<x-alert type="success" dismissible="true" icon="ri-check-line">
    Success message here!
</x-alert>
```

#### Badge Component
```blade
<x-badge variant="success" pill="true">Active</x-badge>
<x-badge variant="warning" size="sm">Pending</x-badge>
```

### 3. **Layout Usage**

#### Main Layout
```blade
@extends('layouts.app')

@section('content')
    <h1>Page Content</h1>
@endsection

@push('styles')
    <style>/* Custom CSS */</style>
@endpush

@push('scripts')
    <script>/* Custom JS */</script>
@endpush
```

#### Guest Layout
```blade
@extends('layouts.guest')

@section('content')
    <div class="login-form">
        <!-- Login form content -->
    </div>
@endsection
```

### 4. **Variable Passing**

#### Page Title & Meta
```php
// In Controller
return view('dashboard', [
    'pageTitle' => 'Dashboard - ELP APP',
    'metaDescription' => 'Dashboard overview for ELP application',
    'metaAuthor' => 'ELP Team'
]);
```

#### Component Props
```blade
<x-card 
    title="User Profile" 
    subtitle="Manage user information"
    class="mb-4"
    :showHeader="true"
    :showFooter="false">
    <!-- Content -->
</x-card>
```

## 🔧 Component Props

### Card Component
- `title`: Card title
- `subtitle`: Card subtitle
- `class`: Additional CSS classes
- `headerClass`: Header CSS classes
- `bodyClass`: Body CSS classes
- `footerClass`: Footer CSS classes
- `showHeader`: Show/hide header (default: true)
- `showFooter`: Show/hide footer (default: false)

### Button Component
- `type`: Button type (button, submit, reset)
- `variant`: Button variant (primary, secondary, success, danger, warning, info, light, dark)
- `size`: Button size (sm, md, lg)
- `outline`: Outline style (true/false)
- `disabled`: Disabled state (true/false)
- `href`: Link URL (makes it an anchor tag)
- `target`: Link target (_blank, _self, etc.)
- `icon`: Icon class
- `iconPosition`: Icon position (left, right)

### Alert Component
- `type`: Alert type (success, danger, warning, info, primary, secondary, light, dark)
- `dismissible`: Dismissible alert (true/false)
- `icon`: Custom icon class

### Badge Component
- `variant`: Badge variant (primary, secondary, success, danger, warning, info, light, dark)
- `size`: Badge size (sm, md, lg)
- `pill`: Pill style (true/false)
- `dot`: Dot style (true/false)

## 📝 Naming Conventions

### Files
- **Layouts**: `kebab-case.blade.php` (app.blade.php, guest.blade.php)
- **Components**: `kebab-case.blade.php` (user-card.blade.php, data-table.blade.php)
- **Partials**: `kebab-case.blade.php` (sidebar.blade.php, navbar.blade.php)

### Variables
- **camelCase**: `pageTitle`, `metaDescription`, `showHeader`
- **kebab-case**: CSS classes, HTML attributes

### Routes
- **camelCase**: `userData`, `exportExcel`, `generatePdf`

## 🚀 Usage Examples

### Creating a New Page
1. Create view file: `resources/views/pages/users.blade.php`
2. Extend layout: `@extends('layouts.app')`
3. Add content: `@section('content')`
4. Add route in `routes/web.php`

### Creating a New Component
1. Create component: `resources/views/components/data-table.blade.php`
2. Use props: `@props(['data', 'columns'])`
3. Use in views: `<x-data-table :data="$users" :columns="['name', 'email']" />`

### Adding Custom Styles/Scripts
```blade
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/custom.js') }}"></script>
@endpush
```

## 📋 Checklist

- ✅ Layouts terpisah (app, guest)
- ✅ Partials untuk komponen layout
- ✅ Reusable components
- ✅ Consistent naming conventions
- ✅ camelCase untuk variables
- ✅ Proper prop handling
- ✅ Stack untuk custom assets
- ✅ Documentation lengkap
