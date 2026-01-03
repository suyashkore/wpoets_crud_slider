    </main>

    <footer class="border-top py-4">
        <div class="container small text-muted">
            Core PHP + MySQL CRUD demo (Bootstrap, jQuery, Slick).
        </div>
    </footer>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Slick -->
    <script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

    <script>
        window.APP_BASE_URL = "<?php echo e(BASE_URL); ?>";
    </script>
    <script src="<?php echo (BASE_URL ? BASE_URL : ''); ?>/assets/js/app.js"></script>
</body>
</html>
