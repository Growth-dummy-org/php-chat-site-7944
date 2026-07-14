<?php
// build variant 2

require __DIR__ . '/../src/ChatRepository.php';

// reflected XSS: unescaped user input echoed back (intentional smell)
$q = $_GET['q'] ?? '';

echo "<h1>Chat</h1>";
echo "<p>You searched for: " . $q . "</p>";
