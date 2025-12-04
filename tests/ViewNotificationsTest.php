<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class ViewNotificationsTest extends TestCase
{
    public function testNewestNotificationFirst(): void
    {
        $notifications = [
            ['id' => 1, 'created_at' => '2025-11-25 08:00:00'],
            ['id' => 2, 'created_at' => '2025-11-26 09:30:00'],
            ['id' => 3, 'created_at' => '2025-11-24 12:15:00'],
        ];

        usort($notifications, fn($a, $b) =>
            strcmp($b['created_at'], $a['created_at'])
        );

        $this->assertSame(2, $notifications[0]['id']);
    }

    public function testReadAndUnreadStatusHandled(): void
    {
        $notifications = [
            ['id' => 1, 'is_read' => false],
            ['id' => 2, 'is_read' => true],
        ];

        $unread = array_filter($notifications, fn($n) => $n['is_read'] === false);

        $this->assertCount(1, $unread);
        $this->assertSame(1, array_values($unread)[0]['id']);
    }
}
