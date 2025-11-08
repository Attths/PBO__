<?php

// CollectionInterface
interface CollectionInterface {
    public function add($item);
    public function remove($item);
    public function size();
}

// ListInterface
interface ListInterface extends CollectionInterface {
    public function get($index);
}

// QueueInterface
interface QueueInterface extends CollectionInterface {
    public function peek();
}

// MapInterface
interface MapInterface extends CollectionInterface {
    public function get($key);
    public function put($key, $value);
}

// IteratorInterface
interface IteratorInterface {
    public function hasNext();
    public function next();
}