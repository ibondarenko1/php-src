--TEST--
Phar and PharFileInfo distinguish null metadata from absent metadata
--EXTENSIONS--
phar
--INI--
phar.readonly=0
--FILE--
<?php
$path = __DIR__ . '/phar_metadata_null.phar';
$copy = __DIR__ . '/phar_metadata_null_copy.phar';
$phar = new Phar($path);
$phar['a'] = 'a';
var_dump($phar->hasMetadata(), $phar['a']->hasMetadata());

$phar->setMetadata(null);
$phar['a']->setMetadata(null);
var_dump($phar->hasMetadata(), $phar['a']->hasMetadata());

// Open a copy to read the metadata from disk instead of the cached archive.
copy($path, $copy);
$reopened = new Phar($copy);
var_dump($reopened->hasMetadata(), $reopened->getMetadata());
var_dump($reopened['a']->hasMetadata(), $reopened['a']->getMetadata());

$reopened->delMetadata();
var_dump($reopened->hasMetadata(), $reopened['a']->hasMetadata());
$phar['a']->delMetadata();
var_dump($phar->hasMetadata(), $phar['a']->hasMetadata());
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/phar_metadata_null.phar');
@unlink(__DIR__ . '/phar_metadata_null_copy.phar');
?>
--EXPECT--
bool(false)
bool(false)
bool(true)
bool(true)
bool(true)
NULL
bool(true)
NULL
bool(false)
bool(true)
bool(true)
bool(false)
