<?php

namespace App\EventListener;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\HttpKernel\Profiler\Profiler;

class WebProfilerListener implements EventSubscriberInterface
{
    private ?Profiler $profiler = null;

    public function __construct(protected bool $showToolbar)
    {
    }

    public function setProfiler(?Profiler $profiler): void
    {
        $this->profiler = $profiler;
    }

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::REQUEST => 'onKernelRequest',
        ];
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        if (null !== $this->profiler && !$this->showToolbar) {
            $this->profiler->disable();
        }
    }
}
