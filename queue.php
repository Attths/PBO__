<?php
require_once 'interfaces.php';
class Queue implements QueueInterface {
    private $data = [];

    public function add($item) { array_push($this->data, $item); }
    public function remove($item = null) { return array_shift($this->data); }
    public function size() { return count($this->data); }
    public function peek() { return $this->data[0] ?? null; }
}
