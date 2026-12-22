<?php

namespace Grav\Plugin;

use Grav\Common\Plugin;
use RocketTheme\Toolbox\Event\Event;
use Twig\TwigFunction;

require_once __DIR__ . '/Elements.php';

class PlandalfPlugin extends Plugin
{
    public static function getSubscribedEvents(): array
    {
        return ['onPluginsInitialized' => ['onPluginsInitialized', 0]];
    }

    public function onPluginsInitialized(): void
    {
        if (!$this->isAdmin()) {
            $this->enable([
                'onTwigExtensions' => ['onTwigExtensions', 0],
                'onPageContentProcessed' => ['onPageContentProcessed', 20],
                'onOutputGenerated' => ['onOutputGenerated', 10],
            ]);
        }
    }

    public function onTwigExtensions(): void
    {
        foreach (['checkout', 'embed', 'timer'] as $type) {
            $this->grav['twig']->twig()->addFunction(new TwigFunction(
                'plandalf_' . $type,
                function (string $slug, array $options = []) use ($type): string {
                    return PlandalfElements::render($type, ['slug' => $slug] + $options, $this->config->get('plugins.plandalf.mode'));
                },
                ['is_safe' => ['html']]
            ));
        }
    }

    public function onPageContentProcessed(Event $event): void
    {
        $page = $event['page'];
        $html = $page->getRawContent();
        if (is_string($html) && strpos($html, '[plandalf-') !== false) {
            $page->setRawContent(PlandalfElements::expand($html, $this->config->get('plugins.plandalf.mode')));
        }
    }

    public function onOutputGenerated(Event $event): void
    {
        // Cached content and Twig templates both reach this point.
        if ($event['page']->templateFormat() === 'html') {
            $event['output'] = PlandalfElements::load($event['output'], $this->config->get('plugins.plandalf'));
        }
    }
}
