<?php

require_once __DIR__ .'/classes/clients.php';
$client1 = new Client('Abdoullah', 'Bahny', '0612345678');
$client2 = new Client('Bennani', 'Karim', '0623456789');
echo $client1->nomComplete(). '</br>';
echo $client2->nomComplete();
?>