<?php
$fichier = "colis.json";
if (file_exists($fichier)) {
    $colis = json_decode(file_get_contents($fichier), true);
} else {
    $colis = [];
}

if (isset($_POST['ajouter'])) {
    $nouveau = [
        "tracking" => $_POST['tracking'],
        "client" => $_POST['client'],
        "telephone" => $_POST['telephone'],
        "description" => $_POST['description'],
        "statut" => $_POST['statut'],
    ];
    $colis[] = $nouveau;
    file_put_contents($fichier, json_encode($colis));
}
if (isset($_GET['supprimer'])) {
    $i =$_GET['supprimer'];
    array_contents($fichier, json_encode($colis));
}

$recherche =$_GET['recherche'] ?? ""?
$resultats = [];
foreach ($colis as $c) {
    if ($recherche == "" || strstr($c['tracking'],$recherche) || strstr($c['telephone'], $recherche)) {
        $resultat[] = $c;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title> Suivi de colis</title>
</head>
<body>
<h1> Suivi de colis</h1>
<h2>Ajouter un colis</h2>
<from method= "POST">
    <input type="text"  name="tracking"  placeholder="Numero de suivi" required> <br>
    <input type="text"  name="client"  placeholder="Nom du client" required> <br>
    <input type="text"  name="telephone"  placeholder="    Telephone" required> <br>
    <input type="text"  name="description"  placeholder="Description" > <br>
    <select name="statut">
      <option>En attente</option>
      <option>En cours</option>
      <option>En Livre</option>
    </select>  <br><br>
    <button type="submit"  name="ajouter">Enregistrer</button>


        
</form>   
<h2>recherche un colis</h2> 
<form method="GET">
  <input type="text" name="recherche" placeholder="Nunero de suivi ou telephone" value="<?=$recherche?>">
  <button type="submit">Rechecher</buttom>
  <a href="index.php">Tout affiche</a>
</from>
<h2> Liste des colis (<?= count($resultats) ?>)</h2>
<table>
  <tr> 
    <th>Numero de suivi</th>
    <th>Client</th>
    <th>Description</th>
    <th>Statut</th>
    <th>Action</th>
  </tr>

  <?php foreach ($colis as $i => $c): ?>
    <tr>
      <td><?= $c['tracking'] ?></td>
      <td><?= $c['client'] ?></td>
      <td><?= $c['telephone'] ?></td>
      <td><?= $c['description'] ?></td>
      <td><?= $c['statut'] ?></td>
      <td><a class="supprimer" herf=?suppime=<?= $i ?>"supprimer</a></td>
    
    
    
    
    </tr>
    <?php endfoeach; ?>



</table>
 
</body>
</html>