<?php http_response_code(404); require 'config.php'; include 'header.php'; ?>
<div class="hero" style="padding:3rem 1rem">
  <h1 style="font-size:4rem;margin:0">404</h1>
  <p style="font-size:1.2rem">Страница не найдена</p>
  <p class="muted">Возможно, вы ищете то, чего здесь нет — или наоборот, нашли то, что не должны были.</p>
  <a href="dashboard.php" class="btn btn-primary mt-2">← В кабинет</a>
</div>
<?php include 'footer.php'; ?>