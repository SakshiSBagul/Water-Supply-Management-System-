<?php
function esc($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

function get_all_products($conn){
    $sql = "SELECT p.*, c.name as company FROM products p LEFT JOIN companies c ON p.company_id=c.id ORDER BY p.created_at DESC";
    $res = $conn->query($sql);
    $out = [];
    while($r = $res->fetch_assoc()) $out[] = $r;
    return $out;
}

function get_product($conn,$id){
    $stmt = $conn->prepare("SELECT p.*, c.name as company FROM products p LEFT JOIN companies c ON p.company_id=c.id WHERE p.id=?");
    $stmt->bind_param('i',$id);
    $stmt->execute();
    $res = $stmt->get_result();
    return $res->fetch_assoc();
}

function require_login(){
    if(empty($_SESSION['user'])){ header('Location: login.php'); exit; }
}
