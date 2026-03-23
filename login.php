<?php
require_once 'includes/config.php';
if(isLoggedIn()){header('Location:index.php');exit;}
$error=''; $tab=isset($_POST['tab'])?$_POST['tab']:'login';
if($_SERVER['REQUEST_METHOD']==='POST'){
  if($tab==='login'){
    $email=trim($_POST['email']??'');$pass=$_POST['password']??'';
    if(!$email||!$pass){$error='Remplissez tous les champs.';}
    else{
      $st=getDB()->prepare("SELECT * FROM utilisateurs WHERE email=? AND actif=1");$st->execute([$email]);$u=$st->fetch();
      if($u&&$u['mot_de_passe']===hash('sha256',$pass)){
        $_SESSION['user_id']=$u['id'];$_SESSION['role']=$u['role'];$_SESSION['nom']=$u['prenom'].' '.$u['nom'];$_SESSION['email']=$u['email'];
        redirect(['gerant'=>'dashboard.php','comptable'=>'comptabilite.php','chauffeur'=>'mes_livraisons.php'][$u['role']]??'catalogue.php','Bienvenue '.$u['prenom'].' 👋');
      }else{$error='Email ou mot de passe incorrect.';}
    }
  }else{
    $prenom=trim($_POST['prenom']??'');$nom=trim($_POST['nom']??'');$email=trim($_POST['email']??'');$pass=$_POST['password']??'';$confirm=$_POST['confirm']??'';
    if(!$prenom||!$nom||!$email||!$pass){$error='Champs obligatoires manquants.';}
    elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)){$error='Email invalide.';}
    elseif(strlen($pass)<6){$error='Mot de passe: 6 caractères minimum.';}
    elseif($pass!==$confirm){$error='Les mots de passe ne correspondent pas.';}
    else{
      $pdo=getDB();$st=$pdo->prepare("SELECT id FROM utilisateurs WHERE email=?");$st->execute([$email]);
      if($st->fetch()){$error='Email déjà utilisé.';}
      else{$pdo->prepare("INSERT INTO utilisateurs(nom,prenom,email,mot_de_passe,role,telephone,adresse)VALUES(?,?,?,?,'client',?,?)")->execute([$nom,$prenom,$email,hash('sha256',$pass),trim($_POST['telephone']??''),trim($_POST['adresse']??'')]);redirect('login.php','Compte créé avec succès ! Connectez-vous 🎉');}
    }
  }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0,viewport-fit=cover">
  <meta name="theme-color" content="#0a2e1a">
  <title><?=SITE_NAME?> — Connexion</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <style>
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
    html,body{height:100%;font-family:'DM Sans',sans-serif;-webkit-font-smoothing:antialiased;overflow-x:hidden}

    /* === BACKGROUND === */
    body{
      background:
        radial-gradient(ellipse at 20% 50%, rgba(13,74,42,.9) 0%, transparent 60%),
        radial-gradient(ellipse at 80% 20%, rgba(26,61,16,.8) 0%, transparent 55%),
        radial-gradient(ellipse at 60% 80%, rgba(10,46,26,.95) 0%, transparent 50%),
        linear-gradient(135deg,#030a05 0%,#071a0e 40%,#0a2218 70%,#040d07 100%);
      min-height:100vh;position:relative;
    }

    /* Orbes flottants */
    .orb{position:fixed;border-radius:50%;filter:blur(80px);pointer-events:none;z-index:0;animation:drift 14s ease-in-out infinite;}
    .orb-1{width:520px;height:520px;background:rgba(26,92,56,.30);top:-120px;left:-160px;animation-delay:0s;}
    .orb-2{width:420px;height:420px;background:rgba(201,168,76,.14);top:45%;right:-130px;animation-delay:-5s;}
    .orb-3{width:380px;height:380px;background:rgba(13,74,42,.35);bottom:-90px;left:25%;animation-delay:-9s;}
    .orb-4{width:300px;height:300px;background:rgba(45,122,80,.20);top:15%;left:42%;animation-delay:-3s;}
    @keyframes drift{0%,100%{transform:translate(0,0) scale(1);}33%{transform:translate(35px,-45px) scale(1.06);}66%{transform:translate(-22px,28px) scale(.95);}}

    /* Particules */
    .particles{position:fixed;inset:0;pointer-events:none;z-index:0;overflow:hidden;}
    .particle{position:absolute;border-radius:50%;background:rgba(201,168,76,.55);animation:floatUp linear infinite;}
    @keyframes floatUp{0%{transform:translateY(100vh) scale(0);opacity:0;}10%{opacity:1;}90%{opacity:.35;}100%{transform:translateY(-10vh) scale(1);opacity:0;}}

    /* === LAYOUT === */
    .wrap{position:relative;z-index:1;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px;}
    .container{width:100%;max-width:1020px;display:grid;grid-template-columns:1fr 430px;gap:48px;align-items:center;}

    /* === BRANDING === */
    .brand{color:#fff;padding:20px;}
    .brand-logo{display:flex;align-items:center;gap:16px;margin-bottom:44px;}
    .brand-icon{width:66px;height:66px;background:linear-gradient(135deg,#c9a84c,#e8c96a);border-radius:20px;display:flex;align-items:center;justify-content:center;font-size:29px;box-shadow:0 8px 32px rgba(201,168,76,.38);flex-shrink:0;animation:bob 4s ease-in-out infinite;}
    @keyframes bob{0%,100%{transform:translateY(0);}50%{transform:translateY(-8px);}}
    .brand-name{font-family:'Playfair Display',serif;font-size:26px;font-weight:700;background:linear-gradient(135deg,#fff,#c9a84c);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;}
    .brand-sub{color:rgba(255,255,255,.45);font-size:12px;margin-top:3px;}
    .brand h1{font-family:'Playfair Display',serif;font-size:44px;font-weight:700;line-height:1.15;margin-bottom:18px;}
    .gold{background:linear-gradient(135deg,#c9a84c,#e8c96a);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;}
    .brand-desc{color:rgba(255,255,255,.6);font-size:15px;line-height:1.7;margin-bottom:38px;max-width:380px;}
    .features{display:flex;flex-direction:column;gap:12px;}
    .feat{display:flex;align-items:center;gap:14px;background:rgba(255,255,255,.055);backdrop-filter:blur(12px);border:1px solid rgba(255,255,255,.09);padding:14px 18px;border-radius:15px;transition:all .3s;animation:fadein .5s ease both;}
    .feat:hover{background:rgba(255,255,255,.10);transform:translateX(6px);}
    .feat:nth-child(1){animation-delay:.1s}.feat:nth-child(2){animation-delay:.2s}.feat:nth-child(3){animation-delay:.3s}.feat:nth-child(4){animation-delay:.4s}
    @keyframes fadein{from{opacity:0;transform:translateX(-18px);}to{opacity:1;transform:translateX(0);}}
    .feat-ico{width:42px;height:42px;background:rgba(201,168,76,.18);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:19px;flex-shrink:0;}
    .feat strong{display:block;font-size:14px;color:#fff;margin-bottom:2px;}
    .feat span{font-size:12px;color:rgba(255,255,255,.45);}

    /* === GLASS CARD === */
    .card{
      background:rgba(255,255,255,.07);
      backdrop-filter:blur(28px);-webkit-backdrop-filter:blur(28px);
      border:1px solid rgba(255,255,255,.14);
      border-radius:28px;padding:36px 32px;
      box-shadow:0 32px 80px rgba(0,0,0,.45),inset 0 1px 0 rgba(255,255,255,.13);
      animation:cardin .65s cubic-bezier(.22,1,.36,1) both;
    }
    @keyframes cardin{from{opacity:0;transform:translateY(28px) scale(.97);}to{opacity:1;transform:translateY(0) scale(1);}}

    /* Tabs */
    .tabs{display:flex;background:rgba(0,0,0,.22);border-radius:14px;padding:4px;margin-bottom:26px;gap:4px;}
    .tab{flex:1;padding:10px;border:none;background:transparent;border-radius:11px;font-family:'DM Sans',sans-serif;font-size:13px;font-weight:600;cursor:pointer;color:rgba(255,255,255,.45);transition:all .3s;}
    .tab.active{background:rgba(255,255,255,.14);color:#fff;box-shadow:0 2px 12px rgba(0,0,0,.22);}

    /* Title */
    .ftitle h2{font-family:'Playfair Display',serif;font-size:22px;color:#fff;margin-bottom:4px;}
    .ftitle p{color:rgba(255,255,255,.45);font-size:13px;margin-bottom:22px;}

    /* Alerts */
    .err{background:rgba(192,57,43,.18);border:1px solid rgba(192,57,43,.35);border-radius:12px;padding:11px 15px;color:#ff8a80;font-size:13px;margin-bottom:16px;display:flex;align-items:center;gap:8px;}
    .ok{background:rgba(39,174,96,.18);border:1px solid rgba(39,174,96,.35);border-radius:12px;padding:11px 15px;color:#69f0ae;font-size:13px;margin-bottom:16px;display:flex;align-items:center;gap:8px;}

    /* Form */
    .fg{margin-bottom:15px;}
    .fg label{display:block;margin-bottom:7px;font-size:11px;font-weight:700;color:rgba(255,255,255,.55);text-transform:uppercase;letter-spacing:.8px;}
    .iw{position:relative;}
    .ii{position:absolute;left:14px;top:50%;transform:translateY(-50%);font-size:15px;opacity:.5;pointer-events:none;}
    .gi{width:100%;padding:13px 16px 13px 44px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.11);border-radius:14px;font-family:'DM Sans',sans-serif;font-size:14px;color:#fff;outline:none;transition:all .3s;-webkit-appearance:none;}
    .gi::placeholder{color:rgba(255,255,255,.28);}
    .gi:focus{background:rgba(255,255,255,.12);border-color:rgba(201,168,76,.55);box-shadow:0 0 0 4px rgba(201,168,76,.10);}
    .gi:-webkit-autofill{-webkit-box-shadow:0 0 0 100px rgba(10,34,24,.95) inset;-webkit-text-fill-color:#fff;}
    .eye{position:absolute;right:13px;top:50%;transform:translateY(-50%);background:none;border:none;color:rgba(255,255,255,.45);font-size:16px;cursor:pointer;transition:color .2s;padding:4px;}
    .eye:hover{color:#fff;}
    .fr2{display:grid;grid-template-columns:1fr 1fr;gap:11px;}

    /* Button */
    .sbtn{width:100%;padding:14px;background:linear-gradient(135deg,#1a5c38,#2d7a50);border:none;border-radius:14px;font-family:'DM Sans',sans-serif;font-size:14px;font-weight:700;color:#fff;cursor:pointer;transition:all .3s;box-shadow:0 8px 24px rgba(26,92,56,.38);position:relative;overflow:hidden;margin-top:4px;}
    .sbtn::after{content:'';position:absolute;inset:0;background:linear-gradient(135deg,rgba(255,255,255,.12),transparent);opacity:0;transition:opacity .3s;}
    .sbtn:hover{transform:translateY(-2px);box-shadow:0 14px 34px rgba(26,92,56,.52);}
    .sbtn:hover::after{opacity:1;}
    .sbtn:active{transform:translateY(0);}

    /* Divider */
    .div{display:flex;align-items:center;gap:11px;margin:17px 0;color:rgba(255,255,255,.22);font-size:11px;}
    .div::before,.div::after{content:'';flex:1;height:1px;background:rgba(255,255,255,.09);}

    /* Demo btns */
    .drow{display:flex;gap:8px;}
    .dbtn{flex:1;padding:10px;background:rgba(255,255,255,.055);border:1px solid rgba(255,255,255,.10);border-radius:12px;font-family:'DM Sans',sans-serif;font-size:12px;font-weight:600;color:rgba(255,255,255,.65);cursor:pointer;transition:all .25s;}
    .dbtn:hover{background:rgba(255,255,255,.12);color:#fff;border-color:rgba(255,255,255,.20);}

    /* === MOBILE === */
    @media(max-width:768px){
      .container{grid-template-columns:1fr;gap:0;}
      .brand{padding:28px 8px 12px;text-align:center;}
      .brand-logo{justify-content:center;}
      .brand h1{font-size:28px;}
      .brand-desc{font-size:13px;margin-bottom:20px;margin-inline:auto;}
      .features{grid-template-columns:1fr 1fr;display:grid;}
      .feat{padding:10px 12px;}
      .feat:hover{transform:none;}
      .brand-logo{margin-bottom:20px;}
      .card{border-radius:22px;padding:24px 18px;}
      .fr2{grid-template-columns:1fr;}
    }
    @media(max-width:420px){
      .features{grid-template-columns:1fr;}
      .brand h1{font-size:24px;}
    }
  </style>
</head>
<body>

<div class="orb orb-1"></div>
<div class="orb orb-2"></div>
<div class="orb orb-3"></div>
<div class="orb orb-4"></div>
<div class="particles" id="ptcl"></div>

<div class="wrap">
  <div class="container">

    <!-- BRANDING -->
    <div class="brand">
      <div class="brand-logo">
        <div class="brand-icon">🍾</div>
        <div>
          <div class="brand-name"><?=SITE_NAME?></div>
          <div class="brand-sub">Livraison à domicile</div>
        </div>
      </div>
      <h1>Vos boissons<br><span class="gold">livrées chez vous</span><br>en un clic</h1>
      <p class="brand-desc">Commandez par casier ou demi-casier, payez en Orange Money ou en espèces. Simple, rapide, fiable.</p>
      <div class="features">
        <div class="feat"><div class="feat-ico">📦</div><div><strong>Casier & Demi-casier</strong><span>Choisissez la quantité voulue</span></div></div>
        <div class="feat"><div class="feat-ico">📱</div><div><strong>Orange Money & Espèces</strong><span>Paiement flexible</span></div></div>
        <div class="feat"><div class="feat-ico">🚗</div><div><strong>Suivi en temps réel</strong><span>Où est votre livraison</span></div></div>
        <div class="feat"><div class="feat-ico">💬</div><div><strong>Support intégré</strong><span>Messagerie avec le gérant</span></div></div>
      </div>
    </div>

    <!-- GLASS CARD -->
    <div class="card">
      <?php if($error):?><div class="err">❌ <?=htmlspecialchars($error)?></div><?php endif;?>
      <?php if(isset($_SESSION['flash'])){$f=$_SESSION['flash'];unset($_SESSION['flash']);echo '<div class="ok">✅ '.htmlspecialchars($f['msg']).'</div>';}?>

      <div class="tabs">
        <button class="tab <?=$tab==='login'?'active':''?>" onclick="sw('login')">Se connecter</button>
        <button class="tab <?=$tab==='register'?'active':''?>" onclick="sw('register')">S'inscrire</button>
      </div>

      <!-- LOGIN -->
      <div id="fL" style="display:<?=$tab==='login'?'block':'none'?>">
        <div class="ftitle"><h2>Bon retour 👋</h2><p>Connectez-vous à votre espace</p></div>
        <form method="POST">
          <input type="hidden" name="tab" value="login">
          <div class="fg"><label>Adresse email</label><div class="iw"><span class="ii">📧</span><input type="email" name="email" class="gi" value="<?=htmlspecialchars($_POST['email']??'')?>" placeholder="votre@email.com" required autocomplete="email" autofocus></div></div>
          <div class="fg"><label>Mot de passe</label><div class="iw"><span class="ii">🔒</span><input type="password" id="pwd" name="password" class="gi" placeholder="••••••••" required autocomplete="current-password"><button type="button" class="eye" onclick="document.getElementById('pwd').type=document.getElementById('pwd').type==='password'?'text':'password'">👁️</button></div></div>
          <button type="submit" class="sbtn">🚀 Se connecter</button>
        </form>
        <div class="div">comptes de démonstration</div>
        <div class="drow">
          <button onclick="fill('mbaindigssemdieudonne@gmail.com','inconnue')" class="dbtn">👔 Gérant</button>
          <button onclick="fill('dieudonne@gmail.com','123456')" class="dbtn">📊 Comptable</button>
        </div>
      </div>

      <!-- REGISTER -->
      <div id="fR" style="display:<?=$tab==='register'?'block':'none'?>">
        <div class="ftitle"><h2>Créer un compte</h2><p>Rejoignez <?=SITE_NAME?> gratuitement</p></div>
        <form method="POST">
          <input type="hidden" name="tab" value="register">
          <div class="fr2">
            <div class="fg"><label>Prénom *</label><div class="iw"><span class="ii">👤</span><input type="text" name="prenom" class="gi" value="<?=htmlspecialchars($_POST['prenom']??'')?>" placeholder="Jean" required autocomplete="given-name"></div></div>
            <div class="fg"><label>Nom *</label><div class="iw"><span class="ii">👤</span><input type="text" name="nom" class="gi" value="<?=htmlspecialchars($_POST['nom']??'')?>" placeholder="Dupont" required autocomplete="family-name"></div></div>
          </div>
          <div class="fg"><label>Email *</label><div class="iw"><span class="ii">📧</span><input type="email" name="email" class="gi" value="<?=htmlspecialchars($_POST['email']??'')?>" placeholder="votre@email.com" required autocomplete="email"></div></div>
          <div class="fr2">
            <div class="fg"><label>Mot de passe *</label><div class="iw"><span class="ii">🔒</span><input type="password" name="password" class="gi" placeholder="Min. 6 car." required autocomplete="new-password"></div></div>
            <div class="fg"><label>Confirmer *</label><div class="iw"><span class="ii">🔒</span><input type="password" name="confirm" class="gi" placeholder="Répéter" required autocomplete="new-password"></div></div>
          </div>
          <div class="fr2">
            <div class="fg"><label>Téléphone</label><div class="iw"><span class="ii">📞</span><input type="tel" name="telephone" class="gi" value="<?=htmlspecialchars($_POST['telephone']??'')?>" placeholder="+235 XX XX XX XX" autocomplete="tel"></div></div>
            <div class="fg"><label>Adresse</label><div class="iw"><span class="ii">📍</span><input type="text" name="adresse" class="gi" value="<?=htmlspecialchars($_POST['adresse']??'')?>" placeholder="Votre quartier"></div></div>
          </div>
          <button type="submit" class="sbtn">✅ Créer mon compte</button>
        </form>
      </div>
    </div>

  </div>
</div>

<script>
function sw(t){
  document.getElementById('fL').style.display=t==='login'?'block':'none';
  document.getElementById('fR').style.display=t==='register'?'block':'none';
  document.querySelectorAll('.tab').forEach((b,i)=>b.classList.toggle('active',i===(t==='login'?0:1)));
}
function fill(e,p){document.querySelector('[name=email]').value=e;document.getElementById('pwd').value=p;}

// Génération particules
(function(){
  const c=document.getElementById('ptcl');
  const n=window.innerWidth<600?14:28;
  for(let i=0;i<n;i++){
    const el=document.createElement('div');
    el.className='particle';
    const s=Math.random()*4+2;
    el.style.cssText=`width:${s}px;height:${s}px;left:${Math.random()*100}%;animation-duration:${Math.random()*14+9}s;animation-delay:${Math.random()*-18}s;opacity:${Math.random()*.5+.2};`;
    c.appendChild(el);
  }
})();
</script>
</body>
</html>
