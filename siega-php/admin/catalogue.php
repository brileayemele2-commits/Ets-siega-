<?php
require_once __DIR__ . '/../includes/config.php';
requireAdmin();
$depth = 1;
$pageTitle = 'Catalogue admin';

$db     = getDB();
$flash  = '';
$errors = [];

// ── Ajoute les colonnes si elles n'existent pas ──────────────
try { $db->exec("ALTER TABLE produits ADD COLUMN filiere VARCHAR(20) NOT NULL DEFAULT 'Cacao' AFTER id_produit"); } catch (PDOException $e) {}
try { $db->exec("ALTER TABLE produits ADD COLUMN photo VARCHAR(255) DEFAULT NULL AFTER specifications"); } catch (PDOException $e) {}

// ── Dossier uploads : DANS le dossier siega-ajour/ ───────────
// __DIR__ = .../siega-ajour/admin
// On remonte d'UN niveau pour arriver dans siega-ajour/
$uploadDir = __DIR__ . '/../uploads/produits/';
$uploadUrl = '../uploads/produits/';

if (!is_dir($uploadDir)) {
    @mkdir($uploadDir, 0755, true);
}

// ── Action : supprimer ────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['supprimer'])) {
    verifyCsrf();
    $id = (int)($_POST['id_produit'] ?? 0);
    $linked = $db->prepare('SELECT COUNT(*) FROM lignes_commande WHERE id_produit = ?');
    $linked->execute([$id]);
    if ($linked->fetchColumn() > 0) {
        $errors[] = 'Impossible de supprimer : ce produit est lié à des commandes existantes.';
    } else {
        $row = $db->prepare('SELECT photo FROM produits WHERE id_produit = ?');
        $row->execute([$id]);
        $old = $row->fetchColumn();
        if ($old) {
            $oldPath = __DIR__ . '/../' . $old;
            if (file_exists($oldPath)) unlink($oldPath);
        }
        $db->prepare('DELETE FROM produits WHERE id_produit = ?')->execute([$id]);
        $flash = 'Produit supprimé.';
    }
}

// ── Action : sauvegarder ─────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sauvegarder'])) {
    verifyCsrf();
    $id      = (int)($_POST['id_produit']    ?? 0);
    $filiere = trim($_POST['filiere']        ?? '');
    $code    = trim($_POST['code_grade']     ?? '');
    $nom     = trim($_POST['nom_variete']    ?? '');
    $desc    = trim($_POST['description']    ?? '');
    $specs   = trim($_POST['specifications'] ?? '');

    if (!$filiere) $errors[] = 'La filière est obligatoire.';
    if (!$code)    $errors[] = 'Le code grade est obligatoire.';
    if (!$nom)     $errors[] = 'Le nom est obligatoire.';

    // Gestion upload photo
    $photoPath = $_POST['photo_actuelle'] ?? null;

    if (!empty($_FILES['photo']['name'])) {
        $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, ['jpg','jpeg','png','webp'])) {
            $errors[] = 'Format image invalide (JPG, PNG, WEBP).';
        } elseif ($_FILES['photo']['size'] > 3 * 1024 * 1024) {
            $errors[] = 'Image trop lourde (max 3 Mo).';
        } elseif ($_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Erreur upload code : ' . $_FILES['photo']['error'];
        } else {
            // Crée le dossier si nécessaire
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $newName = 'produit_' . time() . '_' . rand(100, 999) . '.' . $ext;
            $dest    = $uploadDir . $newName;

            if (move_uploaded_file($_FILES['photo']['tmp_name'], $dest)) {
                // Supprime l'ancienne photo
                if ($photoPath) {
                    $oldPath = __DIR__ . '/../' . $photoPath;
                    if (file_exists($oldPath)) unlink($oldPath);
                }
                $photoPath = 'uploads/produits/' . $newName;
            } else {
                $errors[] = 'Impossible de déplacer le fichier. Vérifiez les permissions du dossier uploads/.';
            }
        }
    }

    if (empty($errors)) {
        // Vérifie que le code_grade n'est pas déjà utilisé par un AUTRE produit
        $chk = $db->prepare('SELECT id_produit FROM produits WHERE code_grade = ? AND id_produit != ?');
        $chk->execute([$code, $id ?: 0]);
        if ($chk->fetch()) {
            $errors[] = 'Ce code grade "' . htmlspecialchars($code) . '" est déjà utilisé par un autre produit. Choisissez un code différent.';
        }
    }

    if (empty($errors)) {
        if ($id) {
            // Modification d'un produit existant
            $db->prepare('UPDATE produits SET filiere=?,code_grade=?,nom_variete=?,description=?,specifications=?,photo=? WHERE id_produit=?')
               ->execute([$filiere, $code, $nom, $desc, $specs, $photoPath, $id]);
            $flash = 'Produit mis à jour.';
        } else {
            // Nouveau produit
            $db->prepare('INSERT INTO produits (filiere,code_grade,nom_variete,description,specifications,photo) VALUES (?,?,?,?,?,?)')
               ->execute([$filiere, $code, $nom, $desc, $specs, $photoPath]);
            $flash = 'Nouveau produit ajouté.';
        }
    }
}

$produits = $db->query('SELECT * FROM produits ORDER BY filiere, id_produit')->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<style>
.admin-nav{display:flex;gap:8px;margin-bottom:22px;flex-wrap:wrap;}
.admin-nav a{font-size:13px;padding:8px 14px;border-radius:var(--radius);border:1px solid var(--creme-bord);color:var(--brun-moyen);transition:background .2s;}
.admin-nav a:hover{background:var(--creme);}
.admin-nav a.active{background:var(--cacao-profond);color:var(--creme);border-color:var(--cacao-profond);}
.head-bar{display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;flex-wrap:wrap;gap:12px;}
table{width:100%;border-collapse:collapse;font-size:13px;}
th{text-align:left;padding:8px 12px;font-weight:500;color:var(--texte-doux);border-bottom:1px solid var(--creme-bord);}
td{padding:10px 12px;border-bottom:1px solid var(--creme-bord);vertical-align:middle;}
tr:last-child td{border-bottom:none;}
.prod-photo{width:52px;height:52px;border-radius:var(--radius);object-fit:cover;border:1px solid var(--creme-bord);}
.prod-photo-placeholder{width:52px;height:52px;border-radius:var(--radius);background:var(--creme);border:1px dashed var(--creme-bord);display:flex;align-items:center;justify-content:center;font-size:22px;}
.row-actions{display:flex;gap:6px;}
.icon-btn{font-size:12px;padding:5px 10px;border-radius:var(--radius);border:1px solid var(--creme-bord);background:var(--blanc);cursor:pointer;color:var(--brun-moyen);}
.icon-btn:hover{background:var(--creme);}
.icon-btn.danger{border-color:#C0392B;color:#C0392B;}
.icon-btn.danger:hover{background:#FDECEA;}
.badge-cacao{background:#F5E6D3;color:#6B4226;font-size:11px;padding:3px 9px;border-radius:999px;white-space:nowrap;}
.badge-cafe{background:#E8D5C4;color:#4A2C17;font-size:11px;padding:3px 9px;border-radius:999px;white-space:nowrap;}
/* Modale */
.modal-bg{display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:1000;align-items:center;justify-content:center;}
.modal-bg.open{display:flex;}
.modal{background:var(--blanc);border-radius:var(--radius-card);width:520px;max-width:95vw;max-height:90vh;overflow-y:auto;box-shadow:0 20px 60px rgba(0,0,0,.25);}
.modal-head{display:flex;align-items:center;justify-content:space-between;padding:18px 20px;border-bottom:1px solid var(--creme-bord);}
.modal-head h2{font-size:17px;}
.modal-close{background:none;border:none;font-size:22px;cursor:pointer;color:var(--texte-doux);line-height:1;}
.modal-close:hover{color:var(--cacao-profond);}
.modal-body{padding:20px;}
.photo-preview{width:100%;height:160px;border-radius:var(--radius);object-fit:cover;border:1px solid var(--creme-bord);display:block;margin-bottom:10px;cursor:pointer;}
.photo-placeholder{width:100%;height:160px;border-radius:var(--radius);background:var(--creme);border:2px dashed var(--creme-bord);display:flex;align-items:center;justify-content:center;flex-direction:column;gap:8px;color:var(--texte-doux);font-size:13px;margin-bottom:10px;cursor:pointer;}
.photo-placeholder span{font-size:32px;}
input[type="file"]{padding:6px;}
</style>

<main class="container" style="flex:1;">
  <div class="admin-nav">
    <a href="tableau-bord.php">Tableau de bord</a>
    <a href="commandes.php">Commandes</a>
    <a href="catalogue.php">Catalogue</a>
    <a href="partenaires.php">Partenaires</a>
    <a href="messagerie.php">Messagerie</a>
    <a href="devis-messages.php">Devis &amp; messages</a>
    <a href="logs.php">Logs</a>
  </div>

  <?php if ($flash): ?>
    <div class="notice notice-green"> <?= htmlspecialchars($flash) ?></div>
  <?php endif; ?>
  <?php if (!empty($errors)): ?>
    <div class="notice notice-red">
      <div><?php foreach ($errors as $e): ?><div> <?= htmlspecialchars($e) ?></div><?php endforeach; ?></div>
    </div>
  <?php endif; ?>

  <!-- Info si dossier uploads non accessible -->
  <?php if (!is_writable($uploadDir) && is_dir($uploadDir)): ?>
    <div class="notice notice-amber">
       Le dossier <code>uploads/produits/</code> n'est pas accessible en écriture.
      Faites un clic droit sur ce dossier dans votre explorateur et donnez les permissions en écriture.
    </div>
  <?php endif; ?>

  <div class="head-bar">
    <div>
      <h1 style="font-size:24px;margin-bottom:2px;">Gestion du catalogue</h1>
      <p style="font-size:14px;color:var(--brun-moyen);">Ajouter, modifier ou supprimer les produits (cacao et café).</p>
    </div>
    <button class="btn btn-primary" onclick="ouvrirAjout()">+ Ajouter un produit</button>
  </div>

  <div class="card">
    <table>
      <thead>
        <tr>
          <th style="width:64px;">Photo</th>
          <th>Produit</th>
          <th>Filière</th>
          <th>Catégorie</th>
          <th>Description</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($produits)): ?>
          <tr><td colspan="6" style="text-align:center;color:var(--texte-doux);padding:24px;">Aucun produit. Cliquez sur "+ Ajouter un produit".</td></tr>
        <?php endif; ?>
        <?php foreach ($produits as $p): ?>
        <tr>
          <td>
            <?php if (!empty($p['photo'])): ?>
              <img src="../<?= htmlspecialchars($p['photo']) ?>" class="prod-photo" alt=""
                   onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
              <div class="prod-photo-placeholder" style="display:none;"><?= ($p['filiere'] ?? '') === 'Café' ? '' : '' ?></div>
            <?php else: ?>
              <div class="prod-photo-placeholder"><?= ($p['filiere'] ?? '') === 'Café' ? '' : '' ?></div>
            <?php endif; ?>
          </td>
          <td><strong><?= htmlspecialchars($p['nom_variete']) ?></strong></td>
          <td>
            <span class="<?= ($p['filiere'] ?? '') === 'Café' ? 'badge-cafe' : 'badge-cacao' ?>">
              <?= ($p['filiere'] ?? '') === 'Café' ? '' : '' ?> <?= htmlspecialchars($p['filiere'] ?? 'Cacao') ?>
            </span>
          </td>
          <td style="font-size:12px;"><?= htmlspecialchars($p['code_grade']) ?></td>
          <td style="font-size:12px;color:var(--texte-doux);max-width:200px;"><?= htmlspecialchars($p['description']) ?></td>
          <td>
            <div class="row-actions">
              <button class="icon-btn" onclick='ouvrirModif(<?= htmlspecialchars(json_encode($p), ENT_QUOTES) ?>)'>Modifier</button>
              <form method="POST" style="display:inline;" onsubmit="return confirm('Supprimer ce produit ?')">
                <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                <input type="hidden" name="id_produit" value="<?= $p['id_produit'] ?>">
                <button type="submit" name="supprimer" class="icon-btn danger">Supprimer</button>
              </form>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</main>

<!-- ═══════════ MODALE ═══════════ -->
<div class="modal-bg" id="modal">
  <div class="modal">
    <div class="modal-head">
      <h2 id="modalTitre">Ajouter un produit</h2>
      <button class="modal-close" onclick="fermerModal()">×</button>
    </div>
    <div class="modal-body">
      <form method="POST" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="csrf_token"     value="<?= csrfToken() ?>">
        <input type="hidden" name="id_produit"     id="f_id">
        <input type="hidden" name="photo_actuelle" id="f_photo_actuelle">

        <!-- Zone preview photo -->
        <div class="photo-placeholder" id="photoPlaceholder" onclick="document.getElementById('f_photo').click()">
          <span></span>
          <div>Cliquer pour ajouter une photo</div>
          <div style="font-size:11px;">JPG, PNG, WEBP · max 3 Mo</div>
        </div>
        <img id="photoPreview" class="photo-preview" src="" alt="" style="display:none;"
             onclick="document.getElementById('f_photo').click()" title="Cliquer pour changer la photo">

        <div class="field">
          <label class="field-label" for="f_photo">Fichier image</label>
          <input type="file" id="f_photo" name="photo" accept="image/jpeg,image/png,image/webp"
                 onchange="previewPhoto(this)">
        </div>

        <div class="form-row">
          <div class="field">
            <label class="field-label" for="f_filiere">Filière *</label>
            <select id="f_filiere" name="filiere">
              <option value="Cacao"> Cacao</option>
              <option value="Café"> Café</option>
            </select>
          </div>
          <div class="field">
            <label class="field-label" for="f_code">Code grade *</label>
            <input type="text" id="f_code" name="code_grade" placeholder="ex : grade1, bio, arabica">
          </div>
        </div>

        <div class="field">
          <label class="field-label" for="f_nom">Nom du produit *</label>
          <input type="text" id="f_nom" name="nom_variete" placeholder="ex : Cacao Premium Grade 1">
        </div>

        <div class="field">
          <label class="field-label" for="f_desc">Description</label>
          <textarea id="f_desc" name="description" placeholder="Description courte visible sur le catalogue…"></textarea>
        </div>

        <div class="field">
          <label class="field-label" for="f_specs">Spécifications techniques</label>
          <textarea id="f_specs" name="specifications" style="min-height:70px;"
                    placeholder="ex : Humidité : ≤ 7,5 % | Fèves défectueuses : ≤ 3%"></textarea>
        </div>

        <button type="submit" name="sauvegarder" class="btn btn-primary btn-block" id="btnSave">
           Ajouter le produit
        </button>
      </form>
    </div>
  </div>
</div>

<script>
const modal = document.getElementById('modal');

function ouvrirAjout() {
  document.getElementById('modalTitre').textContent  = 'Ajouter un produit';
  document.getElementById('btnSave').textContent     = ' Ajouter le produit';
  document.getElementById('f_id').value             = '';
  document.getElementById('f_photo_actuelle').value = '';
  document.getElementById('f_filiere').value        = 'Cacao';
  document.getElementById('f_code').value           = '';
  document.getElementById('f_nom').value            = '';
  document.getElementById('f_desc').value           = '';
  document.getElementById('f_specs').value          = '';
  document.getElementById('f_photo').value          = '';
  resetPreview();
  modal.classList.add('open');
}

function ouvrirModif(p) {
  document.getElementById('modalTitre').textContent  = 'Modifier le produit';
  document.getElementById('btnSave').textContent     = ' Enregistrer les modifications';
  document.getElementById('f_id').value             = p.id_produit;
  document.getElementById('f_photo_actuelle').value = p.photo || '';
  document.getElementById('f_filiere').value        = p.filiere || 'Cacao';
  document.getElementById('f_code').value           = p.code_grade;
  document.getElementById('f_nom').value            = p.nom_variete;
  document.getElementById('f_desc').value           = p.description;
  document.getElementById('f_specs').value          = p.specifications;
  document.getElementById('f_photo').value          = '';
  if (p.photo) {
    showPreview('../uploads/produits/' + p.photo.split('/').pop());
  } else {
    resetPreview();
  }
  modal.classList.add('open');
}

function fermerModal() { modal.classList.remove('open'); }
modal.addEventListener('click', e => { if (e.target === modal) fermerModal(); });
document.addEventListener('keydown', e => { if (e.key === 'Escape') fermerModal(); });

function previewPhoto(input) {
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = e => showPreview(e.target.result);
    reader.readAsDataURL(input.files[0]);
  }
}

function showPreview(src) {
  document.getElementById('photoPreview').src          = src;
  document.getElementById('photoPreview').style.display = 'block';
  document.getElementById('photoPlaceholder').style.display = 'none';
}

function resetPreview() {
  document.getElementById('photoPreview').style.display    = 'none';
  document.getElementById('photoPlaceholder').style.display = 'flex';
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
