--TEST--
ReflectionEnumBackedCase::getBackingValue() can be retried after the missing constant is defined
--FILE--
<?php

enum Status: string {
    case Draft = DRAFT_VALUE;
}

$case = new ReflectionEnumBackedCase(Status::class, 'Draft');
try {
    $case->getBackingValue();
} catch (Error $e) {
    echo $e->getMessage(), "\n";
}

define('DRAFT_VALUE', 'draft');
var_dump($case->getBackingValue());
var_dump($case->getValue() === Status::from('draft'));

?>
--EXPECT--
Undefined constant "DRAFT_VALUE"
string(5) "draft"
bool(true)
