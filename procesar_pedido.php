<?php
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $producto_id = intval($_POST['producto_id']);
    $meses = intval($_POST['meses']);
    $cliente_nombre = trim($_POST['cliente_nombre']);
    $canal_entrega = $_POST['canal_entrega'];
    $contacto_entrega = trim($_POST['contacto_entrega']);

    if (!in_array($meses, [1, 3, 6, 12])) {
        $meses = 1;
    }

    $stmt = $conexion->prepare("SELECT nombre, precio, stock FROM productos WHERE id = ?");
    $stmt->bind_param("i", $producto_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $producto = $res->fetch_assoc();

    if (!$producto || $producto['stock'] <= 0) {
        die("Lo sentimos, este plan ya no tiene stock disponible. <a href='index.php'>Volver</a>");
    }

    $total = $producto['precio'] * $meses;
    $texto_duracion = $meses === 12
        ? "1 año (12 meses)"
        : ($meses === 1 ? "1 mes" : $meses . " meses");

    $insert = $conexion->prepare("INSERT INTO pedidos (producto_id, cliente_nombre, canal_entrega, contacto_entrega, meses, estado) VALUES (?, ?, ?, ?, ?, 'pendiente')");
    $insert->bind_param("isssi", $producto_id, $cliente_nombre, $canal_entrega, $contacto_entrega, $meses);

    if ($insert->execute()) {
        $pedido_id = $insert->insert_id;
        $conexion->query("UPDATE productos SET stock = stock - 1 WHERE id = $producto_id");
    } else {
        die("Error al registrar el pedido.");
    }
} else {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pedido Registrado | Rufon Play</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <div class="contenedor">
        <div class="formulario-box">
            <h2>¡Pedido #<?= $pedido_id ?> registrado!</h2>
            <p><strong>Cliente:</strong> <?= htmlspecialchars($cliente_nombre) ?></p>
            <p><strong>Servicio:</strong> <?= htmlspecialchars($producto['nombre']) ?></p>
            <p><strong>Duración:</strong> <?= htmlspecialchars($texto_duracion) ?></p>
            <p><strong>Total a pagar:</strong> S/ <?= number_format($total, 2) ?></p>
            <p><strong>Entrega por <?= htmlspecialchars($canal_entrega) ?>:</strong> <?= htmlspecialchars($contacto_entrega) ?></p>
            <hr>
            <p>Envía tu comprobante de Yape/Plin indicando el <strong>Pedido #<?= $pedido_id ?></strong> para activar tu perfil y enviarte tu usuario y PIN.</p>
            <a href="index.php"><button type="button">Volver al catálogo</button></a>
        </div>
    </div>
</body>
</html>