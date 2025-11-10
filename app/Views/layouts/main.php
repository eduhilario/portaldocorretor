<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $pageTitle ?? 'Portal do Corretor'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="/">Portal do Corretor</a>
            </div>
    </nav>

    <main class="container">
        <?php include $contentView; ?>
    </main>

    <?php
    $flashMessage = null;
    if (isset($_SESSION['flash'])) {
        // Pega a mensagem da sessão
        $flashMessage = $_SESSION['flash'];
        // LIMPA a mensagem para que ela não apareça de novo
        unset($_SESSION['flash']);
    }
    ?>

    <?php if ($flashMessage): ?>
        <div class="toast-container position-fixed bottom-0 end-0 p-3">

            <div id="flashToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header 
                     bg-<?php echo $flashMessage['type'] == 'success' ? 'success' : 'danger'; ?> 
                     text-white">

                    <strong class="me-auto">
                        <?php echo $flashMessage['type'] == 'success' ? 'Sucesso!' : 'Atenção!'; ?>
                    </strong>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div class="toast-body">
                    <?php echo htmlspecialchars($flashMessage['message']); ?>
                </div>
            </div>

        </div>
    <?php endif; ?>    
    <footer class="container text-center mt-5 py-3 border-top">
        &copy; <?php echo date('Y'); ?> Portal do Corretor
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script src="https://unpkg.com/imask"></script>
    <script src="/corretor/js/user_form.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        var toastElement = document.getElementById('flashToast');
        if (toastElement) {
            var toast = new bootstrap.Toast(toastElement);
            toast.show();
        }
    });
    </script>
</body>
</html>