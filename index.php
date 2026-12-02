<?php

$me     = ['name' => 'Кира',      'age' => 18];
$friend = ['name' => 'Арсений', 'age' => 17];
$pet    = ['name' => 'Вилли',    'age' => 5];

function getName(array $person): string {
    return $person['name'];
}

function getAge(array $person): int {
    return $person['age'];
}

if (getAge($me) > getAge($friend)) {
    echo "Старше: " . getName($me) . "\n";
} elseif (getAge($me) < getAge($friend)) {
    echo "Старше: " . getName($friend) . "\n";
} else {
    echo "Вы ровесники\n";
}

$ages = [];
$ages[] = getAge($me);
$ages[] = getAge($friend);
$ages[] = getAge($pet);
sort($ages); 

echo "Возрасты по возрастанию:\n";
print_r($ages);

$petName = getName($pet);
$len = mb_strlen($petName);

if ($len < 4) {
    echo "Имя питомца маленькое\n";
} elseif ($len <= 10) {
    echo "Имя питомца среднее\n";
} else {
    echo "Имя питомца большое\n";
}

if (getAge($pet) < 3) {
    echo "Питомец маленький\n";
} else {
    echo "Питомец большой\n";
}
