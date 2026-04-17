<?php

$chiffre=""; $dechiffre=""; $erreurMatrice=""; $erreur="";



if(isset($_POST['message'],$_POST['algo'])&& ! isset($_POST['reset'])){

$algo=$_POST['algo'] ?? '';
$cle=$_POST['cle'] ?? '';

if(isset($_POST['algo'])){

    if($algo == "cesar" && !preg_match("/^\d+$/",$cle)){
        $erreur = "Clé César invalide (nombre attendu)";
    }

    if($algo == "affine" && !preg_match("/^\d+,\d+$/",$cle)){
        $erreur = "Clé Affine invalide (ex: 5,8)";
    }

    if(($algo == "vigenere" || $algo=="autokey") && !preg_match("/^[a-zA-Z]+$/",$cle)){
        $erreur = "Clé doit contenir uniquement des lettres";
    }
    
}

/* ===== CESAR ===== */
function cesar($m,$k){
    $r="";
    for($i=0;$i<strlen($m);$i++){
        $c=$m[$i];
        if(ctype_alpha($c)){
            $x=ord($c)-97;
            $r.=chr((($x+$k)%26)+97);
        } else $r.=$c;
    }
    return $r;
}

/* ===== AFFINE ===== */
function inv($a){
    for($i=1;$i<26;$i++){
        if(($a*$i)%26==1) return $i;
    }
    return -1;
}

function affine($m,$a,$b,$mode){
    $r="";
    $a_inv=inv($a);
    for($i=0;$i<strlen($m);$i++){
        $x=ord($m[$i])-97;
        if($mode=="c") $y=($a*$x+$b)%26;
        else $y=($a_inv*($x-$b+26))%26;
        $r.=chr($y+97);
    }
    return $r;
}

/* ===== VIGENERE ===== */
function vigenere($m,$k,$mode){
    $r=""; $j=0;
    for($i=0;$i<strlen($m);$i++){
        $x=ord($m[$i])-97;
        $kk=ord($k[$j%strlen($k)])-97;
        if($mode=="c") $y=($x+$kk)%26;
        else $y=($x-$kk+26)%26;
        $r.=chr($y+97);
        $j++;
    }
    return $r;
}

/* ===== AUTOKEY ===== */
function autokey($m,$k,$mode){
    $r="";
    if($mode=="c"){
        $kfull=$k.$m;
        for($i=0;$i<strlen($m);$i++){
            $r.=chr(((ord($m[$i])-97 + ord($kfull[$i])-97)%26)+97);
        }
    } else {
        $kfull=$k;
        for($i=0;$i<strlen($m);$i++){
            $x=(ord($m[$i])-97 - (ord($kfull[$i])-97)+26)%26;
            $c=chr($x+97);
            $r.=$c;
            $kfull.=$c;
        }
    }
    return $r;
}

/* ===== PLAYFAIR VALIDATION ===== */
function validerMatrice($p){
    $lettres=[];
    for($i=0;$i<5;$i++){
        for($j=0;$j<5;$j++){
            $v=$p["m$i$j"] ?? '';
            if($v=="" || !ctype_alpha($v) || $v=="j") return "Matrice invalide";
            $lettres[]=$v;
        }
    }
    if(count(array_unique($lettres))!=25) return "Doublons détectés";
    return true;
}
function getMatrix($post){
    $mat=[];
    for($i=0;$i<5;$i++){
        for($j=0;$j<5;$j++){
            $mat[$i][$j]=strtolower($post["m$i$j"]);
        }
    }
    return $mat;
}

function findPos($mat,$l){
     for($i=0;$i<5;$i++){    
        for($j=0;$j<5;$j++){
            if($mat[$i][$j]==$l){
                return [$i,$j];
            }
        }
     }    
}

function preparePlayfair($msg){

    $msg = strtolower(str_replace("j","i",$msg));
    $msg = preg_replace("/[^a-z]/","",$msg);

    $res = "";

    for($i=0;$i<strlen($msg);$i++){
        $a = $msg[$i];
        $b = $msg[$i+1] ?? '';

        if($a == $b){
            $res .= $a."x";
        } else {
            $res .= $a;
            if($b != ''){
                $res .= $b;
                $i++;
            }
        }
    }

    if(strlen($res)%2 != 0){
        $res .= "x";
    }

    return $res;
}

function playfair($msg,$mat,$mode){

    $msg = preparePlayfair($msg);
    $res = "";

    for($i=0;$i<strlen($msg);$i+=2){

        $a = $msg[$i];
        $b = $msg[$i+1];

        list($r1,$c1) = findPos($mat,$a);
        list($r2,$c2) = findPos($mat,$b);

        if($r1 == $r2){
            $shift = ($mode=="c") ? 1 : -1;

            $res .= $mat[$r1][($c1+$shift+5)%5];
            $res .= $mat[$r2][($c2+$shift+5)%5];
        }

        elseif($c1 == $c2){
            $shift = ($mode=="c") ? 1 : -1;

            $res .= $mat[($r1+$shift+5)%5][$c1];
            $res .= $mat[($r2+$shift+5)%5][$c2];
        }

        else{
            $res .= $mat[$r1][$c2];
            $res .= $mat[$r2][$c1];
        }
    }

    return $res;
}
   
}
if($erreur=="" && isset($_POST['message'],$_POST['algo'])){
/* ===== ROUTEUR ===== */
if(isset($_POST['message'],$_POST['algo'])){

    $msg=strtolower($_POST['message']);
    $algo=$_POST['algo'];

    if($algo=="cesar"){
        $k=(int)$_POST['cle'];
        $chiffre=cesar($msg,$k);
        $dechiffre=cesar($chiffre,26-$k);
    }

    if($algo=="affine"){
        list($a,$b)=explode(",",$_POST['cle']);
        $chiffre=affine($msg,$a,$b,"c");
        $dechiffre=affine($chiffre,$a,$b,"d");
    }

    if($algo=="vigenere"){
        $k=$_POST['cle'];
        $chiffre=vigenere($msg,$k,"c");
        $dechiffre=vigenere($chiffre,$k,"d");
    }

    if($algo=="autokey"){
        $k=$_POST['cle'];
        $chiffre=autokey($msg,$k,"c");
        $dechiffre=autokey($chiffre,$k,"d");
    }

    if($algo=="playfair"){
        $val=validerMatrice($_POST);

        if($val!==true){
            $erreurMatrice=$val;
        } else {
            $mat=getMatrix($_POST);
            $chiffre=playfair($msg,$mat,"c");
            $dechiffre=playfair($chiffre,$mat,"d");
        }
    }

    if($algo!="playfair"&& empty($_POST['cle'])){
        $erreur="clef obligatoire pour cet algorithme";
    }
}
  }

?>