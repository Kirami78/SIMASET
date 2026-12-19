            </div>
        </main>

        <footer class="app-footer d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
            <div>
                <strong class="text-dark">SIMASET</strong> &middot; Sistem Manajemen Multi-Tabel Sederhana
            </div>
            <div>
                M.Tanzil Kirami Hamdi - 202301110047
            </div>
        </footer>
    </div>
</div>

<?php
$flashAlert = getFlash();
if ($flashAlert !== null):
?>
<script>
    window.SIMASET_FLASH = <?= json_encode($flashAlert, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
</script>
<?php endif; ?>

<?php if (!empty($formErrors) && is_array($formErrors)): ?>
<script>
    window.SIMASET_FORM_ERROR = <?= json_encode(
        '<ul class="text-start mb-0 ps-3">' . implode('', array_map(
            static fn(string $msg): string => '<li>' . e($msg) . '</li>',
            $formErrors
        )) . '</ul>',
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
    ) ?>;
</script>
<?php endif; ?>

<!-- Bootstrap 5.3.3 Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- SweetAlert2 v11 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Custom App JS -->
<script src="assets/js/app.js"></script>
</body>
</html>
