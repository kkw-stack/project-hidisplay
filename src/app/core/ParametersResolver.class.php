<?php
class ParametersResolver
{
    protected $container;
    protected $parameters;
    protected $args;

    public function __construct(Container $container, array $parameters, array $args = [])
    {
        $this->container = $container;
        $this->parameters = $parameters;
        $this->args = $args;
    }

    public function getArguments(): array
    {
        // loop through the parameters
        return array_map(
            function (ReflectionParameter $param) {
                // if an additional arg that was passed in return that value
                if (array_key_exists($param->getName(), $this->args)) {
                    return $this->args[$param->getName()];
                }
                // if the parameter is a class, resolve it and return it
                // otherwise return the default value
                return $param->getType() && !$param->getType()->isBuiltin()
                    ? $this->getClassInstance($param->getType()->getName())
                    : $param->getDefaultValue();
            },
            $this->parameters
        );
    }

    protected function getClassInstance(string $namespace): object
    {
        return (new ClassResolver($this->container, $namespace))->getInstance();
    }
}
