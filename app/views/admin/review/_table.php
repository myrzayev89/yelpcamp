<?php

/**
 * Rəylər cədvəli (rəylər səhifəsində və paneldə istifadə olunur)
 * @var array $reviews  rəylər (username, camp_title, camp_slug ilə)
 */
$badges = ['pending' => 'bg-warning text-dark', 'approved' => 'bg-success', 'rejected' => 'bg-secondary'];
$names = \app\models\admin\Review::STATUSES;
?>
<div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light small">
            <tr>
                <th>Düşərgə</th>
                <th>İstifadəçi</th>
                <th>Ulduz</th>
                <th style="min-width: 260px">Rəy</th>
                <th>Status</th>
                <th>Tarix</th>
                <th class="text-end">Əməliyyat</th>
            </tr>
        </thead>
        <tbody class="small">
            <?php foreach ($reviews as $review): ?>
                <tr>
                    <td><a href="campground/<?= h($review['camp_slug']); ?>" target="_blank" class="text-decoration-none"><?= h($review['camp_title']); ?></a></td>
                    <td><?= h($review['username']); ?></td>
                    <td class="text-warning text-nowrap"><?= stars($review['rating']); ?></td>
                    <td class="text-secondary"><?= nl2br(h($review['body'])); ?></td>
                    <td><span class="badge <?= $badges[$review['status']]; ?>"><?= $names[$review['status']]; ?></span></td>
                    <td class="text-nowrap text-muted"><?= date('d.m.Y H:i', strtotime($review['created_at'])); ?></td>
                    <td class="text-end text-nowrap">
                        <?php // Hər düymə ayrıca kiçik POST formasıdır (CSRF tokeni ilə) ?>
                        <?php if ($review['status'] !== 'approved'): ?>
                            <form action="admin/review/approve" method="post" class="d-inline">
                                <?= csrf_field(); ?><input type="hidden" name="id" value="<?= (int) $review['id']; ?>">
                                <button class="btn btn-sm btn-success" title="Dərc et"><i class="bi bi-check-lg"></i></button>
                            </form>
                        <?php endif; ?>
                        <?php if ($review['status'] !== 'rejected'): ?>
                            <form action="admin/review/reject" method="post" class="d-inline">
                                <?= csrf_field(); ?><input type="hidden" name="id" value="<?= (int) $review['id']; ?>">
                                <button class="btn btn-sm btn-outline-secondary" title="Rədd et"><i class="bi bi-x-lg"></i></button>
                            </form>
                        <?php endif; ?>
                        <form action="admin/review/delete" method="post" class="d-inline" onsubmit="return confirm('Rəy tamamilə silinsin?');">
                            <?= csrf_field(); ?><input type="hidden" name="id" value="<?= (int) $review['id']; ?>">
                            <button class="btn btn-sm btn-outline-danger" title="Sil"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
