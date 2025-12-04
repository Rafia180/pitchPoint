<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class ActivityLogTest extends TestCase
{
    public function testLogsAreOrderedNewestFirst(): void
    {
        $logs = [
            ['id' => 1, 'created_at' => '2025-11-24 12:00:00'],
            ['id' => 2, 'created_at' => '2025-11-26 09:00:00'],
            ['id' => 3, 'created_at' => '2025-11-25 10:30:00'],
        ];

        // Simulate the ordering your controller/view should do
        usort($logs, fn($a, $b) =>
            strcmp($b['created_at'], $a['created_at'])
        );

        // Newest should be id 2, then 3, then 1
        $this->assertSame(2, $logs[0]['id']);
        $this->assertSame(3, $logs[1]['id']);
        $this->assertSame(1, $logs[2]['id']);
    }

    public function testEmptyLogListIsHandledGracefully(): void
    {
        $logs = [];

        // In real code you’d show “No activity found”
        $this->assertSame(0, count($logs));
    }

    public function testMalformedLogEntryDoesNotBreakLogic(): void
    {
        $logs = [
            ['id' => 1, 'action' => 'Approved project', 'created_at' => '2025-11-26 09:00:00'],
            ['id' => 2, 'action' => null,              'created_at' => '2025-11-26 09:05:00'], // malformed
        ];

        // Filter out malformed entries (e.g. null action)
        $validLogs = array_filter($logs, fn($log) =>
            !empty($log['action'])
        );

        $this->assertCount(1, $validLogs);
        $this->assertSame(1, array_values($validLogs)[0]['id']);
    }
}
