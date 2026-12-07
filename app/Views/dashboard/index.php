<div class="page-heading"><div><p class="eyebrow">Vue d’ensemble · données réelles</p><h1>Tableau de bord</h1></div></div>
<section class="metric-grid" aria-label="Indicateurs clés">
    <article class="metric-card"><span>Véhicules enregistrés</span><strong><?= (int) $metrics['vehicles'] ?></strong></article>
    <article class="metric-card"><span>Véhicules disponibles aujourd’hui</span><strong><?= (int) $metrics['available'] ?></strong></article>
    <article class="metric-card"><span>Réservations créées ce mois</span><strong><?= (int) $metrics['reservations'] ?></strong></article>
    <article class="metric-card"><span>Locations en cours</span><strong><?= (int) $metrics['rentals'] ?></strong></article>
    <article class="metric-card"><span>Recettes encaissées ce mois</span><strong><?= number_format((int) $metrics['revenue'], 0, ',', ' ') ?> Ar</strong></article>
</section>
<section class="panel chart-panel">
    <h2>Recettes encaissées par mois</h2>
    <p class="muted">Montants agrégés depuis les paiements enregistrés sur les six derniers mois.</p>
    <canvas id="revenue-chart" aria-label="Graphique des recettes mensuelles" role="img"></canvas>
</section>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof Chart === 'undefined') {
        document.getElementById('revenue-chart').insertAdjacentHTML('afterend', '<p class="alert alert-error" role="alert">Le graphique n’a pas pu être chargé.</p>');
        return;
    }
    new Chart(document.getElementById('revenue-chart'), {
        type: 'bar',
        data: {
            labels: <?= json_encode($metrics['chartLabels'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>,
            datasets: [{
                label: 'Recettes (Ar)',
                data: <?= json_encode($metrics['chartValues'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>,
                backgroundColor: 'rgba(197, 155, 91, .85)',
                borderColor: '#80602d',
                borderWidth: 1
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
    });
});
</script>
