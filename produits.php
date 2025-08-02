<?php
require_once 'data/db.php';

$date = new DateTime();
$mois = (int)$date->format('m');
$saisonCourante = ($mois >= 3 && $mois <= 5) ? 'Printemps' :
                  (($mois >= 6 && $mois <= 8) ? 'Été' :
                  (($mois >= 9 && $mois <= 11) ? 'Automne' : 'Hiver'));

$sql = "
    SELECT 
        p.id, 
        p.nom, 
        p.description, 
        p.image_url, 
        s.nom AS saison,
        GROUP_CONCAT(j.nom SEPARATOR ', ') AS jours
    FROM produits p
    LEFT JOIN saisons s ON p.saison_id = s.id
    LEFT JOIN produit_jour pj ON p.id = pj.produit_id
    LEFT JOIN jours j ON pj.jour_id = j.id
    GROUP BY p.id
";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include 'partials/header.php'; ?>

<main>
    <section>
      <h1 class="text-center">Nos paniers disponibles</h1>
      <p class="text-center">Retrouvez ici les fruits et légumes de saison disponibles à la vente</p>
    </section>

    <section class="filters">
        <button data-filtre="tous">Tous</button>
        <button data-filtre="mercredi">Mercredi</button>
        <button data-filtre="samedi">Samedi</button>
    </section>

    <section class="grid">
        <?php foreach ($produits as $produit): ?>
            <?php
                $joursClasses = strtolower(str_replace([', ', ','], ' ', $produit['jours']));
            ?>
            <div class="produit" data-jour="<?php echo $joursClasses; ?>">
                <img src="<?php echo htmlspecialchars($produit['image_url']); ?>" alt="<?php echo htmlspecialchars($produit['nom']); ?>">
                <h2><?php echo htmlspecialchars($produit['nom']); ?></h2>
                <p><?php echo htmlspecialchars($produit['description']); ?></p>
                <p><em>Saison : <?php echo htmlspecialchars($produit['saison']); ?></em></p>
                <p><strong>Jours :</strong> <?php echo htmlspecialchars($produit['jours']); ?></p>
            </div>
        <?php endforeach; ?>
    </section>
</main>

<?php include 'partials/footer.php'; ?>

<script>
  window.addEventListener("DOMContentLoaded", function () {
    const boutons = document.querySelectorAll('[data-filtre]');
    const cartes = document.querySelectorAll('.produit');
    console.log("Cartes trouvées :", cartes.length);
    boutons.forEach(bouton => {
      bouton.addEventListener('click', () => {
        const filtre = bouton.dataset.filtre;
        cartes.forEach(carte => {
          const jours = carte.dataset.jour;
          if (filtre === 'tous' || jours.includes(filtre)) {
            carte.style.display = 'block';
          } else {
            carte.style.display = 'none';
          }
        });
      });
    });
  });
</script>
