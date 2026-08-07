</main>

<!-- Lock Screen -->
<div id="lock-overlay" class="lock-overlay" style="display:none">
  <div class="lock-box">
    <div class="lock-icon">🔒</div>
    <h3>Tela bloqueada</h3>
    <p>Digite sua senha para continuar</p>
    <input type="password" id="lock-senha" placeholder="Senha" class="form-control"
           autocomplete="current-password">
    <!-- Mensagem de erro inline (z-index seguro) -->
    <p id="lock-error" style="display:none;margin:8px 0 0;font-size:13px;
       color:#f87171;font-weight:600;text-align:center"></p>
    <button class="btn-primary w-full mt-2" onclick="unlockScreen()">Desbloquear</button>
    <a href="<?= BASE_URL ?>/index.php?page=logout" class="lock-logout">Encerrar sessão</a>
  </div>
</div>

<!-- LGPD -->
<?php include __DIR__ . '/partials/lgpd_modal.php'; ?>

<footer class="site-footer">
  <div class="footer-inner">
    <span>CECAPE © <?= date('Y') ?> — SISTEMA DE RESERVAS DE ESTÚDIO MB</span>
    <span class="sep">|</span>
    <a href="mailto:suporte.cecape@scseduca.com.br">suporte.cecape@scseduca.com.br</a>
    <span class="sep">|</span>
    <a href="#">WhatsApp</a>
    <span class="sep">|</span>
    <button class="lgpd-footer-link" onclick="lgpdOpen()">Política de Privacidade</button>
  </div>
</footer>

<script>const BASE_URL = '<?= BASE_URL ?>';</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= BASE_URL ?>/assets/js/app.js"></script>
</body>
</html>