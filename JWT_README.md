# JWT Authentication System for Camp Ceylon

This project now includes a comprehensive JWT (JSON Web Token) authentication system that provides secure, stateless authentication for your camping booking application.

## Features

- **JWT Token Generation**: Secure token creation with configurable expiration times
- **Token Refresh**: Automatic token refresh mechanism to maintain user sessions
- **Role-based Access Control**: Support for different user roles (user, owner, admin)
- **Cookie-based Storage**: HTTP-only cookies for secure token storage
- **API Endpoints**: RESTful API for authentication operations
- **Frontend Integration**: JavaScript library for easy frontend integration
- **Backward Compatibility**: Maintains existing session-based authentication

## File Structure

```
libs/
├── JWT.php              # Core JWT implementation
├── jwt_config.php       # JWT configuration and helper functions
└── jwt_middleware.php    # Authentication middleware

api/
└── auth.php             # Authentication API endpoints

JS/
└── jwt-auth.js          # Frontend JWT authentication library

jwt-demo.html            # Demo page showing JWT usage
```

## Configuration

### 1. JWT Secret Key

**IMPORTANT**: Change the secret key in `libs/jwt_config.php`:

```php
define('JWT_SECRET_KEY', 'your-super-secret-jwt-key-change-this-in-production-2024');
```

Generate a secure key using:
```bash
openssl rand -base64 32
```

### 2. Token Expiration Times

Configure token expiration in `libs/jwt_config.php`:

```php
define('JWT_ACCESS_TOKEN_EXPIRE', 3600);   // 1 hour
define('JWT_REFRESH_TOKEN_EXPIRE', 604800); // 7 days
```

### 3. Cookie Settings

Configure cookie security settings:

```php
define('JWT_COOKIE_SECURE', false); // Set to true in production with HTTPS
define('JWT_COOKIE_HTTPONLY', true);
define('JWT_COOKIE_SAMESITE', 'Strict');
```

## Usage

### Backend (PHP)

#### 1. Protecting Pages

Replace session-based authentication with JWT:

```php
// Old way (session-based)
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// New way (JWT-based)
require_once 'libs/jwt_middleware.php';
$user = requireJWT(); // Redirects to login if not authenticated
```

#### 2. Role-based Protection

```php
// Admin only
$user = requireJWTAdmin();

// Owner or Admin
$user = requireJWTOwner();

// Specific roles
$user = requireJWTRole(['admin', 'owner']);
```

#### 3. Optional Authentication

```php
// Check if user is authenticated without redirecting
$user = optionalJWT();
if ($user) {
    // User is logged in
    echo "Welcome, " . $user['full_name'];
}
```

#### 4. API Endpoints

The system provides these API endpoints:

- `GET api/auth.php?action=validate` - Validate current token
- `POST api/auth.php?action=refresh` - Refresh access token
- `POST api/auth.php?action=logout` - Logout user
- `GET api/auth.php?action=me` - Get current user info

### Frontend (JavaScript)

#### 1. Include the JWT Library

```html
<script src="JS/jwt-auth.js"></script>
```

#### 2. Login

```javascript
try {
    const result = await login('username', 'password');
    console.log('Login successful:', result);
} catch (error) {
    console.error('Login failed:', error.message);
}
```

#### 3. Register

```javascript
const userData = {
    full_name: 'John Doe',
    username: 'johndoe',
    email: 'john@example.com',
    password: 'password123',
    role: 'user'
};

try {
    const result = await register(userData);
    console.log('Registration successful:', result);
} catch (error) {
    console.error('Registration failed:', error.message);
}
```

#### 4. Logout

```javascript
await logout();
```

#### 5. Check Authentication Status

```javascript
if (isAuthenticated()) {
    const user = getCurrentUser();
    console.log('Current user:', user);
}

// Check roles
if (isAdmin()) {
    console.log('User is admin');
}

if (isOwner()) {
    console.log('User is owner or admin');
}
```

#### 6. Make Authenticated API Calls

```javascript
// Using the built-in authenticated fetch
const response = await jwtAuth.authenticatedFetch('your-api-endpoint.php', {
    method: 'POST',
    body: JSON.stringify({ data: 'example' })
});

// Or using the API call method
const result = await jwtAuth.apiCall('me');
```

#### 7. UI Updates

The JWT library automatically updates UI elements with these classes:

- `.login-only` - Show when user is not logged in
- `.logout-only` - Show when user is logged in
- `.admin-only` - Show only for admin users
- `.owner-only` - Show for owner and admin users
- `.user-info[data-field="username"]` - Display user data

```html
<!-- Login button (hidden when logged in) -->
<button class="login-only">Login</button>

<!-- User menu (hidden when not logged in) -->
<div class="logout-only">
    <span class="user-info" data-field="full_name"></span>
    <button onclick="logout()">Logout</button>
</div>

<!-- Admin panel (hidden for non-admins) -->
<div class="admin-only">Admin Panel</div>
```

## Migration from Session-based Authentication

### 1. Update Login Pages

The `login.php` and `signup.php` files have been updated to generate JWT tokens while maintaining backward compatibility with sessions.

### 2. Update Protected Pages

Replace session checks with JWT middleware:

```php
// Before
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// After
require_once 'libs/jwt_middleware.php';
$user = requireJWT();
```

### 3. Update User Data Access

Replace session variables with JWT user data:

```php
// Before
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// After
$user_id = $user['user_id'];
$username = $user['username'];
```

## Security Features

1. **HTTP-only Cookies**: Tokens are stored in HTTP-only cookies to prevent XSS attacks
2. **Token Expiration**: Short-lived access tokens with longer-lived refresh tokens
3. **Automatic Refresh**: Tokens are automatically refreshed before expiration
4. **Secure Headers**: Proper CORS and security headers
5. **Role Validation**: Server-side role validation for all protected routes

## Testing

Visit `jwt-demo.html` to test the JWT authentication system. This demo page includes:

- Login/logout functionality
- Token validation testing
- Role-based content display
- API endpoint testing

## Troubleshooting

### Common Issues

1. **Token Expired**: The system automatically refreshes tokens, but if refresh fails, users will be redirected to login
2. **CORS Issues**: Ensure your server is configured to handle CORS requests for API endpoints
3. **Cookie Issues**: Make sure cookies are enabled and the domain/path settings are correct

### Debug Mode

Enable debug mode by adding this to your PHP files:

```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

## Production Considerations

1. **Change Secret Key**: Use a strong, unique secret key
2. **Enable HTTPS**: Set `JWT_COOKIE_SECURE` to `true`
3. **Set Proper CORS**: Configure CORS headers for your domain
4. **Monitor Token Usage**: Log authentication events for security monitoring
5. **Rate Limiting**: Implement rate limiting for login attempts

## API Reference

### JWT Configuration Functions

- `generateJWTToken($user)` - Generate access token
- `generateRefreshToken($user)` - Generate refresh token
- `verifyJWTToken($token)` - Verify and decode token
- `setJWTTokenCookie($token)` - Set token cookie
- `clearJWTTokenCookie()` - Clear token cookie

### Middleware Functions

- `requireJWT()` - Require authentication
- `requireJWTAdmin()` - Require admin role
- `requireJWTOwner()` - Require owner/admin role
- `requireJWTRole($roles)` - Require specific roles
- `optionalJWT()` - Optional authentication
- `jwtLogout()` - Logout and clear tokens

### Frontend Functions

- `login(username, password)` - Login user
- `register(userData)` - Register user
- `logout()` - Logout user
- `isAuthenticated()` - Check auth status
- `getCurrentUser()` - Get current user
- `hasRole(role)` - Check user role
- `isAdmin()` - Check if admin
- `isOwner()` - Check if owner/admin

This JWT authentication system provides a robust, secure, and scalable authentication solution for your Camp Ceylon application.
