<?php
require_once 'interfaces.php';
class LinkedList implements ListInterface {
    private $data = [];

    public function add($item) { $this->data[] = $item; }
    public function remove($item) {
        $i = array_search($item, $this->data);
        if ($i !== false) unset($this->data[$i]);
    }
    public function size() { return count($this->data); }
    public function get($index) { return $this->data[$index] ?? null; }
}
