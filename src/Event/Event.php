<?php
namespace Juzdy\EventBus\Event;

use ArrayAccess;
use Juzdy\EventBus\Event\ContextInterface;
use Juzdy\EventBus\EventBusInterface;

class Event implements EventInterface, ArrayAccess
{
    
    private bool $propagationStopped = false;

    /**
     * @param array $properties Initial properties for the event
     */
    public function __construct(
        private ContextInterface $context,
        private EventBusInterface $eventBus
        )
    {
    }

    /**
     * Magic method to allow getting and setting properties directly on the event instance.
     *
     * @param string $name The property name
     * @param mixed|null $value The value to set (if null, it will be treated as a get operation)
     * @return mixed The property value (for get operations) or the event instance (for set operations)
     */
    public function __invoke(string $name, mixed $value = null): mixed
    {
        if (null === $value) {
            return $this->get($name);
        }
        return $this->attach($name, $value);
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

    // ArrayAccess methods
    public function offsetExists($offset): bool
    {
        return $this->getContext()->has($offset);
    }

    public function offsetGet($offset): mixed
    {
        return $this->getContext()->get($offset);
    }

    public function offsetSet($offset, $value): void
    {
        $this->getContext()->set($offset, $value);
    }

    public function offsetUnset($offset): void
    {
        $this->getContext()->remove($offset);
    }
}