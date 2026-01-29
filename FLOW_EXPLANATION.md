# Complete Flow: Registration → Email Verification → Login → Dashboard

This document explains the **complete flow** from user registration to accessing the dashboard, going through every file, session management, flash messages, and why each step happens.

---

## 📋 Table of Contents
1. [Registration Flow](#1-registration-flow)
2. [Email Verification Flow](#2-email-verification-flow)
3. [Login Flow](#3-login-flow)
4. [Dashboard Access Flow](#4-dashboard-access-flow)
5. [Session Management Explained](#session-management-explained)
6. [Flash Messages Explained](#flash-messages-explained)

---

## 1. Registration Flow

### Step 1: User visits `public/register.php`

**File:** `public/register.php`
```php
<?php
require_once __DIR__ . '/../backend/controllers/AuthController.php';

$controller = new AuthController();
$controller->register();
```

**What happens:**
- This is the **entry point** (public-facing PHP file)
- It creates an `AuthController` instance and calls `register()`
- **No session started yet** - we're just loading the controller

---

### Step 2: `AuthController::register()` - GET Request (First Visit)

**File:** `backend/controllers/AuthController.php` (lines 60-64)

**What happens:**
```php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $this->showRegister();
    return;
}
```

- Since it's a **GET request** (user just visiting the page), we show the registration form
- Calls `showRegister()` which includes the view file

---

### Step 3: Display Registration Form

**File:** `backend/controllers/AuthController.php` (lines 312-315)
```php
private function showRegister(): void
{
    require __DIR__ . '/../../frontend/views/auth/register.php';
}
```

**File:** `frontend/views/auth/register.php`

**What happens:**
1. **Session starts** (line 2-4):
   ```php
   if (session_status() === PHP_SESSION_NONE) {
       session_start();
   }
   ```
   - **Why?** We need the session to check for flash messages (errors/success from previous attempts)
   - The view checks `$_SESSION['flash']` to display any messages

2. **Flash messages displayed** (lines 23-42):
   - If there's an error from a previous failed registration, it shows here
   - After displaying, it **unset()** the flash message (so it only shows once)

3. **HTML form rendered** (lines 44-81):
   - Form submits to `register.php` via POST
   - Fields: name (optional), email, password

---

### Step 4: User Submits Form - POST Request

**File:** `backend/controllers/AuthController.php` (lines 67-118)

**What happens:**

1. **Validation** (lines 71-84):
   ```php
   $email = trim($_POST['email'] ?? '');
   $password = $_POST['password'] ?? '';
   $name = trim($_POST['name'] ?? '');
   
   if ($email === '' || $password === '') {
       $this->setFlash('error', 'Email and password are required.');
       $this->redirect('register.php');
   }
   ```
   - Validates email format
   - Checks if email already exists in database
   - If validation fails, sets a **flash message** and redirects back

2. **User Registration** (line 86):
   ```php
   $userId = $this->users->register($email, $password, $name !== '' ? $name : null);
   ```
   - Calls `UserService::register()`

---

### Step 5: `UserService::register()` - Business Logic

**File:** `backend/services/UserService.php` (lines 14-26)

**What happens:**
```php
public function register(string $email, string $password, ?string $name = null, string $role = 'user'): int
{
    $user = new User([
        'email' => $email,
        'password' => password_hash($password, PASSWORD_DEFAULT), // 🔐 Hash password
        'role' => $role,
        'is_verified' => 0, // ❌ Not verified yet
        'verification_code' => $this->generateVerificationCode(), // 🔑 Generate 6-digit code
        'name' => $name,
    ]);

    return $this->users->create($user); // Save to database
}
```

- **Password hashing**: Uses `password_hash()` with `PASSWORD_DEFAULT` (bcrypt)
- **Verification code**: Generates a random 6-digit code (100000-999999)
- **is_verified = 0**: User cannot login until verified
- Returns the new user's ID

---

### Step 6: `UserRepository::create()` - Database Insert

**File:** `backend/repositories/UserRepository.php` (lines 24-44)

**What happens:**
```php
public function create(User $user): int
{
    $pdo = $this->db(); // Gets database connection
    
    $stmt = $pdo->prepare(
        "INSERT INTO users (email, password, role, is_verified, verification_code, name, profile_image)
         VALUES (:email, :password, :role, :is_verified, :verification_code, :name, :profile_image)"
    );
    
    $stmt->execute([...]);
    
    return (int) $pdo->lastInsertId(); // Returns the new user ID
}
```

- Inserts user into `users` table
- Returns the auto-generated user ID

---

### Step 7: Send Verification Email

**File:** `backend/controllers/AuthController.php` (lines 93-117)

**What happens:**
```php
// Get the user to retrieve the verification code
$user = $this->users->getById($userId);

// Send verification email
$emailService = new EmailService();
$emailSent = $emailService->sendVerificationEmail(
    $user->email,
    $user->name ?? $user->email,
    $user->verification_code
);
```

- Retrieves the user (to get the verification code)
- Sends email via `EmailService` (using PHPMailer)

**If email sent successfully:**
```php
$this->startSession(); // 🔓 Start session
$_SESSION['pending_verification_email'] = $user->email; // Store email in session
$_SESSION['verification_mode'] = 'register'; // Mark as registration verification
$this->setFlash('success', 'Account created! Please check your email for the verification code.');
$this->redirect('verify.php'); // Redirect to verification page
```

**Why store email in session?**
- So the verification page knows which email to display
- Prevents user from verifying someone else's account

**Why start session here?**
- We need to store `pending_verification_email` and `verification_mode`
- Flash messages also need a session

---

## 2. Email Verification Flow

### Step 1: User visits `public/verify.php`

**File:** `public/verify.php`
```php
<?php
require_once __DIR__ . '/../backend/controllers/AuthController.php';

$controller = new AuthController();
$controller->verify();
```

---

### Step 2: `AuthController::verify()` - GET Request (First Visit)

**File:** `backend/controllers/AuthController.php` (lines 120-184)

**What happens:**
```php
public function verify(): void
{
    $this->startSession(); // 🔓 Start session (needed for flash messages and mode)
    $mode = $_SESSION['verification_mode'] ?? ($_GET['mode'] ?? 'register');
    // ... validation ...
    
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        $this->showVerify(); // Show verification form
        return;
    }
    // ... POST handling ...
}
```

- **Starts session** to access `$_SESSION['verification_mode']` and `$_SESSION['pending_verification_email']`
- Determines if this is registration verification or password reset verification
- Shows the verification form

---

### Step 3: Display Verification Form

**File:** `frontend/views/auth/verify.php`

**What happens:**
1. **Session starts** (line 2-4)
2. **Reads mode from session** (line 5):
   ```php
   $mode = $_SESSION['verification_mode'] ?? ($_GET['mode'] ?? 'register');
   ```
3. **Displays email** (lines 48-57):
   ```php
   <?php if (isset($_SESSION['pending_verification_email'])): ?>
       <p>We've sent a 6-digit verification code to:</p>
       <p><?php echo htmlspecialchars($_SESSION['pending_verification_email']); ?></p>
   <?php endif; ?>
   ```
   - Shows the email address where the code was sent
4. **Flash messages** (lines 26-45): Shows success/error messages
5. **Form** (lines 65-101): User enters 6-digit code

---

### Step 4: User Submits Verification Code - POST Request

**File:** `backend/controllers/AuthController.php` (lines 134-183)

**What happens:**

1. **Validation** (lines 134-154):
   ```php
   $code = trim($_POST['code'] ?? '');
   
   if ($code === '' || strlen($code) !== 6 || !ctype_digit($code)) {
       $this->setFlash('error', 'Verification code must be 6 digits.');
       $this->redirect('verify.php');
   }
   ```

2. **Verify Code** (line 176):
   ```php
   if ($this->users->verifyEmailByCode($code)) {
       unset($_SESSION['pending_verification_email'], $_SESSION['verification_mode']);
       $this->setFlash('success', 'Email verified successfully! You can now log in.');
       $this->redirect('login.php');
   }
   ```

---

### Step 5: `UserService::verifyEmailByCode()` - Verify in Database

**File:** `backend/services/UserService.php` (lines 28-31)
```php
public function verifyEmailByCode(string $code): bool
{
    return $this->users->verifyByCode($code);
}
```

**File:** `backend/repositories/UserRepository.php` (lines 88-99)
```php
public function verifyByCode(string $code): bool
{
    $pdo = $this->db();
    
    $stmt = $pdo->prepare(
        "UPDATE users SET is_verified = 1, verification_code = NULL
         WHERE verification_code = :code AND is_verified = 0"
    );
    
    $stmt->execute(['code' => $code]);
    
    return $stmt->rowCount() > 0; // Returns true if a row was updated
}
```

**What happens:**
- Updates `is_verified = 1` and clears `verification_code` in database
- Only updates if `is_verified = 0` (prevents re-verification)
- Returns `true` if a user was updated

**After successful verification:**
- **Clears session variables**: `unset($_SESSION['pending_verification_email'], $_SESSION['verification_mode'])`
- **Sets flash message**: Success message
- **Redirects to login**: `login.php`

---

## 3. Login Flow

### Step 1: User visits `public/login.php`

**File:** `public/login.php`
```php
<?php
require_once __DIR__ . '/../backend/controllers/AuthController.php';

$controller = new AuthController();
$controller->login();
```

---

### Step 2: `AuthController::login()` - GET Request (First Visit)

**File:** `backend/controllers/AuthController.php` (lines 15-58)

**What happens:**
```php
public function login(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        if ($this->attemptRememberLogin()) { // 🔍 Check "Remember Me" cookie
            $this->redirectByRole($_SESSION['role'] ?? null);
        }
        $this->showLogin(); // Show login form
        return;
    }
    // ... POST handling ...
}
```

**"Remember Me" Check:**
- If user has a `remember_token` cookie, tries to auto-login
- If successful, redirects to dashboard (skips login form)
- If no cookie or invalid, shows login form

---

### Step 3: Display Login Form

**File:** `frontend/views/auth/login.php`

**What happens:**
1. **Session starts** (line 2-4)
2. **Flash messages** (lines 23-42): Shows success/error messages
3. **Form** (lines 44-78): Email, password, "Remember me" checkbox

---

### Step 4: User Submits Login - POST Request

**File:** `backend/controllers/AuthController.php` (lines 25-58)

**What happens:**

1. **Get form data** (lines 25-27):
   ```php
   $email = trim($_POST['email'] ?? '');
   $password = $_POST['password'] ?? '';
   $remember = isset($_POST['remember']); // "Remember me" checkbox
   ```

2. **Validation** (lines 29-32):
   ```php
   if ($email === '' || $password === '') {
       $this->setFlash('error', 'Email and password are required.');
       $this->redirect('login.php');
   }
   ```

3. **Get user from database** (line 34):
   ```php
   $user = $this->users->getByEmail($email);
   ```

4. **Verify password** (line 36):
   ```php
   if (!$user || !password_verify($password, $user->password)) {
       $this->setFlash('error', 'Invalid credentials.');
       $this->redirect('login.php');
   }
   ```
   - `password_verify()` compares plain password with hashed password from database
   - Returns `false` if user doesn't exist or password doesn't match

5. **Check if verified** (lines 41-44):
   ```php
   if ((int) $user->is_verified !== 1) {
       $this->setFlash('error', 'Please verify your email first.');
       $this->redirect('login.php');
   }
   ```

6. **Establish session** (line 46):
   ```php
   $this->establishSession($user);
   ```

---

### Step 5: `establishSession()` - Create User Session

**File:** `backend/controllers/AuthController.php` (lines 336-343)
```php
private function establishSession(User $user): void
{
    $this->startSession(); // 🔓 Start session
    $_SESSION['user_id'] = $user->id; // Store user ID
    $_SESSION['role'] = $user->role; // Store role (user/admin)
    $_SESSION['email'] = $user->email; // Store email
    $_SESSION['last_activity'] = time(); // Track last activity
}
```

**What happens:**
- **Starts session** (if not already started)
- **Stores user data in `$_SESSION`**:
  - `user_id`: Used to identify the logged-in user
  - `role`: Used for authorization (user vs admin)
  - `email`: For display purposes
  - `last_activity`: Can be used for session timeout

**Why store in session?**
- PHP sessions are stored server-side (secure)
- Session ID is sent as a cookie to the browser
- On each request, PHP automatically loads the session data
- This is how we know "who is logged in"

---

### Step 6: "Remember Me" Token (Optional)

**File:** `backend/controllers/AuthController.php` (lines 48-55)

**If user checked "Remember me":**
```php
if ($remember) {
    $token = bin2hex(random_bytes(32)); // Generate random 64-character token
    $tokenHash = hash('sha256', $token); // Hash it (never store plain token in DB)
    $expiresAt = date('Y-m-d H:i:s', time() + 60 * 60 * 24 * 30); // 30 days from now
    
    $this->users->storeRememberToken((int) $user->id, $tokenHash, $expiresAt);
    setcookie('remember_token', $token, time() + 60 * 60 * 24 * 30, '/', '', false, true);
}
```

**What happens:**
1. **Generate token**: Random 64-character string
2. **Hash token**: Store hash in database (never store plain token)
3. **Store in database**: `remember_tokens` table
4. **Set cookie**: Send plain token to browser as a cookie (expires in 30 days)

**Why hash the token?**
- If database is compromised, attacker can't use the tokens
- Only the plain token in the cookie can be used

**How "Remember Me" works:**
- On next visit, browser sends `remember_token` cookie
- Server hashes it and looks it up in database
- If found and not expired, auto-login the user

---

### Step 7: Redirect by Role

**File:** `backend/controllers/AuthController.php` (lines 345-352)
```php
private function redirectByRole(?string $role): void
{
    if ($role === 'admin') {
        $this->redirect('admin/users.php'); // Admin goes to admin dashboard
    }
    
    $this->redirect('profile.php'); // Regular user goes to profile
}
```

**What happens:**
- **Admin** → Redirected to `admin/users.php`
- **Regular user** → Redirected to `profile.php`

---

## 4. Dashboard Access Flow

### Step 1: User visits `public/profile.php`

**File:** `public/profile.php`
```php
<?php
require_once __DIR__ . '/../backend/middleware/auth.php';
require_once __DIR__ . '/../backend/controllers/UserController.php';

require_role('user'); // 🔒 Check if user is logged in and has 'user' role

$controller = new UserController();
$controller->profile();
```

---

### Step 2: `require_role('user')` - Authentication Check

**File:** `backend/middleware/auth.php` (lines 15-23)
```php
function require_role(string $role): void
{
    require_auth(); // First check if logged in
    
    if (empty($_SESSION['role']) || $_SESSION['role'] !== $role) {
        header('Location: index.php');
        exit;
    }
}
```

**File:** `backend/middleware/auth.php` (lines 3-13)
```php
function require_auth(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start(); // 🔓 Start session to check $_SESSION
    }
    
    if (empty($_SESSION['user_id'])) {
        header('Location: login.php'); // Redirect to login if not logged in
        exit;
    }
}
```

**What happens:**
1. **Starts session** (if not already started)
2. **Checks `$_SESSION['user_id']`**:
   - If empty → User not logged in → Redirect to `login.php`
   - If exists → User is logged in → Continue
3. **Checks `$_SESSION['role']`**:
   - If role doesn't match → Redirect to `index.php`
   - If role matches → Continue

**Why check on every page?**
- Sessions can expire
- User might have logged out in another tab
- Prevents unauthorized access

---

### Step 3: `UserController::profile()` - Load Profile

**File:** `backend/controllers/UserController.php` (lines 14-63)

**What happens:**

1. **Start session** (line 16):
   ```php
   $this->startSession();
   ```

2. **Get user ID from session** (line 18):
   ```php
   $userId = (int) ($_SESSION['user_id'] ?? 0);
   ```
   - Gets the logged-in user's ID from session

3. **Get user from database** (line 23):
   ```php
   $user = $this->users->getById($userId);
   ```

4. **If GET request** (lines 28-31):
   ```php
   if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
       require __DIR__ . '/../../frontend/views/profile/profile.php';
       return;
   }
   ```
   - Shows the profile page

---

### Step 4: Display Profile Page

**File:** `frontend/views/profile/profile.php`

**What happens:**
1. **Session starts** (line 2-4)
2. **Flash messages** (lines 33-52): Shows success/error messages
3. **User data displayed** (lines 56-73):
   - Profile image or initial
   - Name and email
4. **Form** (lines 75-109): Update name and profile image

**The `$user` variable:**
- Passed from `UserController::profile()`
- Contains user data from database
- Used to populate form fields

---

## Session Management Explained

### When do we start sessions?

1. **Registration (after email sent)**:
   - Need to store `pending_verification_email` and `verification_mode`
   - Need session for flash messages

2. **Verification page**:
   - Need to read `pending_verification_email` and `verification_mode`
   - Need session for flash messages

3. **Login (after successful login)**:
   - Need to store `user_id`, `role`, `email`, `last_activity`
   - This is the **main session** that keeps user logged in

4. **Every protected page**:
   - Need to check `$_SESSION['user_id']` to verify user is logged in
   - Middleware (`require_auth()`) starts session if needed

5. **Views that display flash messages**:
   - Need to read `$_SESSION['flash']`

### When do we kill sessions?

**Only on logout:**
```php
public function logout(): void
{
    $this->startSession();
    
    // Delete "Remember Me" token
    if (!empty($_COOKIE['remember_token'])) {
        $tokenHash = hash('sha256', $_COOKIE['remember_token']);
        $this->users->deleteRememberToken($tokenHash);
        setcookie('remember_token', '', time() - 3600, '/', '', false, true);
    }
    
    $_SESSION = []; // Clear all session data
    session_destroy(); // Destroy the session
    
    $this->redirect('login.php');
}
```

**Why destroy session on logout?**
- Prevents session hijacking
- Ensures user is fully logged out
- Clears all session data

**Sessions persist until:**
- User logs out
- Session expires (default: 24 minutes of inactivity)
- Browser is closed (if session cookie is not persistent)

---

## Flash Messages Explained

### What are flash messages?

**Flash messages** are temporary messages (success/error) that:
- Are stored in `$_SESSION['flash']`
- Are displayed **once** on the next page load
- Are automatically deleted after being displayed

### How they work:

**Setting a flash message:**
```php
private function setFlash(string $key, string $message): void
{
    $this->startSession();
    $_SESSION['flash'][$key] = $message; // Store in session
}
```

**Example:**
```php
$this->setFlash('error', 'Invalid credentials.');
$this->redirect('login.php');
```

**Displaying flash messages (in view):**
```php
<?php if (isset($_SESSION['flash']['error'])): ?>
    <div class="flash-message error">
        <?php
        echo htmlspecialchars($_SESSION['flash']['error']);
        unset($_SESSION['flash']['error']); // Delete after displaying
        ?>
    </div>
<?php endif; ?>
```

**Why use flash messages?**
- After a redirect, you can't use regular variables (new request)
- Session persists across redirects
- User sees feedback (success/error) after form submission

**Flow example:**
1. User submits login with wrong password
2. `AuthController::login()` sets `$_SESSION['flash']['error'] = 'Invalid credentials.'`
3. Redirects to `login.php`
4. `login.php` loads view
5. View displays the error message
6. View deletes the flash message (`unset()`)
7. On next page load, message is gone

---

## Complete Flow Diagram

```
1. REGISTRATION
   ┌─────────────────┐
   │ public/register.php │
   └────────┬──────────┘
            │
            ▼
   ┌─────────────────────────┐
   │ AuthController::register() │
   └────────┬──────────────────┘
            │
            ├─ GET → showRegister() → frontend/views/auth/register.php
            │
            └─ POST → UserService::register()
                      │
                      ▼
               UserRepository::create() → Database INSERT
                      │
                      ▼
               EmailService::sendVerificationEmail()
                      │
                      ▼
               Start Session
               Store: pending_verification_email, verification_mode
               Set Flash: success
               Redirect → verify.php

2. EMAIL VERIFICATION
   ┌─────────────────┐
   │ public/verify.php │
   └────────┬──────────┘
            │
            ▼
   ┌─────────────────────────┐
   │ AuthController::verify() │
   └────────┬──────────────────┘
            │
            ├─ GET → showVerify() → frontend/views/auth/verify.php
            │
            └─ POST → UserService::verifyEmailByCode()
                      │
                      ▼
               UserRepository::verifyByCode() → Database UPDATE
                      │
                      ▼
               Clear Session Variables
               Set Flash: success
               Redirect → login.php

3. LOGIN
   ┌─────────────────┐
   │ public/login.php │
   └────────┬──────────┘
            │
            ▼
   ┌─────────────────────────┐
   │ AuthController::login() │
   └────────┬──────────────────┘
            │
            ├─ GET → Check remember_token cookie
            │       │
            │       ├─ Valid → establishSession() → redirectByRole()
            │       │
            │       └─ Invalid → showLogin() → frontend/views/auth/login.php
            │
            └─ POST → Validate credentials
                      │
                      ├─ Invalid → Set Flash: error → Redirect → login.php
                      │
                      └─ Valid → establishSession()
                                  │
                                  ├─ Store: user_id, role, email, last_activity
                                  │
                                  ├─ If "Remember Me" → Store token in DB + Cookie
                                  │
                                  └─ redirectByRole()
                                      │
                                      ├─ admin → admin/users.php
                                      │
                                      └─ user → profile.php

4. DASHBOARD ACCESS
   ┌─────────────────┐
   │ public/profile.php │
   └────────┬──────────┘
            │
            ▼
   ┌─────────────────────────┐
   │ require_role('user') │
   └────────┬──────────────────┘
            │
            ▼
   ┌─────────────────────────┐
   │ require_auth() │
   └────────┬──────────────────┘
            │
            ├─ No Session → Redirect → login.php
            │
            └─ Has Session → Check $_SESSION['user_id']
                            │
                            ├─ Empty → Redirect → login.php
                            │
                            └─ Exists → Check $_SESSION['role']
                                        │
                                        ├─ Doesn't match → Redirect → index.php
                                        │
                                        └─ Matches → UserController::profile()
                                                      │
                                                      ▼
                                            Get user from database
                                                      │
                                                      ▼
                                            frontend/views/profile/profile.php
```

---

## Key Concepts Summary

### Sessions
- **Purpose**: Keep user logged in across page requests
- **Storage**: Server-side (secure)
- **Cookie**: Session ID sent to browser
- **When started**: On login, when storing data, when checking auth
- **When destroyed**: On logout only

### Flash Messages
- **Purpose**: Show temporary success/error messages after redirects
- **Storage**: `$_SESSION['flash']`
- **Lifecycle**: Set → Redirect → Display → Delete
- **Why needed**: Can't use regular variables after redirect

### Authentication Flow
1. User logs in → Session created with `user_id`
2. On each protected page → Check `$_SESSION['user_id']`
3. If missing → Redirect to login
4. If present → Allow access

### Authorization Flow
1. Check if logged in (`require_auth()`)
2. Check if role matches (`require_role()`)
3. If role doesn't match → Redirect
4. If role matches → Allow access

---

This is the complete flow from registration to dashboard! Every file, every session start, every redirect, and why it all happens. 🎯
