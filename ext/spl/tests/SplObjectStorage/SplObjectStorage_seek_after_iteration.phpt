--TEST--
SplObjectStorage::seek() can seek backwards after iteration has finished
--FILE--
<?php
$storage = new SplObjectStorage();
$objects = [];
foreach (['a', 'b', 'c', 'd', 'e'] as $key) {
    $objects[$key] = (object) ['key' => $key];
    $storage[$objects[$key]] = strtoupper($key);
}
unset($storage[$objects['d']]);

// Move back across the deleted entry.
foreach ($storage as $object) {
}
$storage->seek(2);
var_dump($storage->key(), $storage->current()->key, $storage->getInfo());

// The key can advance past the element count.
foreach ($storage as $object) {
}
$storage->next();
$storage->seek(3);
var_dump($storage->key(), $storage->current()->key, $storage->getInfo());
?>
--EXPECT--
int(2)
string(1) "c"
string(1) "C"
int(3)
string(1) "e"
string(1) "E"
