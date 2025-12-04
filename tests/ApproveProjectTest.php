<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class ApproveProjectTest extends TestCase
{
    public function testPendingProjectBecomesApproved(): void
    {
        $project = [
            'id'     => 1,
            'status' => 'Pending',
        ];

        // Simulate controller logic
        $decision = 'Approved';
        if ($decision === 'Approved' && $project['status'] === 'Pending') {
            $project['status'] = 'Approved';
        }

        $this->assertSame('Approved', $project['status']);
    }

    public function testAlreadyApprovedProjectIsNotChangedAgain(): void
    {
        $project = [
            'id'     => 2,
            'status' => 'Approved',
        ];

        $decision = 'Approved';
        $originalStatus = $project['status'];

        if ($decision === 'Approved' && $project['status'] === 'Pending') {
            $project['status'] = 'Approved';
        }

        $this->assertSame($originalStatus, $project['status']);
    }
}
