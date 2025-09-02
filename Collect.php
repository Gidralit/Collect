<?php

namespace Collect;

class Collect
{
    private array $array = [];

    public function __construct(array $array = [])
    {
        $this->array = $array;
    }

    public function get($key = null)
    {
        return $this->array[$key] ?? $this->array;
    }

    public function first()
    {
        return $this->array[array_key_first($this->array)];
    }

    public function count(): int
    {
        return count($this->array);
    }

    public function toArray(): array
    {
        return $this->array;
    }

    public function map(callable $callable): Collect
    {
        return new self(array_map($callable, $this->array));
    }

    public function each(callable $callable, ...$args): Collect
    {
        foreach ($this->array as $key => $item) {
            $callable($item, $key, ...$args);
        }

        return $this;
    }

    public function push($value, $key = null): Collect
    {
        if(gettype($value) !== 'array'){
            $value = new self($value);
        }
        if ($key){
            $this->array[$key] = $value;
        }else{
            $this->array[] = $value;
        }

        return $this;
    }

    public function unshift($value): Collect
    {
        array_unshift($this->array, $value);
        return $this;
    }

    public function shift(): Collect
    {
        array_shift($this->array);
        return $this;
    }

    public function pop(): Collect
    {
        array_pop($this->array);
        return $this;
    }

    public function splice($index, $length = 1): Collect
    {
        array_splice($index, $length);
        return $this;
    }

    public function clear(): void
    {
        $this->array = [];
    }
}