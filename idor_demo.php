<?php
$pdo = new PDO('mysql:host=;dbname=', '', '');
session_start();
if (!isset($_SESSION['auth_user_id'])) {
    $_SESSION['auth_user_id'] = 1;
}
$user_req = $_GET['user_req'] ?? null;
if ($user_req) {
    $req = $pdo->prepare("SELECT * FROM users WHERE user_id = :user_req AND user_id = :auth_user_id");
    //$req = $pdo->prepare("SELECT * FROM users WHERE user_id = :user_req");
    $req->execute([
        'user_req' => $user_req,
        'auth_user_id' => $_SESSION['auth_user_id'],
    ]);
    $auth = $req->fetch(PDO::FETCH_ASSOC);
    if ($auth) {
        echo "<p>Profil de l'utilisateur ".htmlspecialchars($auth['user_name'])."</p>";
    } else {
        echo "<p>Accès refusé</p>";
    }
} else {
    echo "<p>Aucun profil sélectionné</p>";
}

//http://localhost/idor_demo.php?user_req=0
//http://localhost/idor_demo.php?user_req=1
//http://localhost/idor_demo.php?user_req=2