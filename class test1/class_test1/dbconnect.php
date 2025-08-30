<?php
    $db = mysqli_connect('hostname','username','password','library_db');
?>
<html>
    <body>
          <?php
                $query = "SELECT * FROM `mytable`;";
                $result = mysqli_query($db, $query);
                while($row = mysqli_fetch_assoc($result)) {
                      
                }
          ?>
    </body>
</html>
