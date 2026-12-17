<style>
.quantity input.qty {
    width: 90px !important;
    padding: 0 !important;
    text-align: center !important;
}
</style>
```php
<div class="page-heading" id="top">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="inner-content">
                    <h2><?= htmlspecialchars($produit['nom']) ?></h2>
                    <span>Fiche produit</span>
                </div>
            </div>
        </div>
    </div>
</div>
<section class="section" id="product">
    <div class="container">
        <div class="row">

            <!-- Image du produit -->
            <div class="col-lg-8">
                <div class="left-images">
                    <img
                        src="/assets/images/<?= htmlspecialchars($produit['photo']) ?>"
                        alt="<?= htmlspecialchars($produit['nom']) ?>"
                        style="width: 100%; height: 500px; object-fit: cover;">
                </div>
            </div>

            <!-- Informations du produit -->
            <div class="col-lg-4">
                <div class="right-content">

                    <h4><?= htmlspecialchars($produit['nom']) ?></h4>

                    <span class="price">
                        <?= number_format($produit['prix'], 0, ',', ' ') ?> Ar
                    </span>

                    <!-- Étoiles -->
                    <ul class="stars">
                        <?php for ($i = 0; $i < $produit['note']; $i++): ?>
                            <li><i class="fa fa-star"></i></li>
                        <?php endfor; ?>
                    </ul>

                    <!-- Description -->
                    <span>
                        <?= htmlspecialchars($produit['description']) ?>
                    </span>

                    <div class="quantity-content">
                        <div class="left-content">
                            <h6>Quantité</h6>
                        </div>

                        <div class="right-content">
                            <div class="quantity buttons_added">
                                <input type="button" value="-" class="minus">

                                <input
                                    type="number"
                                    step="1"
                                    min="1"
                                    name="quantity"
                                    value="1"
                                    title="Qty"
                                    class="input-text qty text"
                                    size="4">

                                <input type="button" value="+" class="plus">
                            </div>
                        </div>
                    </div>

                    <!-- Total -->
                    <div class="total">
                        <h4>
                            Total :
                            <span id="total">
                                <?= number_format($produit['prix'], 0, ',', ' ') ?> Ar
                            </span>
                        </h4>

                        <div class="main-border-button">
                            <a href="#">Ajouter au panier</a>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var prix = <?= (float) $produit['prix'] ?>;
    var champ = document.querySelector('input[name="quantity"]');
    var total = document.getElementById('total');

    function majTotal() {
        var q = parseInt(champ.value) || 1;
        total.textContent = (prix * q).toLocaleString('fr-FR') + ' Ar';
    }

    document.querySelectorAll('.plus, .minus').forEach(function (bouton) {
        bouton.addEventListener('click', function () { setTimeout(majTotal, 0); });
    });
    champ.addEventListener('input', majTotal);
});
</script>

```