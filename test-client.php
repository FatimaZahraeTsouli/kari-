<?php
require_once 'classes/client.php';

$c2 = new Client('Bennani', 'Karim', '0621354789', 'karim@gmail.com', 'fes', '2019-02-06', 'bouche à oreille', '');

echo htmlspecialchars($c2->nomComplet());

try {
    $c1 = new Client('', 'Sara', '0612345678', 'sara@gmail.com', 'meknés', '2020-05-14', 'site web', '');
   echo '<br>' . htmlspecialchars($c1->nomComplet());
} catch (InvalidArgumentException $e) {
    echo '<br>' . htmlspecialchars($e->getMessage());
    echo '<br>';
}

try {
    $c4 = new Client('test', 'ali', '0625314216', null, null, null, null, null);
    echo '<br>' . htmlspecialchars($c4->getTelephone());
} catch (InvalidArgumentException $e) {
    echo '<br>' . htmlspecialchars($e->getMessage());
    echo '<br>';
}

try {
    new Client('test', 'Ali', '1234', null, null, null, null, null);
} catch(InvalidArgumentException $e){
    echo '<br>' . htmlspecialchars($e->getMessage()) . '<br>';
}

// $c2->telephone = 'abc';