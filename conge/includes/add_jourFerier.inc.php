<?php
include('../../includes/config.var.php');
include('../../includes/config.inc.php');

// ====================== Récupération si modification
extract($_GET);
$date = $motif = $type = '';
if (isset($idModif)) {
    $query_modif = mysql_query("SELECT * FROM jours_ferier WHERE id=" . intval($idModif));
    if ($jour = mysql_fetch_object($query_modif)) {
        $date = $jour->date;
        $motif = $jour->motif;
        $type = $jour->type;
    }
}
?>

<style>
    .dupli-card {
        background: #ffffff;
        border-radius: 8px;
        padding: 15px 18px;
        font-size: 13px;
        width: 95%;
    }

    .dupli-title {
        font-weight: 600;
        margin-bottom: 12px;
        font-size: 14px;
        border-bottom: 1px solid #eee;
        padding-bottom: 5px;
    }

    .dupli-line {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 5px;
        border-radius: 5px;
        transition: background .2s;
    }

    .dupli-line:hover {
        background: #f5f7fa;
    }

    .dupli-line label {
        min-width: 60px;
        font-weight: 600;
    }

    .dupli-line input,
    .dupli-line select {
        flex: 1;
        height: 28px;
        border-radius: 5px;
        border: 1px solid #ccc;
        padding: 0 8px;
        font-size: 13px;
    }

    .dupli-footer {
        text-align: right;
        margin-top: 12px;
    }
</style>

<form id="form_jourferier_dupli">

    <div class="dupli-card">

        <div class="dupli-title">
            <?= isset($idModif) ? "Modifier un jour férié" : "Ajouter un jour férié" ?>
        </div>

        <!-- Date -->
        <div class="dupli-line">
            <label for="date">Date :</label>
            <input type="date" name="date" id="date" value="<?= @$date ?>" required>
            <input type="hidden" name="idModif" id="idModif" value="<?= @$idModif ?>">
        </div>

        <!-- Motif -->
        <div class="dupli-line">
            <label for="motif">Motif :</label>
            <input type="text" name="motif" id="motif" value="<?= @$motif ?>" required>
        </div>

        <!-- Type -->
        <div class="dupli-line">
            <label for="type">Type :</label>
            <select name="type" id="type" required>
                <option value="national" <?= $type === 'national' ? 'selected' : '' ?>>National</option>
                <option value="religieux" <?= $type === 'religieux' ? 'selected' : '' ?>>Religieux</option>
            </select>
        </div>

        <div class="dupli-footer">
            <button type="submit" class="btn btn-sm btn-primary">
                <?= isset($idModif) ? "Modifier" : "Ajouter" ?>
            </button>
        </div>

    </div>

</form>

<script>
    $(function() {

        $("#form_jourferier_dupli").submit(function() {
            var idModif = $("#idModif").val();
            var date = $("#date").val();
            var motif = $("#motif").val();
            var type = $("#type").val();

            if (!date || !motif || !type) {
                alert("Tous les champs sont obligatoires !");
                return false;
            }

            $.post("ajax/jourFerier.ajax.php", {
                idModif: idModif,
                date: date,
                motif: motif,
                type: type
            }, function(data) {
                if (data.erreur) {
                    alert(data.erreur);
                } else {
                    alert(data.message);

                    // Fermer le popup si tu utilises le même système que pour dupliquer
                    fermer_pop();
                    // Actualiser la liste principale
                    chercher(1, '');
                }
            }, "json");

            return false;
        });

    });
</script>