<!-- VIEW: home/index.php -->
<!-- TODO 26: Crea la página de bienvenida de LibroStore.
     Debe incluir:
       - Un título principal usando $titulo (escapado con e())
       - Una descripción breve de la tienda
       - Un botón o enlace que lleve al catálogo: ?c=libro&a=index
       - Un bloque de código (estilo terminal) que muestre el flujo
         MVC de esta petición, como en la demo:
           Navegador → index.php?c=home&a=index
           Router    → HomeController::index()
           Controller→ View::render('home/index', [...])
           View      → HTML al navegador ✓
-->

<h1><?= e($titulo) ?></h1>

<!-- TODO 26: el resto de tu contenido aquí -->
<h1><?e('$titulo')?></h1>
<section class="welcome-container">
<p>Bienvenidos a LibroStore,
  tu rinco fovorito para descubrir grandes historias y ampliar
  tu biblioteca personal.
</p>
<a class ="btn" href="?c=libro&a=index">Ir al Catalogo</a>
</section>
<div class="terminal-flow" style="background-color: #1e1e1e; color: #d4d4d4; padding: 15px;
border-radius: 5px; font-family: monospace; margin-top: 20px;">
    <p style="color: #6a9955;">// Flujo MVC de esta petición:</p>
    <div>Navegador  &rarr; index.php?c=home&a=index</div>
    <div>Router     &rarr; HomeController::index()</div>
    <div>Controller &rarr; View::render('home/index', [...])</div>
    <div>View       &rarr; HTML al navegador &check;</div>
</div>