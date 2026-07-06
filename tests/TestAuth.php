<?php

namespace App\Tests\Unit\Auth;

use App\Auth\AuthService;
use App\Auth\AuthRepository;
use App\Auth\User;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\MockBuilder;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\DriverManager;

class TestAuth extends TestCase
{
    private $authService;
    private $authRepository;
    private $connection;

    protected function setUp(): void
    {
        $this->connection = DriverManager::getConnection([
            'url' => 'sqlite:///:memory:',
        ]);

        $this->authRepository = $this->createMock(AuthRepository::class);
        $this->authService = new AuthService($this->authRepository, $this->connection);

        $this->connection->exec('CREATE TABLE users (id INTEGER PRIMARY KEY, username TEXT, password TEXT)');
    }

    protected function tearDown(): void
    {
        $this->connection->close();
    }

    public function testLoginSuccess()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->authRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(new User($username, $password));

        $this->authService->login($username, $password);

        $this->assertTrue($this->authService->isLoggedIn());
    }

    public function testLoginFailure()
    {
        $username = 'testuser';
        $password = 'wrongpassword';

        $this->authRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(null);

        $this->authService->login($username, $password);

        $this->assertFalse($this->authService->isLoggedIn());
    }

    public function testRegisterSuccess()
    {
        $username = 'newuser';
        $password = 'newpassword';

        $this->authRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(null);

        $this->authService->register($username, $password);

        $this->assertTrue($this->authService->isLoggedIn());
    }

    public function testRegisterFailure()
    {
        $username = 'newuser';
        $password = 'newpassword';

        $this->authRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(new User($username, 'existingpassword'));

        $this->authService->register($username, $password);

        $this->assertFalse($this->authService->isLoggedIn());
    }
}


This test file covers the following scenarios:

1. Successful login with correct credentials.
2. Failed login with incorrect credentials.
3. Successful registration with new credentials.
4. Failed registration when the username already exists.

The `setUp` method creates a new in-memory SQLite database connection and sets up the `AuthService` and `AuthRepository` mocks. The `tearDown` method closes the database connection after each test.

The `testLoginSuccess` and `testLoginFailure` methods test the login functionality with correct and incorrect credentials, respectively. The `testRegisterSuccess` and `testRegisterFailure` methods test the registration functionality with new and existing usernames, respectively.