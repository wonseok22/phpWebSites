<?php
    include "../connect/connect.php";
    include "../connect/session.php";

    $type = $_POST['type'];

    $cid = $_POST["communityID"];
    $memberID = $_SESSION['memberID'];

    $sql = "SELECT * FROM Likeit";
    $sql = "UPDATE Likeit SET boardView = boardView + 1 WHERE communityID = {$cid}";
    // $result = $connect -? query($sql);

    if($type == "communityID"){
        $sql = "UPDATE Likeit SET boardView = boardView + 1 WHERE communityID = {$cid}";
    }
    $result = $connect -> query($sql);
    $jsonResult = "bad";

    if($result -> num_rows == 0){
        $jsonResult = "good";
    }

    echo json_encode(array("result" => $jsonResult));

    

?>