<?php

declare(strict_types=1);

namespace App\Services\Instagram;

use App\Enums\ApiErrorKind;
use Illuminate\Http\Client\Response;
use RuntimeException;

class MetaApiException extends RuntimeException
{
    public function __construct(
        public readonly int $httpStatus,
        public readonly ?int $metaCode,
        public readonly ?int $metaSubcode,
        string $message,
        public readonly ?string $fbtraceId = null,
    ) {
        parent::__construct($message, $metaCode ?? $httpStatus);
    }

    public static function fromResponse(Response $r): self
    {
        $e = $r->json('error') ?? [];

        return new self(
            $r->status(),
            isset($e['code']) ? (int) $e['code'] : null,
            isset($e['error_subcode']) ? (int) $e['error_subcode'] : null,
            (string) ($e['message'] ?? $r->body()),
            $e['fbtrace_id'] ?? null,
        );
    }

    public function kind(): ApiErrorKind
    {
        $code = $this->metaCode;

        return match (true) {
            $code === 190 => ApiErrorKind::Token,
            in_array($code, [4, 17, 32, 613, 80002], true) || $this->httpStatus === 429 => ApiErrorKind::RateLimit,
            $code === 10 || ($code !== null && $code >= 200 && $code <= 299) => ApiErrorKind::Permission,
            $this->httpStatus >= 500 => ApiErrorKind::Transient,
            default => ApiErrorKind::Permanent,
        };
    }
}
