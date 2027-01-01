--TEST--
filter_var() and double overflow/underflow
--EXTENSIONS--
filter
--FILE--
<?php
$test = array(
    '1e+308'					=> 1e+308,
    '1e+309'					=> false,
    '1e-323'					=> 1e-323,
    '1e-324'					=> false,
    '0e+1'					=> 0.0,
    '-0.00E-2'				=> -0.0,
    '0e-324'					=> 0.0,
    '0e+309'					=> 0.0,
);
foreach ($test as $src => $dst) {
    $out = filter_var($src, FILTER_VALIDATE_FLOAT);
    if ($dst !== $out) {
        if ($out === false) {
            echo "$src -> false != $dst\n";
        } elseif ($dst === false) {
            echo "$src -> $out != false\n";
        } else {
            echo "$src -> $out != $dst\n";
        }
    }
}

$options = ['options' => ['decimal' => ',', 'min_range' => 0, 'max_range' => 0]];
var_dump(filter_var('-0,00E-2', FILTER_VALIDATE_FLOAT, $options));

echo "Ok\n";
?>
--EXPECT--
float(-0)
Ok
