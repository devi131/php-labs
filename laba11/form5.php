<?php
$extras = filter_input(INPUT_POST, 'extras', FILTER_REQUIRE_ARRAY);
?>
<!doctype html><html><body>
    <h3>Ви обрали:</h3>
    <?php
    if ($extras) {
        foreach ($extras as $item) {
            print "$item<br>";
        }
    } else {
        print "Нічого не обрано.";
    }
    ?>
</body></html>