<?php

declare(strict_types=1);

use App\AuthService;
use App\Config;
use App\Csrf;
use App\Database;
use App\RateLimiter;
use App\Session;
use App\UserRepository;
use App\View;

require __DIR__ . '/../src/bootstrap.php';

// Never show stack traces or database details to visitors in production.
ini_set('display_errors', Config::isProduction() ? '0' : '1');

Session::start();
View::sendSecurityHeaders();

$page = $_GET['page'] ?? 'login';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$csrf = Csrf::token($_SESSION);

function redirect(string $page): never
{
    header('Location: ?page=' . rawurlencode($page), true, 303);
    exit;
}

try {
    $pdo = Database::connect();
} catch (PDOException $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    http_response_code(503);
    echo View::render('layout', [
        'title' => 'Service unavailable',
        'content' => '<p class="error">The service is temporarily unavailable. Please try again later.</p>',
        'user' => null,
    ]);
    exit;
}

$auth = new AuthService(new UserRepository($pdo), new RateLimiter($pdo));
$user = Session::user();

// Every state-changing request must carry a valid CSRF token.
if ($method === 'POST' && !Csrf::isValid($_SESSION, $_POST['csrf_token'] ?? null)) {
    http_response_code(419);
    Session::flash('Your session expired. Please try again.');
    redirect($page);
}

switch ($page) {
    case 'register':
        if ($user !== null) {
            redirect('dashboard');
        }
        $errors = [];
        $old = ['full_name' => '', 'email' => ''];
        if ($method === 'POST') {
            $old = [
                'full_name' => (string) ($_POST['full_name'] ?? ''),
                'email' => (string) ($_POST['email'] ?? ''),
            ];
            $result = $auth->register(
                $old['full_name'],
                $old['email'],
                (string) ($_POST['password'] ?? ''),
                (string) ($_POST['confirm_password'] ?? '')
            );
            if ($result['ok']) {
                Session::flash('Account created. You can now log in.');
                redirect('login');
            }
            $errors = $result['errors'];
        }
        $content = View::render('register', compact('errors', 'old', 'csrf'));
        $title = 'Create account';
        break;

    case 'dashboard':
        if ($user === null) {
            Session::flash('Please log in first.');
            redirect('login');
        }
        $content = View::render('dashboard', compact('user', 'csrf'));
        $title = 'Dashboard';
        break;

    case 'logout':
        if ($method === 'POST') {
            Session::destroy();
            Session::start();
            Session::flash('You have been logged out.');
        }
        redirect('login');

    case 'login':
    default:
        if ($user !== null) {
            redirect('dashboard');
        }
        $error = null;
        $email = '';
        if ($method === 'POST') {
            $email = (string) ($_POST['email'] ?? '');
            $result = $auth->login($email, (string) ($_POST['password'] ?? ''), $_SERVER['REMOTE_ADDR'] ?? 'unknown');
            if ($result['ok']) {
                Session::login($result['user']);
                redirect('dashboard');
            }
            $error = $result['error'];
        }
        $flash = Session::takeFlash();
        $content = View::render('login', compact('error', 'email', 'csrf', 'flash'));
        $title = 'Log in';
        break;
}

echo View::render('layout', ['title' => $title, 'content' => $content, 'user' => Session::user()]);
