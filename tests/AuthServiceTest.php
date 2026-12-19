<?php

declare(strict_types=1);

use App\AuthService;
use App\RateLimiter;
use App\UserRepository;

final class AuthServiceTest extends TestCase
{
    private AuthService $auth;
    private UserRepository $users;

    public function setUp(): void
    {
        parent::setUp();
        $this->users = new UserRepository($this->pdo);
        $this->auth = new AuthService($this->users, new RateLimiter($this->pdo, 5, 900));
    }

    public function testRegisterStoresHashedPasswordNotPlainText(): void
    {
        $result = $this->auth->register('Sara Ali', 'sara@example.com', 'StrongPass123', 'StrongPass123');
        $this->assertTrue($result['ok']);

        $user = $this->users->findByEmail('sara@example.com');
        $this->assertTrue($user !== null);
        $this->assertFalse($user['password_hash'] === 'StrongPass123', 'Password must not be stored in plain text');
        $this->assertTrue(password_verify('StrongPass123', $user['password_hash']));
    }

    public function testRegisterRejectsDuplicateEmailCaseInsensitive(): void
    {
        $this->auth->register('Sara', 'sara@example.com', 'StrongPass123', 'StrongPass123');
        $result = $this->auth->register('Sara 2', 'SARA@Example.com', 'StrongPass123', 'StrongPass123');
        $this->assertFalse($result['ok']);
        $this->assertArrayHasKey('email', $result['errors']);
    }

    public function testLoginSucceedsWithCorrectPassword(): void
    {
        $this->auth->register('Sara', 'sara@example.com', 'StrongPass123', 'StrongPass123');
        $result = $this->auth->login('sara@example.com', 'StrongPass123', '127.0.0.1');
        $this->assertTrue($result['ok']);
        $this->assertSame('Sara', $result['user']['full_name']);
    }

    public function testLoginFailsWithWrongPassword(): void
    {
        $this->auth->register('Sara', 'sara@example.com', 'StrongPass123', 'StrongPass123');
        $result = $this->auth->login('sara@example.com', 'WrongPass123', '127.0.0.1');
        $this->assertFalse($result['ok']);
        $this->assertSame(AuthService::LOGIN_FAILED, $result['error']);
    }

    public function testUnknownEmailGivesSameGenericError(): void
    {
        $result = $this->auth->login('nobody@example.com', 'Whatever123', '127.0.0.1');
        $this->assertSame(AuthService::LOGIN_FAILED, $result['error'], 'Must not reveal whether the email exists');
    }

    public function testLockoutAfterFiveFailedAttempts(): void
    {
        $this->auth->register('Sara', 'sara@example.com', 'StrongPass123', 'StrongPass123');
        for ($i = 0; $i < 5; $i++) {
            $this->auth->login('sara@example.com', 'WrongPass123', '10.0.0.1');
        }
        $result = $this->auth->login('sara@example.com', 'StrongPass123', '10.0.0.1');
        $this->assertFalse($result['ok'], 'Correct password must be blocked while locked out');
        $this->assertSame(AuthService::LOCKED_OUT, $result['error']);
    }

    public function testSqlInjectionInEmailDoesNotBypassLogin(): void
    {
        $this->auth->register('Sara', 'sara@example.com', 'StrongPass123', 'StrongPass123');
        $result = $this->auth->login("' OR '1'='1", "' OR '1'='1", '127.0.0.1');
        $this->assertFalse($result['ok']);
    }
}
