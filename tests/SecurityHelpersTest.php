<?php

declare(strict_types=1);

use App\Csrf;
use App\RateLimiter;
use App\View;

final class SecurityHelpersTest extends TestCase
{
    public function testCsrfTokenIsStableWithinSession(): void
    {
        $session = [];
        $first = Csrf::token($session);
        $this->assertSame(64, strlen($first));
        $this->assertSame($first, Csrf::token($session));
    }

    public function testCsrfRejectsMissingOrWrongToken(): void
    {
        $session = [];
        $token = Csrf::token($session);
        $this->assertTrue(Csrf::isValid($session, $token));
        $this->assertFalse(Csrf::isValid($session, null));
        $this->assertFalse(Csrf::isValid($session, 'forged-token'));
        $this->assertFalse(Csrf::isValid([], $token));
    }

    public function testEscapeNeutralisesScriptTags(): void
    {
        $this->assertSame(
            '&lt;script&gt;alert(&quot;x&quot;)&lt;/script&gt;',
            View::e('<script>alert("x")</script>')
        );
    }

    public function testRateLimiterWindowExpires(): void
    {
        $limiter = new RateLimiter($this->pdo, 2, 60);
        $now = 1_000_000;
        $limiter->hit('a@example.com|1.1.1.1', $now);
        $limiter->hit('a@example.com|1.1.1.1', $now);
        $this->assertTrue($limiter->tooManyAttempts('a@example.com|1.1.1.1', $now + 1));
        $this->assertFalse($limiter->tooManyAttempts('a@example.com|1.1.1.1', $now + 61));
    }

    public function testRateLimiterIsPerIdentifier(): void
    {
        $limiter = new RateLimiter($this->pdo, 1, 60);
        $limiter->hit('a@example.com|1.1.1.1');
        $this->assertFalse($limiter->tooManyAttempts('b@example.com|1.1.1.1'));
    }
}
