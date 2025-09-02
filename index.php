<!DOCTYPE html>
<html>
    <body>
        <?php
        $servername = "127.0.0.1";
        $username = "root";
        $password = "Benedictine2023";
        $schema = "WordleStuff";

        $conn = new mysqli($servername, $username, $password, $schema);
        
        // $f = fopen("pastWordles.txt", "r+");
        // $content = fread($f, filesize("pastWordles.txt"));
        // fclose($f);

        
        // $wordsArray = explode(" ", $content);
        // echo $wordsArray[4];


        // for($i = 0; $i < count($wordsArray); $i++){
        //     $q = $conn->prepare("insert into oldWordles (word) VALUES (?)");
        //     $q->bind_param('s', $wordsArray[$i]);
        //     $q -> execute();

        // }


        // $f = fopen("words.txt", "r+");
        // $content = fread($f, filesize("words.txt"));
        // fclose($f);

        // $wordsArray = explode("\n", $content);
        // echo $wordsArray[4];

        // for($i = 0; $i < count($wordsArray); $i++){
        //     $q = $conn->prepare("insert into fivers (word) VALUES (?)");
        //     $q->bind_param('s', $wordsArray[$i]);
        //     $q -> execute();

        // }


        $f = fopen("new.txt", "w");

        $q = $conn->prepare("select f.word from fivers f left join oldWordles o on f.word = o.word where o.id is null;");
        $q->execute();
        $qArr = $q->get_result();
        // $row = $qArr->fetch_array(MYSQLI_BOTH);

        echo $row['word'];

        for($i = 0; $i < $qArr->num_rows; $i++){
            $row = $qArr->fetch_array(MYSQLI_BOTH);

            file_put_contents("new.txt", $row['word'] . "\n", FILE_APPEND);

        }





        ?>



    </body>


</html>