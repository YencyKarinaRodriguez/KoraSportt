<?php
/** @var string[] $scripts archivos JS propios de la página (dentro de assets/js) */
?>
</main>

<footer>
    <strong>KORA SPORT</strong>
    <p class="mb-0 mt-2">Tu estilo, tu movimiento.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php foreach ($scripts ?? [] as $script): ?>
    <script src="<?= asset('js/' . $script) ?>"></script>
<?php endforeach; ?>

</body>
</html>
