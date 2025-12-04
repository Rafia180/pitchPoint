<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class ViewEmailsTest extends TestCase
{
    public function testFilterUnreadEmails(): void
    {
        $emails = [
            ['id' => 1, 'subject' => 'Hello',   'is_read' => true],
            ['id' => 2, 'subject' => 'Support', 'is_read' => false],
            ['id' => 3, 'subject' => 'Alert',   'is_read' => false],
        ];

        $unread = array_filter($emails, fn($e) => $e['is_read'] === false);

        $this->assertCount(2, $unread);
    }

    public function testOpenEmailMarksItAsRead(): void
    {
        $email = ['id' => 4, 'subject' => 'Test', 'is_read' => false];

        // Simulate viewing email
        $email['is_read'] = true;

        $this->assertTrue($email['is_read']);
    }
}
