<?php
class MethodResolver
{
    protected $container;
    protected $instance;
    protected $method;
    protected $args;

    public function __construct(Container $container, object $instance, string $method, array $args = [])
    {
        $this->container = $container;
        $this->instance = $instance;
        $this->method = $method;
        $this->args = $args;
    }

    public function getValue()
    {
        // get the class method reflection class
        $method = new ReflectionMethod(
            $this->instance,
            $this->method
        );
        // find and resolve the method arguments
        $argumentResolver = new ParametersResolver(
            $this->container,
            $method->getParameters(),
            $this->args
        );
        // call the method with the injected arguments
        return $method->invokeArgs(
            $this->instance,
            $argumentResolver->getArguments()
        );
    }
}
