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

<main class="section-tint py-8">
    <section class="text-center mb-6">
        <h1 class="text-3xl font-bold font-serif text-gray-800 mb-2">Nos paniers disponibles</h1>
        <p class="text-gray-600">Retrouvez ici les fruits et légumes de saison disponibles à la vente</p>
    </section>

    <section class="filters mb-8 text-center">
        <button class="btn-olive" data-filtre="tous">Tous</button>
        <button class="btn-olive" data-filtre="mercredi">Mercredi</button>
        <button class="btn-olive" data-filtre="samedi">Samedi</button>
    </section>

    <section class="grid px-4">
        <?php foreach ($produits as $produit): ?>
            <?php
                $joursClasses = strtolower(str_replace([', ', ','], ' ', $produit['jours']));
            ?>
            <div class="produit" data-jour="<?php echo $joursClasses; ?>">
               <img 
  src="<?php echo $produit['image_url'] ?: 'assets/img/produits/placeholder.jpg'; ?>" 
  alt="<?php echo htmlspecialchars($produit['nom']); ?>" 
  loading="lazy" 
  width="400" 
  height="250">
                <h2 class="font-bold text-lg mt-2 mb-1 font-serif"><?php echo htmlspecialchars($produit['nom']); ?></h2>
                <p class="text-sm text-gray-700"><?php echo htmlspecialchars($produit['description']); ?></p>
                <p class="italic text-gray-500 text-sm mt-1">Saison : <?php echo htmlspecialchars($produit['saison']); ?></p>
                <p class="text-sm text-gray-700"><strong>Jours :</strong> <?php echo htmlspecialchars($produit['jours']); ?></p>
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
