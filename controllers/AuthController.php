<?php
/**
 * Authentication Controller
 */

declare(strict_types=1);

namespace EnriKlassroom\Controllers;

use EnriKlassroom\Core\Auth;
use EnriKlassroom\Core\Session;
use EnriKlassroom\Core\CSRF;
use EnriKlassroom\Core\Validator;
use EnriKlassroom\Core\Response;
use EnriKlassroom\Models\User;
use EnriKlassroom\Models\AuditLog;
use EnriKlassroom\Middleware\RateLimiter;

class AuthController
{
    /**
     * Process User Login
     */
    public static function login(): void
    {
        if (Auth::check()) {
            Response::redirect('dashboard.php');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        // 1. Check failed-login IP rate limit before processing
        if (RateLimiter::tooManyAttempts('login_ip', 20, 900)) {
            Response::abort(429, 'Too Many Requests: Too many failed sign-in attempts from your network. Please wait 15 minutes.');
        }

        // 2. Validate CSRF Token
        if (!CSRF::validateRequest()) {
            Session::setFlash('error', 'Security token expired or invalid. Please try submitting again.');
            Response::redirect('login.php');
        }

        // Pre-normalize shorthand credentials strictly in dev+debug mode
        $isDevDemo = (env('APP_ENV', 'production') === 'development') && (env('APP_DEBUG', false) === true);
        if ($isDevDemo && isset($_POST['email']) && is_string($_POST['email']) && strtolower(trim($_POST['email'])) === 'admin') {
            $_POST['email'] = 'admin@test.com';
        }

        // 3. Validate Inputs
        $validator = Validator::make($_POST)
            ->required('email')
            ->email('email')
            ->required('password');

        if ($validator->fails()) {
            Session::setFlash('error', $validator->first('email') ?: $validator->first('password'));
            Response::redirect('login.php');
        }

        $email = strtolower(trim((string)$_POST['email']));
        $password = (string)$_POST['password'];
        $acctKey = 'login_acct:' . substr(hash('sha256', $email), 0, 24);

        if (RateLimiter::tooManyAttempts($acctKey, 8, 900)) {
            AuditLog::record(null, 'LOGIN_RATE_LIMITED', 'USER', null, "Account rate limit triggered for: {$email}");
            Response::abort(429, 'Too Many Requests: This account is temporarily locked due to repeated failed login attempts.');
        }

        // 4. Authenticate User strictly against bcrypt hash
        $user = User::findByEmail($email);
        $validPassword = ($user !== null) && password_verify($password, $user['password_hash']);

        if (!$user || !$validPassword) {
            RateLimiter::hit('login_ip', 900);
            RateLimiter::hit($acctKey, 900);
            AuditLog::record(null, 'LOGIN_FAILED', 'USER', null, "Failed login attempt for email: {$email}");
            Session::setFlash('error', 'Invalid email address or password. Please try again.');
            Response::redirect('login.php');
        }

        // 5. Check Account Status
        if ($user['account_status'] !== 'active') {
            AuditLog::record($user['user_id'], 'LOGIN_BLOCKED_INACTIVE', 'USER', $user['user_id'], "Inactive/suspended login attempt for: {$email}");
            Session::setFlash('error', 'Your account has been deactivated or suspended. Please contact the administrator.');
            Response::redirect('login.php');
        }

        // 6. Clear per-account failure bucket, establish session & redirect
        RateLimiter::clear($acctKey);
        Auth::login($user);
        AuditLog::record($user['user_id'], 'LOGIN_SUCCESS', 'USER', $user['user_id'], "User logged in successfully: {$email}");

        Session::setFlash('success', "Welcome back, {$user['full_name']}!");
        Response::redirect('dashboard.php');
    }

    /**
     * Process Public Student Registration
     * STRICT REQUIREMENT: Only assigns 'shs_student' role
     */
    public static function register(): void
    {
        if (Auth::check()) {
            Response::redirect('dashboard.php');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        // 1. Rate Limiting Check
        RateLimiter::enforce('register');

        // 2. Validate CSRF Token
        if (!CSRF::validateRequest()) {
            Session::setFlash('error', 'Security token expired or invalid. Please try submitting again.');
            Response::redirect('register.php');
        }

        // 3. Validate Form Data
        $validator = Validator::make($_POST)
            ->required('full_name', 'Full Name')
            ->min('full_name', 3, 'Full Name')
            ->required('email', 'Email Address')
            ->email('email', 'Email Address')
            ->required('grade_level', 'Grade Level')
            ->in('grade_level', ['Grade 11', 'Grade 12'], 'Grade Level')
            ->required('section', 'Section')
            ->required('password', 'Password')
            ->min('password', 8, 'Password')
            ->required('password_confirmation', 'Password Confirmation')
            ->matches('password', 'password_confirmation', 'Password', 'Password Confirmation');

        if ($validator->fails()) {
            $firstError = reset($validator->errors())[0];
            Session::setFlash('error', $firstError);
            Response::redirect('register.php');
        }

        $password = (string)$_POST['password'];
        if (!preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
            Session::setFlash('error', 'Password must contain both letters and numbers.');
            Response::redirect('register.php');
        }

        $email = strtolower(trim($_POST['email']));

        // 4. Duplicate Email Prevention
        if (User::findByEmail($email)) {
            Session::setFlash('error', 'An account with that email address already exists. Please log in or use another email.');
            Response::redirect('register.php');
        }

        // 5. Create Student Account
        try {
            $userId = User::createStudent([
                'full_name'   => trim($_POST['full_name']),
                'email'       => $email,
                'password'    => $password,
                'grade_level' => trim($_POST['grade_level']),
                'section'     => trim($_POST['section'])
            ]);

            $newUser = User::findById($userId);
            Auth::login($newUser);

            Session::setFlash('success', "Welcome to EnriKlassroom, {$newUser['full_name']}! Your student account is active.");
            Response::redirect('student-dashboard.php');

        } catch (\Exception $e) {
            error_log("[" . date('Y-m-d H:i:s') . "] Registration Error: " . $e->getMessage() . PHP_EOL, 3, dirname(__DIR__) . '/storage/logs/security.log');
            Session::setFlash('error', 'Could not complete registration. Please verify your details and try again.');
            Response::redirect('register.php');
        }
    }

    /**
     * Log out authenticated user (POST + CSRF required)
     */
    public static function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !CSRF::validateRequest()) {
            Response::abort(405, 'Method Not Allowed: Sign out requires a valid POST request.');
        }

        $userId = Auth::id();
        if ($userId) {
            AuditLog::record($userId, 'USER_LOGOUT', 'USER', $userId, 'User logged out.');
        }

        Auth::logout();
        Session::setFlash('info', 'You have been logged out safely.');
        Response::redirect('login.php');
    }

    /**
     * Initial Administrator Provisioning Setup
     * Disabled automatically once any administrator exists
     */
    public static function setupAdmin(): void
    {
        // Check if an admin already exists
        if (User::hasAnyAdmin()) {
            Response::abort(403, 'Administrator provisioning is disabled because an administrator account already exists.');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        RateLimiter::enforce('register');

        if (!CSRF::validateRequest()) {
            Session::setFlash('error', 'Security token expired.');
            Response::redirect('setup-admin.php');
        }

        $validator = Validator::make($_POST)
            ->required('full_name')
            ->min('full_name', 3)
            ->required('email')
            ->email('email')
            ->required('password')
            ->min('password', 10)
            ->required('password_confirmation')
            ->matches('password', 'password_confirmation');

        if ($validator->fails()) {
            $firstError = reset($validator->errors())[0];
            Session::setFlash('error', $firstError);
            Response::redirect('setup-admin.php');
        }

        $email = strtolower(trim((string)$_POST['email']));

        try {
            $adminId = User::createInitialAdmin([
                'full_name'   => trim((string)$_POST['full_name']),
                'email'       => $email,
                'password'    => (string)$_POST['password'],
                'grade_level' => 'Administration',
                'section'     => 'IT Operations'
            ]);

            $adminUser = User::findById($adminId);
            Auth::login($adminUser);

            Session::setFlash('success', 'Master Administrator account successfully provisioned!');
            Response::redirect('admin-dashboard.php');

        } catch (\DomainException $e) {
            Response::abort(403, $e->getMessage());
        } catch (\InvalidArgumentException $e) {
            Session::setFlash('error', $e->getMessage());
            Response::redirect('setup-admin.php');
        } catch (\Exception $e) {
            error_log("[" . date('Y-m-d H:i:s') . "] SetupAdmin Error: " . $e->getMessage() . PHP_EOL, 3, dirname(__DIR__) . '/storage/logs/security.log');
            $msg = (env('APP_ENV', 'production') === 'development' && env('APP_DEBUG', false) === true)
                ? 'Provisioning error: ' . $e->getMessage()
                : 'Provisioning could not be completed. Please contact support.';
            Session::setFlash('error', $msg);
            Response::redirect('setup-admin.php');
        }
    }
}

