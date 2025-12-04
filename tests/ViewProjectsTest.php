<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class ViewProjectsTest extends TestCase
{
    public function testCanFilterProjectsByStatus(): void
    {
        $projects = [
            ['id' => 1, 'title' => 'AI Health',  'status' => 'Pending'],
            ['id' => 2, 'title' => 'Smart Farm', 'status' => 'Approved'],
            ['id' => 3, 'title' => 'Green App',  'status' => 'Pending'],
        ];

        // Simulate the filter in your Projects page
        $pending = array_filter($projects, fn($p) => $p['status'] === 'Pending');

        $this->assertCount(2, $pending);
        $this->assertSame('AI Health', array_values($pending)[0]['title']);
    }

    public function testSearchByTitleIsCaseInsensitive(): void
    {
        $projects = [
            ['title' => 'AI Drone'],
            ['title' => 'health tracker'],
        ];

        $term = 'HEALTH';

        $filtered = array_filter($projects, fn($p) =>
            stripos($p['title'], $term) !== false
        );

        $this->assertCount(1, $filtered);
        $this->assertSame('health tracker', array_values($filtered)[0]['title']);
    }
}
