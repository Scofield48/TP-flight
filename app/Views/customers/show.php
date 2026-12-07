<div class="page-heading">
    <div>
        <p class="eyebrow">Fiche client</p>
        <h1><?= htmlspecialchars($customer['first_name'] . ' ' . $customer['name'], ENT_QUOTES, 'UTF-8') ?></h1>
    </div>
    <div class="actions">
        <a class="button button-secondary" href="/customers">Retour à la liste</a>
        <a class="button" href="/customers/<?= (int) $customer['id'] ?>/edit">Modifier</a>
    </div>
</div>

<section class="panel">
    <dl class="detail-list">
        <dt>Téléphone</dt><dd><?= htmlspecialchars($customer['phone'], ENT_QUOTES, 'UTF-8') ?></dd>
        <dt>E-mail</dt><dd><?= htmlspecialchars($customer['email'] ?? '—', ENT_QUOTES, 'UTF-8') ?></dd>
        <dt>Adresse</dt><dd><?= nl2br(htmlspecialchars($customer['address'] ?? '—', ENT_QUOTES, 'UTF-8')) ?></dd>
        <dt>Numéro CIN</dt><dd><?= htmlspecialchars($customer['cin_number'] ?? '—', ENT_QUOTES, 'UTF-8') ?></dd>
        <dt>Créé le</dt><dd><?= htmlspecialchars($customer['created_at'], ENT_QUOTES, 'UTF-8') ?></dd>
        <dt>Identifiant</dt><dd><?= (int) $customer['id'] ?></dd>
    </dl>
</section>

<?php if (in_array($currentUser['role'], [\App\Core\Auth::ROLE_MANAGER, \App\Core\Auth::ROLE_ADMIN], true)): ?>
    <form class="confirm-delete" action="/customers/<?= (int) $customer['id'] ?>/delete" method="post"
          onsubmit="return confirm('Archiver ce client ?');">
        <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
        <button class="button-danger" type="submit">Supprimer le client</button>
    </form>
<?php endif; ?>
