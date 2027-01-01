--TEST--
array_column() reads each requested virtual property once per row and keeps null values
--FILE--
<?php
class Row {
    public int $valueReads = 0;
    public int $keyReads = 0;

    public function __construct(private int $id) {}

    public ?string $value {
        get {
            $this->valueReads++;
            return $this->id === 1 ? null : "value-$this->id";
        }
    }

    public string $key {
        get {
            $this->keyReads++;
            return "row-$this->id";
        }
    }
}

foreach ([null, 'key'] as $index) {
    $rows = [new Row(1), new Row(2)];
    var_dump(array_column($rows, 'value', $index));
    foreach ($rows as $row) {
        echo "value=$row->valueReads key=$row->keyReads\n";
    }
}
?>
--EXPECT--
array(2) {
  [0]=>
  NULL
  [1]=>
  string(7) "value-2"
}
value=1 key=0
value=1 key=0
array(2) {
  ["row-1"]=>
  NULL
  ["row-2"]=>
  string(7) "value-2"
}
value=1 key=1
value=1 key=1
