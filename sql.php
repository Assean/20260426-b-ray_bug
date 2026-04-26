
// $dsn="mysql:host=localhost;charset=utf8;dbname=0426";

// $pdo=new PDO($dsn,'root','');

// $geturl = $_GET["do"];
// switch($geturl){
//     case 'getusers' :
//         $users = $pdo->query("SELECT * FROM :d")->fetchAll();
//         echo json_encode($users);
//         break;
// }
<?php
$dsn = "mysql:host=localhost;charset=utf8;dbname=0426";

$pdo = new PDO($dsn, 'root', '');

$geturl = $_GET["do"];
switch($geturl){
    case 'getusers':
        // 修正點：將 :d 更改為 `d`，並加入 PDO::FETCH_ASSOC
        $users = $pdo->query("SELECT * FROM `:d`")->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($users);
        break;
}