<?php

declare(strict_types=1);

namespace ApiSponsorManager\Test\Helper\NotificationServices;

use ApiSponsorManager\Helper\NotificationServices\WordPressNotificationService;
use PHPUnit\Framework\TestCase;
use WpService\Implementations\FakeWpService;

class WordPressNotificationServiceTest extends TestCase
{
    private function wpService(): FakeWpService
    {
        return new FakeWpService([
            'wpMail'            => true,
            'sanitizeTextField' => static fn (string $str): string => $str,
            'wpKsesPost'        => static fn (string $data): string => $data,
        ]);
    }

    public function testSendsTheMessageAsHtml(): void
    {
        $wpService = $this->wpService();
        $service   = new WordPressNotificationService($wpService);
        $service->setRecipients(['forening@example.test']);
        $service->setSubject('Nytt utkast');
        $service->setMessage('<p><a href="https://example.test/edit">Granska</a></p>');

        $service->send();

        self::assertSame(
            [[
                ['forening@example.test'],
                'Nytt utkast',
                '<p><a href="https://example.test/edit">Granska</a></p>',
                ['Content-Type: text/html; charset=UTF-8'],
            ]],
            $wpService->methodCalls['wpMail']
        );
    }

    public function testSendsNothingWithoutRecipients(): void
    {
        $wpService = $this->wpService();
        $service   = new WordPressNotificationService($wpService);
        $service->setSubject('Nytt utkast');
        $service->setMessage('<p>Hej</p>');

        $service->send();

        self::assertArrayNotHasKey('wpMail', $wpService->methodCalls);
    }
}
