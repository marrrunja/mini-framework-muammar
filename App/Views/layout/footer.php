 <!-- aku pengen render sesuatu di bawah sini -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <?php if(isset($scripts)): ?>
    <?php foreach($scripts as $script): ?>
        <?= $script ?>
    <?php endforeach; ?>
    <?php endif; ?>
  </body>
</html>