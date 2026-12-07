<?php
declare(strict_types=1);
namespace WSCL\Learn\LearnDash;

use Psr\Log\LoggerInterface;
use RCS\WP\BgProcess\BgProcess;
use WSCL\Learn\WsclLearnOptionsInterface;

class LearnDashBgProcess extends BgProcess
{
    public function __construct(
        WsclLearnOptionsInterface $options,
        LoggerInterface $logger
    ) {
        parent::__construct(
            'wscl',
            'LearnDashBgProcess',
            $logger,
            [
                WsclLearnOptionsInterface::class => $options
            ]
        );
    }
}
