<?php

declare(strict_types=1);

namespace WSCL\Learn;

use Psr\Log\LoggerInterface;
use RCS\WP\BgProcess\BgProcess;

class DatabaseBgProcess extends BgProcess
{
    public function __construct(
        LoggerInterface $logger
    ) {
        parent::__construct(
            'wscl-learn',
            'DatabaseBgProcess',
            $logger
        );
    }
}
