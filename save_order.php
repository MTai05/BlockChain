<?php
include 'db.php';

if (isset($_POST['tx_hash'])) {

    $p_name = $_POST['product_name'];
    $wallet = $_POST['wallet_address'];
    $hash   = $_POST['tx_hash'];
    $amount = $_POST['amount_eth'];

    $stmt = $conn->prepare("
        INSERT INTO orders 
        (product_name, wallet_address, tx_hash, amount_eth, status) 
        VALUES (?, ?, ?, ?, 'Completed')
    ");

    if ($stmt) {
        $stmt->bind_param("ssss", $p_name, $wallet, $hash, $amount);
        $stmt->execute();
        $stmt->close();
        echo "OK";
    } else {
        echo $conn->error;
    }
}
?>
