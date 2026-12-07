<div class="page-heading">
    <div>
        <p class="eyebrow">Niveau 1 · Gestion des clients</p>
        <h1>Clients</h1>
        <p class="muted"><?= (int) $total ?> client<?= $total === 1 ? '' : 's' ?> au total</p>
    </div>
    <a class="button" href="/customers/new">Ajouter un client</a>
</div>

<section class="panel" aria-label="Liste des clients">
    <div class="list-toolbar">
        <form class="search-form" method="get" action="/customers">
            <label class="sr-only" for="search">Rechercher un client</label>
            <input class="form-control" id="search" name="search" type="search" placeholder="Nom, téléphone ou CIN"
                   value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>">
            <button class="btn btn-primary" type="submit">Rechercher</button>
        </form>
    </div>

    <?php if ($customers === []): ?>
        <div class="empty-state">
            <h2><?= $search === '' ? 'Aucun client pour le moment' : 'Aucun résultat' ?></h2>
            <p><?= $search === '' ? 'Ajoutez un client pour commencer.' : 'Essayez un autre nom, téléphone ou numéro CIN.' ?></p>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="table table-hover">
                <thead><tr><th>Nom</th><th>Téléphone</th><th>E-mail</th><th>CIN</th><th>Créé le</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($customers as $customer): ?>
                    <tr>
                        <td><?= htmlspecialchars($customer['first_name'] . ' ' . $customer['name'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($customer['phone'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($customer['email'] ?? '—', ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($customer['cin_number'] ?? '—', ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($customer['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><a href="/customers/<?= (int) $customer['id'] ?>">Détail</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <?php if ($pages > 1): ?>
        <nav class="pagination" aria-label="Pagination">
            <?php for ($number = 1; $number <= $pages; $number++): ?>
                <a href="/customers?page=<?= $number ?>&amp;search=<?= urlencode($search) ?>"
                   <?= $number === $page ? 'aria-current="page"' : '' ?>><?= $number ?></a>
            <?php endfor; ?>
        </nav>
    <?php endif; ?>
</section>
