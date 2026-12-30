<?php
require_once 'classes/client.php';

$c1 = new Client('Amrani', 'Sara', '0612345678', 'sara@gmail.com', 'meknés', '2020-05-14', 'site web', '');
$c2 = new Client('Bennani', 'Karim', '0621354789', 'karim@gmail.com', 'fes', '2019-02-06', 'bouche à oreille', '');

echo htmlspecialchars($c1->nomComplet()) . '<br>';
echo htmlspecialchars($c2->nomComplet());