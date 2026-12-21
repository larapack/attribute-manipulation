<?php

namespace Larapack\AttributeManipulation;

use Closure;

trait Manipulateable
{
    /**
     * Setter manipulators, keyed by model class.
     *
     * @var array
     */
    protected static $setter_manipulators = [];

    /**
     * Getter manipulators, keyed by model class.
     *
     * @var array
     */
    protected static $getter_manipulators = [];

    /**
     * Start each boot of the model with empty manipulator lists.
     *
     * Models can be booted more than once (test suites clear booted models
     * between tests), and the traits add their manipulators again each time.
     *
     * @return void
     */
    protected function bootIfNotBooted()
    {
        if (! isset(static::$booted[static::class])) {
            static::$setter_manipulators[static::class] = [];
            static::$getter_manipulators[static::class] = [];
        }

        parent::bootIfNotBooted();
    }

    /**
     * Add a manipulator that runs when an attribute is set.
     *
     * The callback receives ($model, $key, $value) and returns the value to store.
     *
     * @param \Closure $callback
     *
     * @return void
     */
    protected static function addSetterManipulator(Closure $callback)
    {
        static::$setter_manipulators[static::class][] = $callback;
    }

    /**
     * Add a manipulator that runs when an attribute is read.
     *
     * The callback receives ($model, $key, $value) and returns the value to return.
     *
     * @param \Closure $callback
     *
     * @return void
     */
    protected static function addGetterManipulator(Closure $callback)
    {
        static::$getter_manipulators[static::class][] = $callback;
    }

    /**
     * Get an attribute after running it through the getter manipulators.
     *
     * @param string $key
     *
     * @return mixed
     */
    public function getAttribute($key)
    {
        $value = parent::getAttribute($key);

        foreach (static::$getter_manipulators[static::class] ?? [] as $manipulator) {
            $value = $manipulator($this, $key, $value);
        }

        return $value;
    }

    /**
     * Get an attribute without running the getter manipulators.
     *
     * @param string $key
     *
     * @return mixed
     */
    public function getOriginalAttribute($key)
    {
        return parent::getAttribute($key);
    }

    /**
     * Set an attribute after running it through the setter manipulators.
     *
     * @param string $key
     * @param mixed  $value
     *
     * @return mixed
     */
    public function setAttribute($key, $value)
    {
        foreach (static::$setter_manipulators[static::class] ?? [] as $manipulator) {
            $value = $manipulator($this, $key, $value);
        }

        return parent::setAttribute($key, $value);
    }

    /**
     * Set an attribute without running the setter manipulators.
     *
     * @param string $key
     * @param mixed  $value
     *
     * @return mixed
     */
    public function setOriginalAttribute($key, $value)
    {
        return parent::setAttribute($key, $value);
    }
}
