<?php

/**
 * İstifadəçilər (ünvan: /admin/user)
 * @var array $users
 * @var \core\Pagination $pagination
 * @var string $q   axtarış
 * @var int $me     özümüzün ID-si (özümüzü silmək / rolumuzu dəyişmək olmaz)
 */
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h3 class="fw-bold mb-0">İstifadəçilər</h3>
    <form action="admin/user" method="get" class="d-flex gap-2">
        <input type="search" name="q" class="form-control form-control-sm" placeholder="Ad və ya email" value="<?= h($q); ?>">
        <button class="btn btn-sm btn-danger"><i class="bi bi-search"></i></button>
    </form>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small">
                <tr>
                    <th>#</th>
                    <th>İstifadəçi adı</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Rəy</th>
                    <th>Düşərgə</th>
                    <th>Qeydiyyat</th>
                    <th class="text-end">Əməliyyat</th>
                </tr>
            </thead>
            <tbody class="small">
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td class="text-muted"><?= (int) $u['id']; ?></td>
                        <td class="fw-semibold"><?= h($u['username']); ?></td>
                        <td><?= h($u['email']); ?></td>
                        <td>
                            <span class="badge <?= $u['role'] === 'admin' ? 'bg-danger' : 'bg-light text-dark border'; ?>">
                                <?= $u['role'] === 'admin' ? 'Admin' : 'İstifadəçi'; ?>
                            </span>
                        </td>
                        <td><?= (int) $u['reviews_count']; ?></td>
                        <td><?= (int) $u['camps_count']; ?></td>
                        <td class="text-muted text-nowrap"><?= date('d.m.Y', strtotime($u['created_at'])); ?></td>
                        <td class="text-end text-nowrap">
                            <?php if ((int) $u['id'] !== $me): ?>
                                <form action="admin/user/role" method="post" class="d-inline">
                                    <?= csrf_field(); ?><input type="hidden" name="id" value="<?= (int) $u['id']; ?>">
                                    <button class="btn btn-sm btn-outline-secondary">
                                        <?= $u['role'] === 'admin' ? 'Adi istifadəçi et' : 'Admin et'; ?>
                                    </button>
                                </form>
                                <form action="admin/user/delete" method="post" class="d-inline"
                                    onsubmit="return confirm('İstifadəçi silinsin? Onun rəyləri və əlavə etdiyi düşərgələr də silinəcək.');">
                                    <?= csrf_field(); ?><input type="hidden" name="id" value="<?= (int) $u['id']; ?>">
                                    <button class="btn btn-sm btn-outline-danger" title="Sil"><i class="bi bi-trash"></i></button>
                                </form>
                            <?php else: ?>
                                <span class="text-muted">siz</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $pagination->getHtml(); ?>
