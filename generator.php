<?php
    /**
     * Phone number generator.
     */
    function generateRandomNumber() {
        // Generate a random integer between 100000000 and 999999999 (9 digits)
        $randomNumber = rand(100000000, 999999999);

        // Prefix with 09:
        $randomNumber = "09" . $randomNumber;

        return $randomNumber;
    }

    // Example usage:
    $generatedNumber = generateRandomNumber();
    echo $generatedNumber; // Output: 09 followed by 10 random digits (11 in total)
?>

<?php

    // Terms and conditions fetch.

    $get_query = 'SELECT CONCAT(number, '. ', content) AS numbered_content FROM terms_and_conditions ORDER BY number;';

?>

<!-- Terms and condition form -->
<!-- <form action="update_terms.php" method="post">

  <fieldset>
    <legend>Term #1</legend>
    <textarea name="content[1]" rows="5"></textarea>
  </fieldset>

  <fieldset>
    <legend>Term #2</legend>
    <textarea name="content[2]" rows="5"></textarea>
  </fieldset>

  <button type="submit">Update Terms</button>
</form> -->