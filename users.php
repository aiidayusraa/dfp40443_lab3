<?php
// Data sementara sebelum topik 3.0 (MySQL) | Temporary data before topic 3.0 (MySQL)
// Jana hash anda sendiri dalam Amali 2 | Generate your own hash in Lab task 2
return [
 'ali@example.com' => [
 'name' => 'Ali bin Abu',
 'hash' => '$2y$10$CYvshJ/OnXYNATMdIPIFKuhybh.22cbuaIydxHIcc.Xdxq9QyB8AO',
 ],
];


//• dashboard.php prints the name using e($_SESSION['name']), which calls htmlspecialchars() to convert < and > into safe HTML entities (&lt; and &gt;) so the browser treats them as plain text rather than executable HTML/JavaScript.
