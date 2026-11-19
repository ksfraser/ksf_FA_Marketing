<?php
declare(strict_types=1);

namespace ksfraser\Marketing\Exceptions;

/**
 * MarketingException — base exception for the Marketing module.
 *
 * @BABOK Related: FR-MKT-001-001, FR-MKT-001-002, FR-MKT-001-003
 * @since 1.0.0
 */
class MarketingException extends \Exception
{
    public static function invalidData(array $messages): self
    {
        return new self('Invalid data: ' . implode('; ', $messages), 400);
    }

    public static function notFound(string $entity, $id): self
    {
        return new self(sprintf('%s not found: %s', $entity, $id), 404);
    }

    public static function creationFailed(string $reason): self
    {
        return new self('Creation failed: ' . $reason, 500);
    }

    public static function updateFailed(string $reason): self
    {
        return new self('Update failed: ' . $reason, 500);
    }

    public static function deleteFailed(string $reason): self
    {
        return new self('Delete failed: ' . $reason, 500);
    }
}
