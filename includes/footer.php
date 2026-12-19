</main>

<footer class="bg-white border-top py-3 mt-auto">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small text-muted">
        <span>SIMASET &mdash; PHP Native OOP &amp; MySQL</span>
        <?php if (isset($db) && $db instanceof Database): ?>
            <?php
            $ms = $db->getTotalQueryMs();
            $badgeClass = $ms < 1000 ? 'bg-success-subtle text-success-emphasis' : 'bg-danger-subtle text-danger-emphasis';
            ?>
            <span class="badge <?= $badgeClass ?> fw-normal px-2 py-1 num">
                <?= $db->getQueryCount() ?> query &bull; <?= number_format($ms, 2) ?> ms
                (<?= $ms < 1000 ? '&lt; 1 detik' : '&ge; 1 detik' ?>)
            </span>
        <?php endif; ?>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Konfirmasi hapus interaktif sebelum mengeksekusi delete.php
    document.querySelectorAll('.btn-delete').forEach(function (button) {
        button.addEventListener('click', function (e) {
            e.preventDefault();
            const url = button.dataset.url;
            const name = button.dataset.name || 'data ini';

            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: 'Yakin ingin menghapus "' + name + '"? Tindakan ini tidak bisa dibatalkan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, Delete!',
                cancelButtonText: 'Cancel',
                reverseButtons: true
            }).then(function (result) {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            });
        });
    });

    <?php $flash = getFlash(); ?>
    <?php if ($flash !== null): ?>
    Swal.fire({
        icon: <?= json_encode($flash['icon'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
        title: <?= json_encode($flash['title'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
        text: <?= json_encode($flash['text'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
        confirmButtonColor: '#212529'
    });
    <?php endif; ?>
});
</script>
</body>
</html>