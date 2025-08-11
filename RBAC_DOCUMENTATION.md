# Laravel Role-Based Access Control (RBAC) Documentation

## Overview
This Laravel application implements a complete authentication and role-based access control system using best practices.

## Features
- User authentication (login/register)
- Role management
- Permission management
- Role-based middleware
- Permission-based middleware
- User-role relationships

## Default Credentials
- **Admin User**: admin@example.com / password

## Roles
1. **Admin**: Full system access
2. **Manager**: Limited administrative access
3. **User**: Regular user access

## Permissions
- users.create, users.read, users.update, users.delete
- roles.create, roles.read, roles.update, roles.delete
- permissions.create, permissions.read, permissions.update, permissions.delete

## Usage

### Protecting Routes with Roles
```php
// Single role
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Admin only routes
});

// Multiple roles
Route::middleware(['auth', 'role:admin,manager'])->group(function () {
    // Admin or Manager routes
});
```

### Protecting Routes with Permissions
```php
Route::middleware(['auth', 'permission:users.create'])->group(function () {
    // Routes requiring users.create permission
});
```

### Checking Roles in Blade Templates
```blade
@if(Auth::user()->hasRole('admin'))
    // Admin content
@endif

@if(Auth::user()->hasRole(['admin', 'manager']))
    // Admin or Manager content
@endif
```

### Checking Permissions in Blade Templates
```blade
@if(Auth::user()->hasPermission('users.create'))
    // Show create button
@endif
```

### Managing Users in Code
```php
// Assign role to user
$user->assignRole('admin');
$user->assignRole($roleObject);

// Remove role from user
$user->removeRole('admin');

// Check if user has role
if ($user->hasRole('admin')) {
    // User is admin
}

// Check if user has permission
if ($user->hasPermission('users.create')) {
    // User can create users
}
```

## Database Structure
- **users**: Standard Laravel users table
- **roles**: Store role information (name, display_name, description)
- **permissions**: Store permission information (name, display_name, description)
- **role_user**: Pivot table for user-role relationships
- **permission_role**: Pivot table for role-permission relationships

## Middleware
- **CheckRole**: Validates user has required role(s)
- **CheckPermission**: Validates user has required permission

## Next Steps
1. Create UI for managing roles and permissions
2. Add more granular permissions
3. Implement permission caching for better performance
4. Add audit logging for role/permission changes