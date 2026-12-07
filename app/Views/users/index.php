<div class="page-heading"><div><p class="eyebrow">Administration</p><h1>Utilisateurs et rôles</h1></div></div>
<section class="panel">
    <p>Les inscriptions créent des comptes utilisateur. Seul un administrateur peut attribuer les rôles supérieurs.</p>
    <?php if ($users === []): ?><p class="empty-state">Aucun utilisateur enregistré.</p>
    <?php else: ?><div class="table-wrap"><table class="table table-hover">
        <thead><tr><th>Nom</th><th>E-mail</th><th>Rôle</th><th>Créé le</th><th>Modifier le rôle</th></tr></thead>
        <tbody><?php foreach ($users as $user): ?><tr>
            <td><?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($user['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?php if ((int) $user['id'] === (int) $currentUser['id']): ?>Compte actuel
                <?php else: ?><form class="role-form" action="/users/<?= (int) $user['id'] ?>/role" method="post">
                    <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                    <select class="form-select" name="role" aria-label="Rôle de <?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?>">
                        <?php foreach (['utilisateur' => 'Utilisateur', 'gestionnaire' => 'Gestionnaire', 'administrateur' => 'Administrateur'] as $value => $label): ?>
                            <option value="<?= $value ?>" <?= $user['role'] === $value ? 'selected' : '' ?>><?= $label ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button class="btn btn-primary" type="submit">Enregistrer</button>
                </form><?php endif; ?></td>
        </tr><?php endforeach; ?></tbody>
    </table></div><?php endif; ?>
</section>
