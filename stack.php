<?php
require_once 'interfaces.php';
class Stack implements CollectionInterface {
    private $data = [];

    public function add($item) { array_push($this->data, $item); }
    public function remove($item = null) { return array_pop($this->data); }
    public function size() { return count($this->data); }
}
