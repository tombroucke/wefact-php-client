<?php

namespace Otomaties\Wefact;

class Request
{
    public function __construct(
        private string $controller,
        private string $action,
        private array $parameters = []
    ) {
        //
    }

    public function controller(): string
    {
        return $this->controller;
    }

    public function action(): string
    {
        return $this->action;
    }

    public function parameters(): array
    {
        return $this->parameters;
    }
}
