<?php
namespace Juzdy\EventBus\Event;

use Juzdy\EventBus\Event\ContextInterface;
use Juzdy\EventBus\EventBusInterface;

class Event implements EventInterface
{
    
    private bool $propagationStopped = false;

    /**
     * @param array $properties Initial properties for the event
     */
    public function __construct(
        private ContextInterface $context,
        //private EventBusInterface $eventBus
        )
    {
    }

    /**
     * Clone magic method to ensure deep copy of context.
     */
    public function __clone()
    {
        $this->context = clone $this->context;
    }

    /**
     * Get the context instance.
     *
     * @return ContextInterface The context instance
     */
    protected function getContext(): ContextInterface
    {
        return $this->context;
    }

    /**
     * {@inheritDoc}
     */
    public function attach(string|array $nameOrMap, mixed $value = null): static
    {
        if (is_array($nameOrMap)) {
            foreach ($nameOrMap as $name => $value) {
                $this->getContext()->set($name, $value);
            }
        } else {
            $this->getContext()->set($nameOrMap, $value);
        }

        return $this;
    }

    /**
     * {@inheritDoc}
     */
    public function with(string|array $nameOrMap, mixed $value = null): static
    {
        $new = clone $this;
        $new->attach($nameOrMap, $value);

        return $new;
    }

    /**
     * {@inheritDoc}
     */
    public function get(string $name): mixed
    {
        return $this->getContext()->get($name);
    }

    /**
     * {@inheritDoc}
     */
    public function isPropagationStopped(): bool
    {
        return $this->propagationStopped;
    }

    /**
     * {@inheritDoc}
     */
    public function stopPropagation(): static
    {
        $this->propagationStopped = true;
        return $this;
    }

    /**
     * {@inheritDoc}
     */
    public function fire(array $payload = []): static
    {
        $this->attach($payload);
        $this->getEventBus()->dispatch($this);

        return $this;
    }

    /**
     * Get the event bus instance.
     *
     * @return EventBusInterface The event bus instance
     */
    protected function getEventBus(): EventBusInterface
    {
        return $this->eventBus;
    }
}