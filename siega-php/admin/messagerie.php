<?php
require_once __DIR__ . '/../includes/config.php';
$admin = requireAdmin();
$depth = 1;
$pageTitle = 'Messagerie admin';
$db = getDB();

// Envoyer réponse
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['envoyer'])) {
    verifyCsrf();
    $idUser  = (int)$_POST['id_utilisateur'];
    $contenu = trim($_POST['contenu'] ?? '');
    if ($idUser && $contenu) {
        $db->prepare("INSERT INTO messages (id_utilisateur,expediteur,contenu) VALUES (?,?,?)")
           ->execute([$idUser,'admin',$contenu]);
        // Récup email client
        $cl = $db->prepare('SELECT email,prenom,raison_sociale FROM utilisateurs WHERE id_utilisateur=?');
        $cl->execute([$idUser]);
        $client = $cl->fetch();
        if ($client) {
            sendNotification($client['email'],
                'Réponse de ETS SIEGA',
                'Bonjour '.$client['prenom'].',<br><br>L\'équipe ETS SIEGA vous a répondu :<br><br><em>'.htmlspecialchars($contenu).'</em><br><br><a href="#">Consulter votre messagerie</a>'
            );
        }
        logAdmin($admin['id'], 'MESSAGE_ENVOYÉ', "Client #$idUser");
        flash('success','Message envoyé.');
        header("Location: messagerie.php?client=$idUser"); exit;
    }
}

// Marquer comme lu
if (isset($_GET['client'])) {
    $idSel = (int)$_GET['client'];
    $db->prepare("UPDATE messages SET lu=1 WHERE id_utilisateur=? AND expediteur='client'")->execute([$idSel]);
}

// Liste des conversations (1 par client)
$conversations = $db->query(
    "SELECT u.id_utilisateur, u.raison_sociale, u.prenom, u.nom,
            COUNT(CASE WHEN m.expediteur='client' AND m.lu=0 THEN 1 END) AS non_lus,
            MAX(m.date_envoi) AS derniere_activite,
            (SELECT contenu FROM messages m2 WHERE m2.id_utilisateur=u.id_utilisateur ORDER BY m2.date_envoi DESC LIMIT 1) AS dernier_msg
     FROM utilisateurs u
     LEFT JOIN messages m ON m.id_utilisateur=u.id_utilisateur
     WHERE u.role='client'
     GROUP BY u.id_utilisateur
     HAVING derniere_activite IS NOT NULL
     ORDER BY non_lus DESC, derniere_activite DESC"
)->fetchAll();

$idSel   = isset($_GET['client']) ? (int)$_GET['client'] : ($conversations[0]['id_utilisateur'] ?? 0);
$msgsSel = [];
$clientSel = null;

if ($idSel) {
    $cs = $db->prepare('SELECT * FROM utilisateurs WHERE id_utilisateur=?');
    $cs->execute([$idSel]); $clientSel = $cs->fetch();
    $ms = $db->prepare('SELECT * FROM messages WHERE id_utilisateur=? ORDER BY date_envoi ASC');
    $ms->execute([$idSel]); $msgsSel = $ms->fetchAll();
}

include __DIR__ . '/../includes/header.php';
?>
<style>
.admin-nav{display:flex;gap:8px;margin-bottom:22px;flex-wrap:wrap;}
.admin-nav a{font-size:13px;padding:8px 14px;border-radius:var(--radius);border:1px solid var(--creme-bord);color:var(--brun-moyen);transition:background .2s;}
.admin-nav a:hover{background:var(--creme);}
.admin-nav a.active{background:var(--cacao-profond);color:var(--creme);border-color:var(--cacao-profond);}
.msg-layout{display:grid;grid-template-columns:260px 1fr;gap:16px;height:600px;}
.conv-list{border:1px solid var(--creme-bord);border-radius:var(--radius-card);overflow-y:auto;background:var(--blanc);}
.conv-item{padding:14px 16px;border-bottom:1px solid var(--creme-bord);cursor:pointer;transition:background .2s;text-decoration:none;display:block;color:inherit;}
.conv-item:hover{background:var(--creme);}
.conv-item.active{background:var(--creme);border-left:3px solid var(--or-cabosse);}
.conv-name{font-size:13px;font-weight:600;margin-bottom:2px;}
.conv-preview{font-size:11px;color:var(--texte-doux);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:200px;}
.conv-badge{background:#C0392B;color:#fff;border-radius:999px;font-size:10px;font-weight:700;padding:2px 6px;margin-left:4px;}
.chat-panel{display:flex;flex-direction:column;border:1px solid var(--creme-bord);border-radius:var(--radius-card);overflow:hidden;background:var(--blanc);}
.chat-head{padding:14px 18px;border-bottom:1px solid var(--creme-bord);background:var(--creme);}
.chat-head strong{font-size:14px;}
.chat-messages{flex:1;overflow-y:auto;padding:16px;display:flex;flex-direction:column;gap:10px;}
.msg-row{display:flex;flex-direction:column;max-width:75%;}
.msg-row.client{align-self:flex-start;}
.msg-row.admin{align-self:flex-end;align-items:flex-end;}
.msg-bubble{padding:10px 14px;border-radius:12px;font-size:13px;line-height:1.5;}
.msg-row.client .msg-bubble{background:var(--creme);border:1px solid var(--creme-bord);border-bottom-left-radius:3px;}
.msg-row.admin  .msg-bubble{background:var(--cacao-profond);color:var(--creme);border-bottom-right-radius:3px;}
.msg-time{font-size:10px;color:var(--texte-doux);margin-top:3px;padding:0 3px;}
.chat-reply{padding:14px;border-top:1px solid var(--creme-bord);}
.chat-reply textarea{min-height:60px;resize:none;font-size:13px;}
.chat-reply .row{display:flex;justify-content:flex-end;margin-top:8px;}
</style>

<main class="container" style="flex:1;">
  <div class="admin-nav">
    <a href="tableau-bord.php">Tableau de bord</a>
    <a href="commandes.php">Commandes</a>
    <a href="catalogue.php">Catalogue</a>
    <a href="partenaires.php">Partenaires</a>
    <a href="messagerie.php" class="active">Messagerie</a>
  </div>

  <?php showFlash(); ?>
  <h1 style="font-size:24px;margin-bottom:18px;">Messagerie</h1>

  <?php if (empty($conversations)): ?>
    <div class="notice notice-amber">Aucune conversation pour l'instant.</div>
  <?php else: ?>
  <div class="msg-layout">
    <!-- Liste conversations -->
    <div class="conv-list">
      <?php foreach ($conversations as $c): ?>
        <a href="?client=<?= $c['id_utilisateur'] ?>"
           class="conv-item <?= $c['id_utilisateur']==$idSel ? 'active' : '' ?>">
          <div style="display:flex;align-items:center;justify-content:space-between;">
            <div class="conv-name"><?= htmlspecialchars($c['raison_sociale']) ?></div>
            <?php if ($c['non_lus']>0): ?>
              <span class="conv-badge"><?= $c['non_lus'] ?></span>
            <?php endif; ?>
          </div>
          <div class="conv-preview"><?= htmlspecialchars(substr($c['dernier_msg']??'',0,50)) ?></div>
        </a>
      <?php endforeach; ?>
    </div>

    <!-- Panel conversation -->
    <div class="chat-panel">
      <?php if ($clientSel): ?>
        <div class="chat-head">
          <strong><?= htmlspecialchars($clientSel['raison_sociale']) ?></strong>
          <span style="font-size:12px;color:var(--brun-moyen);margin-left:8px;"><?= htmlspecialchars($clientSel['prenom'].' '.$clientSel['nom']) ?> &middot; <?= htmlspecialchars($clientSel['email']) ?></span>
        </div>
        <div class="chat-messages" id="chatBox">
          <?php foreach ($msgsSel as $m): ?>
            <div class="msg-row <?= $m['expediteur'] ?>">
              <div class="msg-bubble"><?= nl2br(htmlspecialchars($m['contenu'])) ?></div>
              <div class="msg-time"><?= date('d/m/Y H:i', strtotime($m['date_envoi'])) ?></div>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="chat-reply">
          <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
            <input type="hidden" name="id_utilisateur" value="<?= $idSel ?>">
            <textarea name="contenu" placeholder="Votre réponse…" required></textarea>
            <div class="row">
              <button type="submit" name="envoyer" class="btn btn-primary btn-sm">Envoyer</button>
            </div>
          </form>
        </div>
      <?php endif; ?>
    </div>
  </div>
  <?php endif; ?>
</main>
<script>
const box = document.getElementById('chatBox');
if (box) box.scrollTop = box.scrollHeight;
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
