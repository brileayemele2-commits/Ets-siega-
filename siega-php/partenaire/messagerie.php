<?php
require_once __DIR__ . '/../includes/config.php';
$user  = requireClient();
$depth = 1;
$pageTitle = 'Messagerie';
$db = getDB();

// Envoyer un message
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $contenu = trim($_POST['contenu'] ?? '');
    if ($contenu) {
        $db->prepare("INSERT INTO messages (id_utilisateur,expediteur,contenu) VALUES (?,?,?)")
           ->execute([$user['id'], 'client', $contenu]);
        // Notif admin
        sendNotification('admin@ets-siega.cm',
            'Nouveau message de ' . $user['raison_sociale'],
            htmlspecialchars($user['raison_sociale']) . ' vous a envoyé un message :<br><br><em>' . htmlspecialchars($contenu) . '</em>'
        );
        flash('success', 'Message envoyé.');
        header('Location: messagerie.php'); exit;
    }
}

// Marquer les messages admin comme lus
$db->prepare("UPDATE messages SET lu=1 WHERE id_utilisateur=? AND expediteur='admin'")->execute([$user['id']]);

// Charger tous les messages
$stmt = $db->prepare("SELECT * FROM messages WHERE id_utilisateur=? ORDER BY date_envoi ASC");
$stmt->execute([$user['id']]);
$messages = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<style>
.chat-wrap{max-width:680px;margin:0 auto;}
.chat-header{margin-bottom:24px;}
.chat-header h1{font-size:22px;margin-bottom:4px;}
.chat-header p{font-size:13px;color:var(--brun-moyen);}
.chat-box{background:var(--blanc);border:1px solid var(--creme-bord);border-radius:var(--radius-card);overflow:hidden;margin-bottom:16px;}
.chat-messages{padding:20px;max-height:460px;overflow-y:auto;display:flex;flex-direction:column;gap:12px;}
.msg-row{display:flex;flex-direction:column;max-width:78%;}
.msg-row.client{align-self:flex-end;align-items:flex-end;}
.msg-row.admin{align-self:flex-start;align-items:flex-start;}
.msg-bubble{padding:11px 15px;border-radius:14px;font-size:14px;line-height:1.55;}
.msg-row.client .msg-bubble{background:var(--cacao-profond);color:var(--creme);border-bottom-right-radius:4px;}
.msg-row.admin  .msg-bubble{background:var(--creme);color:var(--cacao-profond);border-bottom-left-radius:4px;border:1px solid var(--creme-bord);}
.msg-time{font-size:11px;color:var(--texte-doux);margin-top:3px;padding:0 4px;}
.msg-sender{font-size:11px;font-weight:600;color:var(--brun-moyen);margin-bottom:3px;padding:0 4px;}
.chat-input{border-top:1px solid var(--creme-bord);padding:16px;}
.chat-input textarea{border-radius:var(--radius);font-size:14px;min-height:70px;resize:none;}
.chat-input .send-row{display:flex;justify-content:flex-end;margin-top:10px;}
.empty-chat{text-align:center;padding:40px;color:var(--texte-doux);font-size:13px;}
</style>

<main class="container" style="flex:1;">
  <p style="margin-bottom:12px;"><a href="tableau-bord.php" style="font-size:13px;color:var(--brun-moyen);">← Tableau de bord</a></p>

  <div class="chat-wrap">
    <?php showFlash(); ?>
    <div class="chat-header">
      <h1>Messagerie</h1>
      <p>Échangez directement avec l'équipe ETS SIEGA.</p>
    </div>

    <div class="chat-box">
      <div class="chat-messages" id="chatMessages">
        <?php if (empty($messages)): ?>
          <div class="empty-chat">Aucun message pour l'instant.<br>Envoyez votre premier message ci-dessous.</div>
        <?php endif; ?>
        <?php foreach ($messages as $m): ?>
          <div class="msg-row <?= $m['expediteur'] ?>">
            <div class="msg-sender"><?= $m['expediteur'] === 'admin' ? 'ETS SIEGA' : htmlspecialchars($user['raison_sociale']) ?></div>
            <div class="msg-bubble"><?= nl2br(htmlspecialchars($m['contenu'])) ?></div>
            <div class="msg-time"><?= date('d/m/Y à H:i', strtotime($m['date_envoi'])) ?></div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="chat-input">
        <form method="POST" novalidate>
          <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
          <textarea name="contenu" placeholder="Écrivez votre message…" required></textarea>
          <div class="send-row">
            <button type="submit" class="btn btn-primary">Envoyer le message</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</main>
<script>
// Auto-scroll vers le bas
const box = document.getElementById('chatMessages');
if (box) box.scrollTop = box.scrollHeight;
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
