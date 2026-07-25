<?php
$words1 = [
    
  'vostro',
  67,
  'essere',
  'colle',
  'mi',
  'sempre',
[
  'oscura',
  'era',
  89,
  [
  'mezzo',
   'E',
   'di',
   'cammin',
   'nostra',
   'vita',
   'una',
   'selva',
   'che',
   'la',
   'via',
   'smarrita'
  ],
'ritrovai',
'per'
],
'diritta',
'nel'
];

$words2 = [
  'elemento1' => 25.89,
  'elemento2' => 'possa',
  'elemento3' => [
    'Virgilio',
    'Favore',
    'favore',
     ['fortuna'],
  ],
 'fine' => '!'
];

 $results1= $words1[8] ." ". $words1[6][3][0]." ". $words1[6][3][2]." ". $words1[6][3][3]." ". $words1[6][3][2] ." ".$words1[6][3][4]." ".$words1[6][3][5];
 $results2= $words1[4]." ".$words1[6][4]." ". $words1[6][5]." ". $words1[6][3][6]." ". $words1[6][3][7]." ". $words1[6][0]." ".$words1[6][3][8];
 $results3 = $words1[6][3][9]." ". $words1[7]." ". $words1[6][3][10]." ". $words1[6][1]." ".$words1[6][3][11];
 $results = $results1 ." ". $results2  ." ". $results3;


 echo $results






?>