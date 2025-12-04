<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class ViewUserTest extends TestCase
{
    public function testFilterUsersByRole(): void
    {
        $users = [
            ['name' => 'A', 'role' => 'entrepreneur'],
            ['name' => 'B', 'role' => 'investor'],
            ['name' => 'C', 'role' => 'entrepreneur'],
        ];

        $role = 'entrepreneur';
        $filtered = array_filter($users, fn($u) => $u['role'] === $role);

        $this->assertCount(2, $filtered);
    }

    public function testSearchUserByNameOrEmail(): void
    {
        $users = [
            ['name' => 'Rafia', 'email' => 'rafia@example.com'],
            ['name' => 'Joy',   'email' => 'joy@test.com'],
        ];

        $term = 'rafia';

        $filtered = array_filter($users, fn($u) =>
            stripos($u['name'], $term) !== false ||
            stripos($u['email'], $term) !== false
        );

        $this->assertCount(1, $filtered);
        $this->assertSame('Rafia', array_values($filtered)[0]['name']);
    }
}
