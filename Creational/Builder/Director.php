<?php
namespace creational\Builder;

use creational\Builder\Builder;

class Director
{
    private Builder $builder;

    /**
     * Director constructor.
     * @param Builder $builder
     */
    public function __construct(Builder $builder)
    {
        $this->builder = $builder;
    }

    public function changeBuilder(Builder $builder)
    {
        $this->builder = $builder;
    }

    public function makeComputer()
    {
        return $this->builder->getComputer();

    }
}