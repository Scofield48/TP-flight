<div class="page-heading">
    <div><p class="eyebrow">Catalogue</p><h1>Catégories de véhicules</h1></div>
    <?php if (in_array($currentUser['role'], [\App\Core\Auth::ROLE_MANAGER, \App\Core\Auth::ROLE_ADMIN], true)): ?>
        <a class="button" href="/categories/new">Ajouter une catégorie</a>
    <?php endif; ?>
</div>
<section class="panel">
    <?php if ($categories === []): ?>
        <p class="empty-state">Aucune catégorie n’est enregistrée.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table class="table table-hover">
                <thead><tr><th>Catégorie</th><th>Description</th><th>Véhicules liés</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td><?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($category['description'] ?? '—', ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= (int) $category['vehicle_count'] ?></td>
                        <td>
                            <?php if (in_array($currentUser['role'], [\App\Core\Auth::ROLE_MANAGER, \App\Core\Auth::ROLE_ADMIN], true)): ?>
                                <a href="/categories/<?= (int) $category['id'] ?>/edit">Modifier</a>
                                <?php if ((int) $category['vehicle_count'] === 0): ?>
                                    <form class="inline-form" action="/categories/<?= (int) $category['id'] ?>/delete" method="post"
                                          onsubmit="return confirm('Supprimer cette catégorie ?');">
                                        <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                        <button class="button-danger" type="submit">Supprimer</button>
                                    </form>
                                <?php endif; ?>
                            <?php else: ?>—<?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
