</div><!-- /container -->

<!-- TODO 25: Agrega el indicador de capa MVC (igual que en la demo).
     Muestra en una cajita fija (position:fixed) qué Controller,
     Model y View se está usando en esta petición.
     Pista: usa $_GET['c'] y $_GET['a'] para construir el texto. -->
     <?php
     $controller= $_GET['c'] ??'inicio';
     $action= $_GET['a'] ?? 'index';
     ?>
     <div style="position: fixed; bottom: 20px; right: 20px; background: #333; color: #fff;
     padding: 10px; border-radius: 5px; z-index: 1000; font-family: sans-serif; font-size:12px;"><strong>MVC Layer:</strong><br>
     C:<?php echo htmlspecialchars($controller); ?><br>
     A:<?php echo htmlspecialchars($action); ?>
     </div>
<footer class="bg-dark text-white text-center py-3 mt-5">
    <p class="mb-0 small">
        LibroStore · ADSO PHP MVC 2026 &nbsp;|&nbsp;
        <a href="../enunciado.html" class="text-info text-decoration-none">Enunciado</a> &nbsp;|&nbsp;
        <a href="../teoria.html" class="text-info text-decoration-none">Teoría</a>
    </p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
