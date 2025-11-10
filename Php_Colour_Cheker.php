<?php
echo "Enter your favourite colour: ";
$colour = trim(fgets(STDIN));

if (strtolower($colour) == "red") {
    echo "Stop\n";
} elseif (strtolower($colour) == "green") {
    echo "Go\n";
} else {
    echo "Unknown Colour\n";
}
?>
