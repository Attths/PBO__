<?php
require_once 'interfaces.php';
class HashMap implements MapInterface {
    private $data = [];

    public function add($item) {
        if (is_array($item) && count($item) === 2) {
            $this->data[$item[0]] = $item[1];
        }
    }
    public function remove($item) { unset($this->data[$item]); }
    public function size() { return count($this->data); }
    public function get($key) { return $this->data[$key] ?? null; }
    public function put($key, $value) { $this->data[$key] = $value; }
}
