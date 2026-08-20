<?php
$eleves = $eleves ?? [];
$classes = $classes ?? [];
$totalEleves = $totalEleves ?? count($eleves);
$utilisateur = $utilisateur ?? [];
$currentPage = $currentPage ?? 1;
$totalPages = $totalPages ?? 1;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Élèves & inscriptions</title>

<style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:Arial, sans-serif;background:#f7f9f8;color:#18352e;font-size:12px}
        button,input,select{font-family:inherit}

        .header{height:60px;background:#fff;border-bottom:1px solid #e5ebe8;
        display:flex;justify-content:space-between;align-items:center;padding:0 32px}
        .logo{font-size:12px;font-weight:bold;letter-spacing:1.5px;color:#82918c}
        .header-right,.profil,.annee{display:flex;align-items:center;gap:12px}
        .annee{border:1px solid #e1e8e5;border-radius:20px;padding:9px 14px}
        .point{width:7px;height:7px;background:#087455;border-radius:50%}
        .notif,.avatar{width:36px;height:36px;border:1px solid #e1e8e5;border-radius:10px;background:white}
        .avatar{background:#e8f0ed;color:#176c54;display:flex;align-items:center;justify-content:center;font-weight:bold}
        .profil-info strong,.profil-info span{display:block}
        .profil-info strong{font-size:11px}.profil-info span{font-size:9px;color:#9aa7a3}

        .container{padding:38px 43px}
        .entete{display:flex;justify-content:space-between;align-items:end;margin-bottom:34px}
        .surtitre{font-size:10px;font-weight:bold;letter-spacing:1.3px;color:#087455;margin-bottom:8px}
        h1{font-size:30px;margin-bottom:10px;color:#102f28}
        .description{color:#71807b}
        .btn{background:#076b50;color:white;border:0;border-radius:10px;padding:13px 18px;font-weight:bold;cursor:pointer}

        .actions{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:16px}
        .action{height:64px;background:white;border:1px solid #e3e9e7;border-radius:12px;
        display:flex;align-items:center;padding:10px;cursor:pointer}
        .icon{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;margin-right:10px}
        .vert{background:#edf8f3;color:#087455}.violet{background:#f2edfb;color:#8260bd}
        .bleu{background:#edf5fc;color:#4284be}.jaune{background:#fff8e9;color:#bc8a27}
        .action div:nth-child(2){flex:1}.action b{display:block;margin-bottom:5px}.action small{color:#a0aaa6}
        .arrow{color:#9ca9a5;font-size:17px}

        .filtres{background:white;border:1px solid #e3e9e7;border-radius:12px;padding:11px;
        display:flex;gap:8px;margin-bottom:16px;align-items:center}
        .search{height:40px;flex:1;border:1px solid #d9e2df;border-radius:9px;padding:0 12px;outline:0}
        select{height:40px;border:1px solid #d9e2df;border-radius:9px;padding:0 10px;background:white}
        .nombre{padding:12px 5px;white-space:nowrap;color:#52625c}

        .table{background:white;border:1px solid #e1e8e5;border-radius:12px;overflow:hidden}
        table{width:100%;border-collapse:collapse}
        th{height:43px;text-align:left;padding:0 14px;background:#fafcfc;
        font-size:9px;color:#82918c;border-bottom:1px solid #dfe7e4;letter-spacing:0.5px}
        td{height:59px;padding:0 14px;border-bottom:1px solid #e5ebe9;color:#53645e}
        .eleve{display:flex;align-items:center;gap:10px}
        .mini{width:38px;height:38px;border-radius:10px;background:#eef5f2;
        display:flex;align-items:center;justify-content:center;color:#387263;font-weight:bold;font-size:11px}
        .eleve strong,.resp strong,.classe strong{display:block;color:#30473f;margin-bottom:4px}
        .eleve small,.resp small,.classe small{color:#9aa7a3}
        .badge{display:inline-flex;align-items:center;gap:5px;padding:6px 12px;border-radius:20px;font-size:10px;font-weight:600}
        .badge.inscrit{background:#ebf8f1;color:#24815e}
        .badge.attente{background:#fff8e8;color:#bc841b}
        .badge.non{background:#fff0ee;color:#c45143}
        .voir{border:1px solid #e0e8e5;background:white;border-radius:9px;padding:8px 10px;cursor:pointer;color:#71807b}
        .voir:hover{background:#f0f5f3;color:#076b50}
        
        .footer{height:49px;padding:0 14px;display:flex;justify-content:space-between;align-items:center;color:#82918c}
        .pagination{display:flex;align-items:center;gap:6px}
        .page,.page-nav{display:inline-flex;align-items:center;justify-content:center;min-width:32px;height:32px;padding:0 8px;border-radius:8px;text-decoration:none;font-size:12px;font-weight:bold;color:#52625c;background:white;border:1px solid #e1e8e5;cursor:pointer;transition:all 0.2s}
        .page.active{background:#076b50;color:white;border-color:#076b50}
        .page:hover:not(.active),.page-nav:hover{background:#edf5f2;color:#076b50}

        @media(max-width:900px){
        .actions{grid-template-columns:repeat(2,1fr)}
        .container{padding:25px}
        .table{overflow:auto}table{min-width:950px}
        }
        @media(max-width:600px){
        .header{padding:0 15px}.profil-info{display:none}
        .entete{display:block}.btn{margin-top:20px}
        .actions{grid-template-columns:1fr}.filtres{flex-wrap:wrap}
        .search{flex-basis:100%}
        }
        .btn-filtrer{background:#076b50;color:white;border:0;border-radius:9px;padding:0 16px;height:40px;font-weight:bold;cursor:pointer}
        .btn-filtrer:hover{background:#05533e}
</style>
</head>

<body>

<header class="header">
    <div class="logo">ÉCOLE PRIMAIRE AL AMAL</div>
   <div class="header-right">
    <div class="annee">
        <span class="point"></span>
        2026-2027
    </div>

    <button class="notif">♧</button>

    <div class="profil">

        <div class="avatar">
            <?=  $utilisateur
                ? htmlspecialchars($utilisateur->getInitiales())
                : '??'
            ?>
        </div>

        <div class="profil-info">
            <strong>
                <?= $utilisateur
                    ? htmlspecialchars($utilisateur->getNomComplet())
                    : 'Utilisateur'
                ?>
            </strong>

            <span>
                <?= $utilisateur && $utilisateur->getRole()
                    ? htmlspecialchars($utilisateur->getRole()->getNomRole())
                    : 'Aucun rôle'
                ?>
            </span>
        </div>

    </div>
</div>
</header>

<main class="container">

    <div class="entete">
        <div>
            <div class="surtitre">SCOLARITÉ</div>
            <h1>Élèves & inscriptions</h1>
            <p class="description">
                Gérez le dossier de l'élève de son admission jusqu'à sa sortie de l'établissement.
            </p>
        </div>
        <a href="http://localhost:8000/formulaire" class="btn" style="text-decoration: none;">
            ＋ Inscrire un élève
        </a>
    </div>

    <div class="actions">

        <div class="action">
            <div class="icon vert">♧</div>
            <div><b>Inscription</b><small>Créer un nouveau dossier</small></div>
            <span class="arrow">→</span>
        </div>

        <div class="action">
            <div class="icon violet">▣</div>
            <div><b>Réinscription</b><small>Passage à la nouvelle année</small></div>
            <span class="arrow">→</span>
        </div>

        <div class="action">
            <div class="icon bleu">↓</div>
            <div><b>Transfert entrant</b><small>Élève venant d'une autre école</small></div>
            <span class="arrow">→</span>
        </div>

        <div class="action">
            <div class="icon jaune">↑</div>
            <div><b>Transfert sortant</b><small>Archiver un départ</small></div>
            <span class="arrow">→</span>
        </div>

    </div>

    <form method="GET" action="/" class="filtres">
        <input class="search" id="search" name="search"
               value="<?= htmlspecialchars($searchQuery ?? '') ?>"
               placeholder="⌕  Nom, matricule ou responsable..."
               >

        <select id="classe" name="classe" >
            <option value="">Toutes les classes</option>
            <?php foreach($classes as $classe): ?>
            <option value="<?= htmlspecialchars($classe->getNomClasse()) ?>" <?= (($selectedClasse ?? '') === $classe->getNomClasse()) ? 'selected' : '' ?>>
                <?= htmlspecialchars($classe->getNomClasse()) ?>
            </option>
            <?php endforeach; ?>
        </select>

        <select id="statut" name="statut" >
            <option value="">Tous les statuts</option>
            <option value="Inscrit" <?= (($selectedStatut ?? '') === 'Inscrit') ? 'selected' : '' ?>>Inscrit</option>
            <option value="Non affecté" <?= (($selectedStatut ?? '') === 'Non affecté') ? 'selected' : '' ?>>Non affecté</option>
            <option value="En attente" <?= (($selectedStatut ?? '') === 'En attente') ? 'selected' : '' ?>>En attente</option>
        </select>

        <button type="submit" class="btn-filtrer">Filtrer</button>

        <span class="nombre">
            <b id="total"><?= htmlspecialchars((string)$totalEleves) ?></b> élève(s)
        </span>
    </form>

    <div class="table">

        <table>
            <thead>
                <tr>
                    <th>ÉLÈVE</th>
                    <th>MATRICULE</th>
                    <th>CLASSE</th>
                    <th>ÉTABLISSEMENT</th>
                    <th>RESPONSABLE</th>
                    <th>STATUT</th>
                    <th></th>
                </tr>
            </thead>

            <tbody id="liste">
                <?php if (empty($eleves)): ?>
                    <tr>
                        <td colspan="7" style="text-align:center; padding:30px; color:#9aa7a3;">
                            Aucune inscription trouvée.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($eleves as $ins): 
                        $eleve  = $ins->getEleve();
                        $classe = $ins->getClasse();
                        $tuteur = $eleve?->getTuteur();
                        $statut = $ins->getStatut();
                    ?>
                    <tr>
                        <td>
                            <div class="eleve">
                                <div class="mini"><?= htmlspecialchars($eleve?->getInitiales() ?? '') ?></div>

                                <div>
                                    <strong><?= htmlspecialchars($eleve?->getNomComplet() ?? '') ?></strong>
                                    <small>Né(e) le <?= htmlspecialchars($eleve?->getDateNaissanceFormattee() ?? '') ?></small>
                                </div>
                            </div>
                        </td>
                        <td><?= htmlspecialchars($eleve?->getMatricule() ?? '') ?></td>
                        <td>
                            <div class="classe">
                                <strong><?= htmlspecialchars($classe?->getNomClasse() ?? 'Non affecté') ?></strong>
                                <small><?= htmlspecialchars($classe?->getNiveau() ?? '') ?></small>
                            </div>
                        </td>
                        <td><?= htmlspecialchars($classe?->getEtablissement()?->getNom() ?? 'Primaire Al Amal') ?></td>
                        <td>
                            <div class="resp">
                                <strong><?= htmlspecialchars($tuteur?->getNomComplet() ?? '') ?></strong>
                                <small><?= htmlspecialchars($tuteur?->gettelephone() ?? '') ?></small>
                            </div>
                        </td>
                        <td>
                            <span class="badge <?= htmlspecialchars($statut->cssClass()) ?>">
                                • <?= htmlspecialchars($statut->value) ?>
                            </span>
                        </td>
                        <td>
                            <button class="voir" title="Consulter le dossier">◉</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <?php
            $params = [];
            if (!empty($selectedClasse)) $params['classe'] = $selectedClasse;
            if (!empty($selectedStatut)) $params['statut'] = $selectedStatut;
            if (!empty($searchQuery)) $params['search'] = $searchQuery;
            $buildPageUrl = function(int $p) use ($params): string {
                $pParams = $params;
                $pParams['page'] = $p;
                return '?' . http_build_query($pParams);
            };
        ?>

        <div class="footer">
            <span>Dossiers synchronisés et sauvegardés</span>
            <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    
                    <?php if ($currentPage > 1): ?>
                        <a href="<?= $buildPageUrl($currentPage - 1) ?>" class="page-nav" title="Page précédente">‹</a>
                    <?php endif; ?>

                    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                        <a href="<?= $buildPageUrl($p) ?>" class="page <?= $p === $currentPage ? 'active' : '' ?>">
                            <?= $p ?>
                        </a>
                    <?php endfor; ?>

                    <?php if ($currentPage < $totalPages): ?>
                        <a href="<?= $buildPageUrl($currentPage + 1) ?>" class="page-nav" title="Page suivante">›</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

    </div>

</main>

</body>
</html>