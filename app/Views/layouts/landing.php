<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <script>document.documentElement.classList.add('is-loading');setTimeout(function(){document.documentElement.classList.remove('is-loading')},5000)</script>
  <title><?= e($title ?? config('app.name')) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Fraunces:opsz,wght@9..144,400;9..144,500&display=swap">
  <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body>
  <?php $overlay = true; require BASE_PATH . '/app/Views/partials/navbar.php'; ?>
  <main><?= $content ?></main>
  <?php require BASE_PATH . '/app/Views/partials/footer.php'; ?>
  <div id="flash" hidden data-success="<?= e(flash('success')) ?>" data-error="<?= e(flash('error')) ?>"></div>
  <div id="toast" class="toast" role="status" data-show="false"></div>
  <script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
