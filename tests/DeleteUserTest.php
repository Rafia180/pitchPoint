<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class DeleteUserTest extends TestCase
{
    public function testUserIsRemovedFromListWhenDeleted(): void
    {
        $users = [
            ['id' => 1, 'name' => 'A'],
            ['id' => 2, 'name' => 'B'],
        ];

        $deleteId = 1;

        $remaining = array_filter($users, fn($u) => $u['id'] !== $deleteId);

        $this->assertCount(1, $remaining);
        $this->assertSame(2, array_values($remaining)[0]['id']);
    }

    public function testUserWithDependenciesIsMarkedInactiveInstead(): void
    {
        $user = [
            'id'        => 3,
            'hasInvest' => true,
            'status'    => 'active',
        ];

        if ($user['hasInvest']) {
            $user['status'] = 'inactive';
        } else {
            $user = null; // imagine hard delete
        }

        $this->assertSame('inactive', $user['status']);
    }
}
