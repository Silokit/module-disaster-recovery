<?php

declare(strict_types=1);

namespace SiloKit\DisasterRecovery;

use SiloKit\Contracts\Module\Extension;

/**
 * Registry entry for the disaster-recovery module: `$kit->extension('disaster-recovery')`.
 * Skeleton only. Its capabilities come after its contracts are drafted in Silokit/contracts.
 */
final class DisasterRecoveryExtension implements Extension
{
    public static function name(): string
    {
        return 'disaster-recovery';
    }
}
