  <!-- Footer -->
  <footer class="bg-white border-top py-4 mt-auto">
      <div class="container text-center text-muted small">
          <p class="mb-1">&copy; <?= date('Y'); ?> YelpCamp Azərbaycan. Bütün hüquqlar qorunur.</p>
          <a href="<?= PATH; ?>" class="text-danger text-decoration-none">Ana Səhifə</a> |
          <a href="about" class="text-danger text-decoration-none">Haqqımızda</a>
      </div>
  </footer>

  <?php if (!auth_user()): ?>
      <!-- Giriş pəncərəsi (Login Modal) -->
      <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalTitle" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content border-0 shadow">
                  <div class="modal-header bg-danger text-white">
                      <h5 class="modal-title fw-bold" id="loginModalTitle">Daxil ol</h5>
                      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Bağla"></button>
                  </div>
                  <div class="modal-body p-4">
                      <form action="user/login" method="post">
                          <?= csrf_field(); ?>
                          <div class="mb-3">
                              <label class="form-label fw-semibold">Elektron poçt və ya istifadəçi adı</label>
                              <input type="text" name="login" class="form-control" value="<?= old('login'); ?>" placeholder="Email və ya istifadəçi adı" required>
                          </div>
                          <div class="mb-3">
                              <label class="form-label fw-semibold">Şifrə</label>
                              <input type="password" name="password" class="form-control" placeholder="Şifrənizi daxil edin" required>
                          </div>
                          <button type="submit" class="btn btn-danger w-100 py-2 fw-semibold">Daxil ol</button>
                      </form>
                      <p class="text-center small text-muted mt-3 mb-0">
                          Hesabınız yoxdur?
                          <a href="#" class="text-danger" data-bs-toggle="modal" data-bs-target="#signupModal">Qeydiyyatdan keçin</a>
                      </p>
                  </div>
              </div>
          </div>
      </div>

      <!-- Qeydiyyat pəncərəsi (Signup Modal) -->
      <div class="modal fade" id="signupModal" tabindex="-1" aria-labelledby="signupModalTitle" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content border-0 shadow">
                  <div class="modal-header bg-danger text-white">
                      <h5 class="modal-title fw-bold" id="signupModalTitle">Qeydiyyat</h5>
                      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Bağla"></button>
                  </div>
                  <div class="modal-body p-4">
                      <form action="user/signup" method="post">
                          <?= csrf_field(); ?>
                          <div class="mb-3">
                              <label class="form-label fw-semibold">İstifadəçi adı</label>
                              <input type="text" name="username" class="form-control" value="<?= old('username'); ?>"
                                  placeholder="məs. camper_01" required minlength="3" maxlength="50" pattern="[a-zA-Z0-9_.\-]+"
                                  title="Latın hərfləri, rəqəm və _ . -">
                          </div>
                          <div class="mb-3">
                              <label class="form-label fw-semibold">Email</label>
                              <input type="email" name="email" class="form-control" value="<?= old('email'); ?>" placeholder="email@numune.az" required maxlength="100">
                          </div>
                          <div class="mb-3">
                              <label class="form-label fw-semibold">Şifrə</label>
                              <input type="password" name="password" class="form-control" placeholder="Ən azı 6 simvol" required minlength="6">
                          </div>
                          <div class="mb-3">
                              <label class="form-label fw-semibold">Şifrənin təkrarı</label>
                              <input type="password" name="password_confirm" class="form-control" required minlength="6">
                          </div>
                          <button type="submit" class="btn btn-danger w-100 py-2 fw-semibold">Qeydiyyatdan keç</button>
                      </form>
                      <p class="text-center small text-muted mt-3 mb-0">
                          Artıq hesabınız var?
                          <a href="#" class="text-danger" data-bs-toggle="modal" data-bs-target="#loginModal">Daxil olun</a>
                      </p>
                  </div>
              </div>
          </div>
      </div>
  <?php endif; ?>

  <script src="assets/js/bootstrap.bundle.min.js"></script>

  <?php // Səhv olanda (məs. yanlış şifrə) pəncərəni səhifə açılan kimi yenidən açırıq ?>
  <?php if (!empty($_SESSION['open_modal'])): ?>
      <script>
          (function () {
              var el = document.getElementById(<?= json_encode($_SESSION['open_modal']); ?>);
              if (el) bootstrap.Modal.getOrCreateInstance(el).show();
          })();
      </script>
  <?php endif; ?>
  <?php
  // Bir dəfəlik məlumatlar göstərildi — silirik
  unset($_SESSION['open_modal'], $_SESSION['old']);
  ?>
  </body>

  </html>
