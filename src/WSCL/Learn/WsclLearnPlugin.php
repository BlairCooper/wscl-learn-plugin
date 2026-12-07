<?php
declare(strict_types=1);
namespace WSCL\Learn;

use Psr\Container\ContainerInterface;
use RCS\Logging\ErrorLogInterceptor;
use RCS\WP\WordPressPlugin;
use WSCL\Learn\LearnDash\LearnDashCronJob;

class WsclLearnPlugin extends WordPressPlugin
{
    private WsclLearnOptionsInterface $options;

    /**
     * 
     * {@inheritDoc}
     */
    protected function onConstruct(): void
    {
        new ErrorLogInterceptor([
            E_USER_NOTICE => [
                '_load_textdomain_just_in_time'
            ]
        ]);
    }

    /**
     * 
     * {@inheritDoc}
     */
    protected function getDefinitions(): array
    {
        return ServiceConfig::getDefinitions();
    }

    /**
     * Setup any actions/filter/etc.
     *
     * This function runs during object construction.
     *
     * {@inheritDoc}
     */
    protected function initialize(ContainerInterface $container): void
    {
        if (defined('ABSPATH')) { // Wrap in case we get invoked via unit testing
            require_once ABSPATH . '/wp-admin/includes/plugin.php';
        }

        $this->initializeContainer($container);

        add_filter(
            'wp_mail_from',
            fn(string $fromEmail) => $this->options->getSiteEmailAddress()
        );

        add_filter(
            'wp_mail_from_name',
            fn(string $fromName) => $this->options->getSiteEmailName()
        );
    }

    /**
     * 
     * @param ContainerInterface $container
     * 
     * @return void
     */
    private function initializeContainer(ContainerInterface $container): void
    {
        if (!function_exists('get_home_path')) {
            require_once ABSPATH . 'wp-admin/includes/file.php';
        }

        $this->loadContainerClasses(
            $container,
            [
                LearnDashCronJob::class,
                SgSecurityHelper::class,
                ServiceConfig::SHORTCODES
            ]
        );

        if (is_admin()) {
            $this->loadContainerClasses(
                $container,
                [
                    WsclLearnAdminSettings::class,
                ]
            );
        }

        $this->options = $container->get(WsclLearnOptions::class);
    }
}
