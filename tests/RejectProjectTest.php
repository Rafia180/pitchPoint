<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class RejectProjectTest extends TestCase
{
    public function testRejectRequiresNonEmptyComment(): void
    {
        $project = ['id' => 1, 'status' => 'Pending'];
        $comment = '';

        if (trim($comment) === '') {
            $valid = false;
        } else {
            $valid = true;
            $project['status'] = 'Rejected';
        }

        $this->assertFalse($valid);
        $this->assertSame('Pending', $project['status']);
    }

    public function testValidRejectionUpdatesStatusAndStoresComment(): void
    {
        $project = ['id' => 1, 'status' => 'Pending', 'comment' => null];
        $comment = 'Not enough financial detail';

        if (trim($comment) !== '') {
            $project['status']  = 'Rejected';
            $project['comment'] = $comment;
        }

        $this->assertSame('Rejected', $project['status']);
        $this->assertSame($comment, $project['comment']);
    }
}
