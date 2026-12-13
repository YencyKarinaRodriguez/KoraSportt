<?php
/** @var string[] $scripts archivos JS propios de la página (dentro de assets/js) */
?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= asset('js/admin/comun.js') ?>"></script>
<?php foreach ($scripts ?? [] as $script): ?>
    <script src="<?= asset('js/' . $script) ?>"></script>
<?php endforeach; ?>

</body>
</html>
