<?php

$article = $_GET['article'] ?? '';

echo "<h1>Handler wurde aufgerufen!</h1>";
echo "<p>Route: " . htmlspecialchars($article) . "</p>"; 