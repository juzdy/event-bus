<?php
namespace Juzdy\EventBus;

use Juzdy\EventBus\Event\EventInterface;

class EventDispatcher implements EventDispatcherInterface
{
    /** @var ListenerProviderInterface */
    public function __construct(protected ListenerProviderInterface $listenerProvider)
    {}

    /**
     * Get the listener provider instance.
     *
     * @return ListenerProviderInterface The listener provider instance
     */
    protected function getListenerProvider(): ListenerProviderInterface
    {
        return $this->listenerProvider;
    }

    /**
     * {@inheritDoc}
     */
    public function dispatch(object $event): EventInterface
    {
        foreach ($this->getListenerProvider()->getListenersForEvent($event) as $listener) {

            $listener($event);

            if ($event->isPropagationStopped()) {
                break;
            }
        }

        return $event;
    }
}