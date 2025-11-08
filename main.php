<?php
require_once 'arraylist.php';
require_once 'linkedlist.php';
require_once 'stack.php';
require_once 'queue.php';
require_once 'hashmap.php';

$a = new ArrayList();
$a->add("apel");
$a->add("pisang");
echo "ArrayList: " . $a->get(0) . " (" . $a->size() . " item)\n";

$l = new LinkedList();
$l->add("satu");
$l->add("dua");
echo "LinkedList: " . $l->get(1) . " (" . $l->size() . " item)\n";

$s = new Stack();
$s->add("atas");
$s->add("bawah");
echo "Stack pop: " . $s->remove() . "\n";

$q = new Queue();
$q->add("awal");
$q->add("akhir");
echo "Queue peek: " . $q->peek() . " (" . $q->size() . " item)\n";
echo "Queue remove: " . $q->remove() . "\n";

$m = new HashMap();
$m->put("nama", "Hafish");
echo "HashMap get: " . $m->get("nama") . "\n";
