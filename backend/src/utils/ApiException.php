<?php
declare(strict_types=1);

namespace App\Utils;

use RuntimeException;

final class ApiException extends RuntimeException
{
    public function __construct(string $message, private readonly int $status = 400, private readonly array $details = [])
    {
        parent::__construct($message);
    }

    public function status(): int { return $this->status; }
    public function details(): array { return $this->details; }
}
