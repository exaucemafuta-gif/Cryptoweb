<?php include("traitement.php"); ?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Crypto App</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<form method="POST" action="index.php">
<div class="header">
<h2>Cryptographie</h2>
<p class="author">Par EXAUCE MAFUTA BILALI L3</p>
</div>
<div class="form-group">
<label>Algorithme</label>
<select name="algo" id="algo">
    <option value="cesar" <?php if (($algo ?? '')=="cesar") echo"selected"?>>Cesar</option>
    <option value="affine" <?php if (($algo ?? '')=="affine") echo"selected"?>>Affine</option>
    <option value="vigenere" <?php if (($algo ?? '')=="vigenere") echo"selected"?>>Vigenère</option>
    <option value="autokey" <?php if (($algo ?? '')=="autokey") echo"selected"?>>Autokey</option>
    <option value="playfair" <?php if (($algo ?? '')=="playfair") echo"selected"?>>Playfair</option>
</select>
</div>

<div class="form-group">
<label>Message</label>
<textarea name="message" id="message" placeholder="Entrez un message avec des lettres uniquement" required><?php echo $_POST['message'] ?? ''; ?></textarea>
<p id="error-msg" class="error"></p>
</div>

<div class="form-group" id="cle-group">
<label>Clé</label>
<input type="text" name="cle" id="cle" value="<?php echo $_POST['cle'] ?? ''; ?>" required>
<p id="error-msg" class="error"></p>
<p class="error"><?php echo $erreur ?? ''; ?></p>
<small>(Affine : a,b; Cesar:chiffre exclusivement | autres : texte ou nombre)</small>
</div>

<!-- MATRICE PLAYFAIR -->
<div id="matrice" class="form-group" style="display:none;">
<label>Matrice Playfair (5x5)</label>

<div class="grid">
<?php
for($i=0;$i<5;$i++){
    for($j=0;$j<5;$j++){
        echo '<input type="text" name="m'.$i.$j.'" maxlength="1">';
    }
}
?>
</div>

<p class="error"><?php echo $erreurMatrice ?? ''; ?></p>
</div>

<div class="form-group">
<label>Chiffrement</label>
<input type="text" value="<?php echo $chiffre ?? ''; ?>" readonly>
</div>

<div class="form-group">
<label>Déchiffrement</label>
<input type="text" value="<?php echo $dechiffre ?? ''; ?>" readonly>
</div>

<div class="buttons">
<button type="submit">Exécuter</button>
<button onclick="resetForm()" type= "button" >Nettoyer</button>
</div>

</form>

</div>

<script>
const algo = document.getElementById("algo");
const matrice = document.getElementById("matrice");
const cleGroup = document.getElementById("cle-group");
const cleInput = document.getElementById("cle");

function updateInterface(){

    if(algo.value === "playfair"){
        // afficher matrice
        matrice.style.display = "block";

        // masquer clé
        cleGroup.style.display = "none";
        cleInput.required = false;
        cleInput.value = "";

    } else {
        // cacher matrice
        matrice.style.display = "none";

        // afficher clé
        cleGroup.style.display = "block";
        cleInput.required = true;
    }
}

// changement utilisateur
algo.addEventListener("change", updateInterface);

//  TRÈS IMPORTANT : au chargement
window.addEventListener("load", updateInterface);

const form = document.querySelector("form");
const errorMsg = document.getElementById("error-msg");

form.addEventListener("submit", function(e){

    let algo = document.getElementById("algo").value;
    let cle = document.getElementById("cle").value.trim();

    errorMsg.textContent = "";

    if(algo === "cesar"){
        if(!/^\d+$/.test(cle)){
            e.preventDefault();
            errorMsg.textContent = "Clé doit être un nombre (ex: 3)";
        }
    }

    if(algo === "affine"){
        if(!/^\d+,\d+$/.test(cle)){
            e.preventDefault();
            errorMsg.textContent = "Clé doit être sous forme a,b (ex: 5,8)";
        }
    }

    if(algo === "vigenere" || algo === "autokey"){
        if(!/^[a-zA-Z]+$/.test(cle)){
            e.preventDefault();
            errorMsg.textContent = "Clé doit être un mot (lettres uniquement)";
        }
    }

    if(algo === "playfair"){
        // pas de clé
        return;
    }

});
function resetForm(){

    const form = document.querySelector("form");
    const algo = document.getElementById("algo");

    // 🔥 garder valeur actuelle
    const currentAlgo = algo.value;

    // reset formulaire
    form.reset();

    // 🔥 restaurer l'algo choisi
    algo.value = currentAlgo;

    // vider résultats
    document.querySelectorAll("input[readonly]").forEach(el => el.value = "");

    // vider erreur
    const err = document.querySelector(".error");
    if(err) err.textContent = "";

    // remettre interface correcte
    algo.dispatchEvent(new Event("change"));

    //vider le message
    document.querySelector("textarea").value="";

    //vider la clé
    document.getElementById("cle").value="";
}



   
    


</script>

</body>
</html>
