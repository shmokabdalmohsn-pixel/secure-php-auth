<?php

declare(strict_types=1);

use App\Validator;

final class ValidatorTest extends TestCase
{
    public function testValidRegistrationHasNoErrors(): void
    {
        $errors = Validator::registration('Shumukh Alrashidi', 'student@example.com', 'StrongPass123', 'StrongPass123');
        $this->assertSame([], $errors);
    }

    public function testRejectsInvalidEmail(): void
    {
        $errors = Validator::registration('Sara', 'not-an-email', 'StrongPass123', 'StrongPass123');
        $this->assertArrayHasKey('email', $errors);
    }

    public function testRejectsShortPassword(): void
    {
        $errors = Validator::registration('Sara', 'sara@example.com', 'abc123', 'abc123');
        $this->assertArrayHasKey('password', $errors);
    }

    public function testRejectsPasswordWithoutNumber(): void
    {
        $this->assertTrue(Validator::password('onlylettershere') !== null);
    }

    public function testRejectsPasswordOver72Bytes(): void
    {
        $this->assertTrue(Validator::password(str_repeat('a1', 40)) !== null);
    }

    public function testRejectsMismatchedConfirmation(): void
    {
        $errors = Validator::registration('Sara', 'sara@example.com', 'StrongPass123', 'StrongPass124');
        $this->assertArrayHasKey('confirm_password', $errors);
    }

    public function testRejectsEmptyName(): void
    {
        $errors = Validator::registration('   ', 'sara@example.com', 'StrongPass123', 'StrongPass123');
        $this->assertArrayHasKey('full_name', $errors);
    }
}
