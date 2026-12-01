<?php
include 'conexion.php';
$resultado = $conexion->query("SELECT * FROM productos ORDER BY id ASC");

$whatsapp_dueno = '51922147625';
$mensaje_whatsapp_inicial = "Hola Rufon Play, quiero consultar por un perfil de streaming.";
$url_whatsapp_inicial = "https://wa.me/" . $whatsapp_dueno . "?text=" . urlencode($mensaje_whatsapp_inicial);

$ruta_logo = 'img/y-que-lo-blanco-sea-transparente (2).png';
$ruta_logo_url = 'img/' . rawurlencode(basename($ruta_logo));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rufon Play | Perfiles de Streaming</title>
    <link rel="icon" type="image/png" href="<?= htmlspecialchars($ruta_logo_url) ?>">
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <nav class="barra-superior">
        <a href="index.php" class="marca-logo">
            <img src="<?= htmlspecialchars($ruta_logo_url) ?>" alt="Logo Rufon Play" class="logo-navbar" onerror="this.style.display='none'">
            <span class="texto-logo">Rufon Play</span>
        </a>

        <div class="barra-derecha">
            <a href="#seccion-pedido" class="enlace-pedido">Pedir ahora</a>
            <a href="#seccion-pedido" class="boton-menu" aria-label="Ir al formulario">☰</a>
        </div>
    </nav>

    <header>
        <div class="header-contenido">
            <div class="titulo-con-logo">
                <img src="<?= htmlspecialchars($ruta_logo_url) ?>" alt="Logo Rufon Play" class="logo-hero" onerror="this.style.display='none'">
                <h1>Rufon Play</h1>
            </div>
            <span class="pill-top">Entrega inmediata • Garantía todo el mes</span>
            <p>Perfiles privados con PIN propio • Entrega rápida por WhatsApp o Gmail</p>
            <div class="beneficios">
                <span>🔒 PIN Personalizado</span>
                <span>⚡ Activación Rápida</span>
                <span>💳 Yape / Plin</span>
            </div>
        </div>
    </header>

    <main class="contenedor">
        <div class="barra-filtros">
            <input type="text" id="buscador" placeholder="Buscar plataforma (ej. Netflix, Disney, Max, Crunchyroll)..." onkeyup="filtrarCatalogo()">
            <div class="botones-filtro">
                <button type="button" class="btn-filtro activo" onclick="filtrarMarca('todos', this)">Todos</button>
                <button type="button" class="btn-filtro" onclick="filtrarMarca('netflix', this)">Netflix</button>
                <button type="button" class="btn-filtro" onclick="filtrarMarca('disney', this)">Disney+</button>
                <button type="button" class="btn-filtro" onclick="filtrarMarca('max', this)">Max</button>
                <button type="button" class="btn-filtro" onclick="filtrarMarca('crunchyroll', this)">Crunchyroll</button>
            </div>
        </div>

        <h2>Catálogo de Planes</h2>
        <div class="grid-productos" id="grid-productos">
            <?php while ($prod = $resultado->fetch_assoc()):
                $nombreLower = strtolower($prod['nombre']);
                $marca = 'general';
                $icono = '🎬';
                $imagen = '';

                if (strpos($nombreLower, 'netflix') !== false) {
                    $marca = 'netflix';
                    $icono = '🔴';
                    $imagen = 'https://static.vecteezy.com/system/resources/previews/020/190/698/non_2x/netflix-logo-netflix-icon-free-free-vector.jpg';
                } elseif (strpos($nombreLower, 'disney') !== false) {
                    $marca = 'disney';
                    $icono = '✨';
                    $imagen = 'https://img.icons8.com/fluent/1200/disney-plus.jpg';
                } elseif (strpos($nombreLower, 'max') !== false) {
                    $marca = 'max';
                    $icono = '🟣';
                    $imagen = 'https://static.vecteezy.com/system/resources/previews/073/108/105/non_2x/hbo-max-icon-with-transparent-background-free-png.png';
                } elseif (strpos($nombreLower, 'crunchyroll') !== false) {
                    $marca = 'crunchyroll';
                    $icono = '🟠';
                    $imagen = 'https://static.vecteezy.com/system/resources/previews/056/658/335/non_2x/crunchyroll-logo-square-rounded-crunchyroll-logo-crunchyroll-logo-free-download-free-png.png';
                }
            ?>
                <div class="tarjeta marca-<?= $marca ?>" data-marca="<?= $marca ?>" data-nombre="<?= htmlspecialchars($nombreLower) ?>">
                    <div>
                        <?php if ($imagen !== ''): ?>
                            <div class="portada-plan portada-cuadrada">
                                <img src="<?= $imagen ?>" alt="<?= htmlspecialchars($prod['nombre']) ?>" onerror="this.parentElement.style.display='none'">
                            </div>
                        <?php endif; ?>

                        <div class="tarjeta-top">
                            <span class="badge badge-<?= $marca ?>"><?= $icono ?> <?= htmlspecialchars($prod['categoria']) ?></span>
                            <?php if ($prod['id'] == 1 || $prod['id'] == 2): ?>
                                <span class="badge-popular">🔥 Popular</span>
                            <?php endif; ?>
                        </div>
                        <h3><?= htmlspecialchars($prod['nombre']) ?></h3>
                        <p class="descripcion"><?= htmlspecialchars($prod['descripcion']) ?></p>
                        <ul class="lista-checks">
                            <li>✓ 1 pantalla en simultáneo</li>
                            <li>✓ Perfil privado con PIN</li>
                            <li>✓ Renovación mensual o multi-mes</li>
                        </ul>
                    </div>

                    <div class="tarjeta-pie">
                        <div class="precio">S/ <?= number_format($prod['precio'], 2) ?> <span>/ mes</span></div>
                        <p class="stock <?= $prod['stock'] > 0 ? 'disponible' : 'agotado' ?>">
                            <?= $prod['stock'] > 0 ? "● Stock disponible: " . $prod['stock'] . " perfiles" : "● Agotado temporalmente" ?>
                        </p>
                        <?php if ($prod['stock'] > 0): ?>
                            <button type="button" class="btn-elegir" onclick="seleccionarPlan(<?= $prod['id'] ?>, '<?= htmlspecialchars($prod['nombre'], ENT_QUOTES) ?>', <?= $prod['precio'] ?>)">
                                Elegir este plan
                            </button>
                        <?php else: ?>
                            <button type="button" disabled>Sin stock</button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <section class="formulario-box" id="seccion-pedido">
            <h2>Completa tu Pedido</h2>
            <p class="subtitulo-form">Selecciona un plan arriba y elige por cuántos meses deseas contratarlo.</p>
            <form action="procesar_pedido.php" method="POST">
                <input type="hidden" name="producto_id" id="producto_id" required>

                <div class="fila-form">
                    <div>
                        <label>Plan seleccionado:</label>
                        <input type="text" id="plan_nombre" placeholder="Haz clic en 'Elegir este plan' arriba" readonly required>
                    </div>
                    <div>
                        <label>Duración del plan:</label>
                        <select name="meses" id="meses" onchange="calcularTotal()">
                            <option value="1">1 mes</option>
                            <option value="3">3 meses</option>
                            <option value="6">6 meses</option>
                            <option value="12">1 año (12 meses)</option>
                        </select>
                    </div>
                </div>

                <div class="total-box" id="total_mostrar">
                    Total a pagar: S/ 0.00
                </div>

                <div class="fila-form">
                    <div>
                        <label>Tu nombre o apodo:</label>
                        <input type="text" name="cliente_nombre" placeholder="Ej. Angel" required>
                    </div>
                    <div>
                        <label>¿Dónde quieres recibir tu cuenta y PIN?</label>
                        <select name="canal_entrega" id="canal_entrega" onchange="cambiarPlaceholder()">
                            <option value="WhatsApp">WhatsApp</option>
                            <option value="Gmail">Gmail</option>
                        </select>
                    </div>
                </div>

                <label id="label_contacto">Número de WhatsApp:</label>
                <input type="text" name="contacto_entrega" id="contacto_entrega" placeholder="Ej. 987654321" required>

                <button type="submit" class="btn-enviar">Registrar Pedido Ahora</button>
            </form>
        </section>
    </main>

    <a href="<?= htmlspecialchars($url_whatsapp_inicial) ?>"
       id="btn-whatsapp-flotante"
       class="whatsapp-flotante"
       target="_blank"
       rel="noopener noreferrer"
       aria-label="Escribir por WhatsApp a Rufon Play"
       title="Consultar por WhatsApp">
        <svg viewBox="0 0 32 32" width="28" height="28" fill="currentColor" aria-hidden="true">
            <path d="M16 2.5C8.55 2.5 2.5 8.55 2.5 16c0 2.38.62 4.7 1.8 6.75L2.35 29.65l7.1-1.86A13.4 13.4 0 0 0 16 29.5c7.45 0 13.5-6.05 13.5-13.5S23.45 2.5 16 2.5zm7.86 19.16c-.33.93-1.91 1.78-2.66 1.89-.68.1-1.54.14-2.48-.16-.57-.18-1.3-.42-2.24-.82-3.94-1.7-6.51-5.67-6.71-5.93-.2-.26-1.6-2.13-1.6-4.06s1.01-2.88 1.37-3.27c.36-.39.79-.49 1.05-.49.26 0 .52 0 .75.01.24.01.56-.09.88.67.33.79 1.12 2.73 1.22 2.93.1.2.16.43.03.69-.13.26-.2.43-.39.66-.2.23-.42.51-.6.69-.2.2-.41.42-.18.82.23.4 1.03 1.7 2.21 2.75 1.52 1.35 2.8 1.77 3.2 1.97.4.2.63.17.86-.1.23-.26.99-1.15 1.25-1.55.26-.39.53-.33.89-.2.36.13 2.3 1.08 2.69 1.28.4.2.66.3.76.46.1.16.1.95-.23 1.88z"/>
        </svg>
    </a>

    <script>
        let precioMensualActual = 0;
        let marcaActiva = 'todos';

        function filtrarMarca(marca, boton) {
            marcaActiva = marca;
            document.querySelectorAll('.btn-filtro').forEach(b => b.classList.remove('activo'));
            boton.classList.add('activo');
            filtrarCatalogo();
        }

        function filtrarCatalogo() {
            const texto = document.getElementById('buscador').value.toLowerCase().trim();
            const tarjetas = document.querySelectorAll('.tarjeta');
            tarjetas.forEach(tarjeta => {
                const coincideMarca = (marcaActiva === 'todos' || tarjeta.dataset.marca === marcaActiva);
                const coincideTexto = tarjeta.dataset.nombre.includes(texto);
                tarjeta.style.display = (coincideMarca && coincideTexto) ? 'flex' : 'none';
            });
        }

        function seleccionarPlan(id, nombre, precio) {
            document.getElementById('producto_id').value = id;
            document.getElementById('plan_nombre').value = nombre;
            precioMensualActual = parseFloat(precio);
            calcularTotal();
            document.getElementById('seccion-pedido').scrollIntoView({ behavior: 'smooth' });
        }

        function calcularTotal() {
            const meses = parseInt(document.getElementById('meses').value);
            const total = precioMensualActual * meses;
            const textoMeses = meses === 12 ? '1 año (12 meses)' : (meses === 1 ? '1 mes' : meses + ' meses');
            document.getElementById('total_mostrar').innerText =
                'Total a pagar (' + textoMeses + '): S/ ' + total.toFixed(2);
        }

        function cambiarPlaceholder() {
            const canal = document.getElementById('canal_entrega').value;
            const label = document.getElementById('label_contacto');
            const input = document.getElementById('contacto_entrega');
            if (canal === 'Gmail') {
                label.innerText = 'Correo de Gmail:';
                input.placeholder = 'Ej. tucorreo@gmail.com';
                input.type = 'email';
            } else {
                label.innerText = 'Número de WhatsApp:';
                input.placeholder = 'Ej. 987654321';
                input.type = 'text';
            }
        }

        (function() {
            const enlaceWs = document.getElementById('btn-whatsapp-flotante');
            const numeroWs = "<?= $whatsapp_dueno ?>";
            if (!enlaceWs) return;

            enlaceWs.addEventListener('click', function() {
                const planInput = document.getElementById('plan_nombre');
                const mesesSelect = document.getElementById('meses');
                const planTexto = planInput && planInput.value.trim() !== ''
                    ? planInput.value.trim()
                    : 'un perfil de streaming';
                const mesesNum = mesesSelect ? parseInt(mesesSelect.value, 10) : 1;
                const duracionTexto = mesesNum === 12
                    ? '1 año (12 meses)'
                    : (mesesNum === 1 ? '1 mes' : mesesNum + ' meses');

                const mensaje = "Hola Rufon Play, quiero pedir " + planTexto + " por " + duracionTexto + ".";
                enlaceWs.href = "https://wa.me/" + numeroWs + "?text=" + encodeURIComponent(mensaje);
            });
        })();
    </script>
</body>
</html>