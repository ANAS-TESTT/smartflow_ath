<?php

class GestionResultSQL {
    //Propri&eacute;t&eacute;s de base de l'objet de recherche
    var $mot;
    var $champsRch;
    var $champs;
    var $tables;
    var $where;
    var $options;
    var $nbInstances;

    //Propri&eacute;t&eacute;s caclul&eacute;es en fonction des donn&eacute;es de base
    var $nbPages;
    var $nbResultats;
    var $depart;

    //---------------------------------------------------------------------------------------------------------------//
    //--                                              CONSTRUCTEURS                                                --//
    //---------------------------------------------------------------------------------------------------------------//

    function GestionResultSQL(){

    }

    //---------------------------------------------------------------------------------------------------------------//
    //--                                           FONCTIONS PUBLIQUES                                             --//
    //---------------------------------------------------------------------------------------------------------------//

    function retourneSQLStrRchMot($nbInstances, $page, $mot, $champsRch, $champs, $tables, $where, $options){
        //On fait toutes les &eacute;tapes pour la cr&eacute;ation de la requête SQL
        $sql = $this->_renvoieSQLStrRchMots($mot, $champsRch, $champs, $tables, $where);
        $this->_ajouteOptionsSQL($sql, $options);
        $nbResultats = $this->_renvoieSQLNbResultats($sql);
        $nbPages = $this->_renvoieNbPages($nbResultats, $nbInstances);
        $depart = $this->_ajouteLimiteSQL($nbInstances, $sql, $nbResultats, $nbPages, $page);

        //On sauvegarde quelques donn&eacute;es utiles en propri&eacute;t&eacute;
        $this->depart = $depart;
        $this->nbPages = $nbPages;
        $this->nbResultats = $nbResultats;

        $this->mot = $mot;
        $this->champsRch = $champsRch;
        $this->champs = $champs;
        $this->tables = $tables;
        $this->where = $where;
        $this->options = $options;
        $this->nbInstances = $nbInstances;

        //On retourne la String SQL
        return $sql;
    }

    function retourneSQLStrRch($nbInstances, $page, $champs, $tables, $where, $options){
        //On rempli un mot-cl&eacute; vide et un champ de recherche vide
        $mot = "";
        $champsRch = array();
        //Et on envoie la fonction de base de recherche. En fait, ici, on ne fait que simplifier l'&eacute;criture de la
        //m&eacute;thode pour l'utilisateur, le mot-cl&eacute; et le champ de recherche &eacute;tant automatiquement d&eacute;clar&eacute;s vide
        $sql = $this->retourneSQLStrRchMot($nbInstances, $page, $mot, $champsRch, $champs, $tables, $where, $options);
        return $sql;
    }

    /**
     * M&eacute;thode qui refait tout le processus de cr&eacute;ation de requête en prenant en compte les propri&eacute;t&eacute;s de la classe
     *
     * @param   integer     $page       la page courante à afficher
     * @return  string                  la String SQL pour faire la recherche voulue
     */
    function actualiseSQLStrRch($page){
        $mot = $this->mot;
        $champsRch = $this->champsRch;
        $champs = $this->champs;
        $tables = $this->tables;
        $where = $this->where;
        $options = $this->options;
        $nbInstances = $this->nbInstances;
        $sql = $this->retourneSQLStrRch($nbInstances, $page, $mot, $champsRch, $champs, $tables, $where, $options);

        return $sql;
    }

    /**
     * M&eacute;thode qui retourne le point de d&eacute;part de la LIMIT SQL
     *
     * @return  integer             le point de d&eacute;part de la LIMIT SQL
     */
    function retourneDepart(){
        return $this->depart;
    }

    /**
     * M&eacute;thode qui retourne le nombre de pages g&eacute;n&eacute;r&eacute;es par la requête SQL
     *
     * @return  integer             le nombre de page
     */
    function retourneNbPages(){
        return $this->nbPages;
    }

    /**
     * M&eacute;thode qui retourne le nombre de r&eacute;sultats g&eacute;n&eacute;r&eacute;s par la requête SQL
     *
     * @return  integer             le nombre de r&eacute;sultats
     */
    function retourneNbResultats(){
        return $this->nbResultats;
    }

    /**
     * M&eacute;thode qui modifie le ou les mots à rechercher
     */
    function modifieMot($mot){
        $this->mot = $mot;
    }

    /**
     * M&eacute;thode qui modifie le ou les champs dans lesquels on veut rechercher les mots
     */
    function modifieChampsRch($champsRch){
        $this->champsRch = $champsRch;
    }

    /**
     * M&eacute;thode qui modifie le ou les champs n&eacute;cessaire à la recherche
     */
    function modifieChamps($champs){
        $this->champs = $champs;
    }

    /**
     * M&eacute;thode qui modifie le ou les tables n&eacute;cessaire à la recherche
     */
    function modifieTables($tables){
        $this->tables = $tables;
    }

    /**
     * M&eacute;thode qui modifie la condition WHERE de la requête SQL
     */
    function modifieWhere($where){
        $this->where = $where;
    }

    /**
     * M&eacute;thode qui modifie la ou les conditions qui suivent le WHERE, genre ORDER, LIMIT, GROUP BY, etc.
     */
    function modifieOptions($options){
        $this->options = $options;
    }

    /**
     * M&eacute;thode qui modifie le nombre d'instances à afficher par page
     */
    function modifieNbInstances($nbInstances){
        $this->nbInstances = $nbInstances;
    }

    /**
     * M&eacute;thode permettant de modifier "à la main" la LIMIT d'une requête SQL
     * @param   string      $sql        la requête SQL sans la limite
     * @param   integer     $depart     le point de d&eacute;part, ou la 1ere instance à afficher
     * @return  string                  la requête SQL avec la limite
     */
    function changeLimiteSQL($sql, $depart){
        $nbInstances = $this->nbInstances;
        //On retire la limite de la requête
        $sql = $this->_retirePartieSQL("LIMIT", $sql);
        //On lui r&eacute;assigne la nouvelle limite voulue
        $sql .= " LIMIT ".$depart.", ".$nbInstances;

        return $sql;
    }

    /**
     * M&eacute;thode qui calcule le point de d&eacute;part d'une limite d'une requête SQL
     *
     * Retourne la String SQL correspondante
     *
     * @param   string      $sql            la requête SQL sans la limite
     * @param   integer     $pageCourante   la page courante. Est pass&eacute; par r&eacute;f&eacute;rence et conserve de ce fait les modifications
     * @return  string                      la requête SQL avec la limite
     */
    function calculEtChangeLimiteSQL($sql, $pageCourante){
        $nbResultats = $this->nbResultats;
        $nbPages = $this->nbPages;
        $nbInstances = $this->nbInstances;
        //On retire la limite de la requête
        $sql = $this->_retirePartieSQL("LIMIT", $sql);
        $depart = $this->_ajouteLimiteSQL($nbInstances, $sql, $nbResultats, $nbPages, $pageCourante);

        return array($sql, $depart);
    }

    /**
     * M&eacute;thode qui retourne une String qui formatte l'affichage des pages.
     *
     * Options de formattage :
     * - #p# : affiche le num&eacute;ro de la page (Int). Ex: "Page 1"
     * - #d# : affiche l'instance de d&eacute;part (Int). Ex: le 1er chiffre dans "R&eacute;sultats 16 à 20"
     * - #f# : affiche la derni&egrave;re instance (Int). Ex: le 2e chiffre dans "R&eacute;sultats 21 à 25"
     * - #t# : tout ce qui est apr&egrave;s ça ne s'affichera pas pour la derni&egrave;re page
     * - #c# : tout ce qui est avant ça ne s'affichera pas pour la premi&egrave;re page
     * Un exemple d'utilisation :
     * - $test->formatteAffichagePages("", "", 2);
     *
     * @param   string      $formatPageCourante     comment encadrer la page courante
     * @param   string      $formatAutresPages      comment encadrer les autres pages
     * @param   integer     $nbPages                le nombre de pages total
     * @param   integer     $pageCourante           la page courante
     * @return  string                              la totalit&eacute; de l'affichage des pages sous forme de lien ou autre
     */
    function formatteAffichagePages($formatPageCourante, $formatAutresPages, $pageCourante){
        $nbResultats = $this->nbResultats;
        $nbPages = $this->nbPages;
        $nbInstances = $this->nbInstances;
        $depart = 1;
        $premierePage = 1;
        $strPages = "";

        //On commence de la 1ere page jusqu'à la derni&egrave;re
        for ($cpt = $premierePage; $cpt <= $nbPages; $cpt++){
            //Calcul de la derni&egrave;re instance de la page, avec une magouille si on est à la derni&egrave;re page
            if ($cpt == $nbPages){
                $fin = $nbResultats;
            }else{
                $fin = $depart + $nbInstances - 1;
            }
            //Si on est à la page courante, on prend en compte le format de la page courante
            if ($pageCourante == $cpt) {
                $formatTemp = $formatPageCourante;
            }else{
                //Sinon, on utilise le format pour les autres pages
                $formatTemp = $formatAutresPages;
            }
            $formatTemp = str_replace("#p#", $cpt, $formatTemp);
            $formatTemp = str_replace("#d#", $depart, $formatTemp);
            $formatTemp = str_replace("#f#", $fin, $formatTemp);
            $formatTemp = $this->_retoucheFormatPages($formatTemp, $nbPages, $premierePage, $cpt);
            $strPages .= $formatTemp;
            //On bouge le point de d&eacute;part de la 1ere instance de la page
            $depart += $nbInstances;
        }
        return $strPages;
    }

    /**
     * M&eacute;thode qui retourne une String qui formatte l'affichage des pages.
     *
     * Pour avoir des liens qui m&egrave;nent sur la page pr&eacute;c&eacute;dente ou la page suivante, pour autant
     * qu'il y ait une page pr&eacute;c&eacute;dente ou un page suivante.
     *
     * Options de formattage :
     * - #p# : affiche le num&eacute;ro de la page pr&eacute;c&eacute;dente ou suivante
     *
     * Un exemple d'utilisation :
     * - $test->formattePrecSuiv("<a href=\"blu.php?page=#p#\"><--</a>", "<a href=\"blu.php?page=#p#\">--></a>", 2);
     *
     * @param   string      $formatPrecedent        comment encadrer la page pr&eacute;c&eacute;dente
     * @param   string      $formatSuivant          comment encadrer la page suivante
     * @param   integer     $pageCourante           la page courante
     * @return  string                              l'affichage voulu
     */
    function formattePrecSuiv($formatPrecedent, $formatSuivant, $pageCourante){
        if ($pageCourante - 1 <= 0){
            $precedent = "";
        }else{
            $tab = explode("#p#", $formatPrecedent);
            $precedent = $tab[0].($pageCourante - 1).$tab[1];
        }
        if ($pageCourante + 1 == 0){
            $suivant = "";
        }else{
            $tab = explode("#p#", $formatSuivant);
            $suivant = $tab[0].($pageCourante + 1).$tab[1];
        }
        return array($precedent, $suivant);
    }

    /**
     * M&eacute;thode qui permet d'afficher une alternance dans une liste
     *
     * Par exemple, le premier &eacute;l&eacute;ment de la liste sera &eacute;crit en rouge, le second en bleu, le troisi&egrave;me
     * de nouveau en rouge, etc. On peut donner plus de 2 &eacute;l&eacute;ments diff&eacute;rents. Cette fonction retourne
     * la valeur d&eacute;sir&eacute;e du tableau $choix. Cette valeur sera ensuite trait&eacute;e dans la page qui l'appelle.
     *
     * @param   string  $choixCourant       (ou Int) l'&eacute;l&eacute;ment actuellement trait&eacute; du tableau $choix
     * @param   array   $choix              (ou Int ou String) le tableau contenant tous les choix pour les alternances
     * @return  string  $choixDefinitif     (ou Int) l'&eacute;l&eacute;ment du tableau trouv&eacute; suivant l'alternance
     */
    function affichageAlterne($choixCourant, $choix){
        //On sauvegarde le choix courant dans $choixDefinitif
        $choixDefinitif = $choixCourant;
        //Si $choix est un tableau, on peut commencer le traitement de l'alternance
        if (is_array($choix)){
            //On parcourt tous les &eacute;l&eacute;ments du tableau des choix
            for ($i = 0; $i < count($choix); $i++){
                //D&egrave;s qu'on voit qu'on est dans une des case du tableau, on passe à la suivante
                if ($choixCourant == $choix[$i]){
                    $prochain = $i + 1;
                    //Si le prochain choix existe dans le tableau, alors $choixDefinitif prendra cette valeur
                    if (isset($choix[$prochain])){
                        $choixDefinitif = $choix[$prochain];
                    }else{
                        //Sinon, $choixDefinitif prendra la valeur de l'&eacute;l&eacute;ment par d&eacute;faut
                        $choixDefinitif = $choix[0];
                    }
                    //On sort pr&eacute;matur&eacute;ment de la boucle
                    break;
                }else{
                    //Si le choix courant n'a pas &eacute;t&eacute; trouv&eacute; dans le tableau, on assigne une valeur par d&eacute;faut
                    $choixDefinitif = $choix[0];
                }
            }
        }else{
            //Si $choix n'est pas un tableau, on sauve simplement sa valeur dans $choixDefinitif
            $choixDefinitif = $choix;
        }
        return $choixDefinitif;
    }

    /**
     * Fonction qui d&eacute;doublonne un tableau à 2 dimensions
     *
     * Seulement, à 2 dimensions. D&eacute;doublonne suivant une colonne donn&eacute;e (il peut y avoir autant de colonnes
     * qu'on veut dans le tableau). Le tableau $multiTab a l'allure suivante :
     * - $multiTab[-colonne1-] = array();
     * - $multiTab[-colonne2-] = array();
     * - ...
     * - $multiTab[-colonneN-] = array();
     *
     * @param   array   $multiTab       Le tableau multi-dimensionnel
     * @param   string  $colonne        (ou Int) Le nom de la colonne à d&eacute;doublonner (peut être '0', '19' ou "titre", "points", etc...)
     * @return  array                   le tableau d&eacute;doublonn&eacute; suivant la colonne voulue
     */
    function multi_array_unique($multiTab, $colonne){
        $existant = array($colonne => array());
        $cleAgarder = array();
        $tab = $multiTab[$colonne];
        //On fait un pseudo array_unique sur la colonne voulue
        for ($i = 0; $i < count($tab); $i++){
            if (!in_array($tab[$i], $existant[$colonne])){
                $existant[$colonne][] = $tab[$i];
                $cleAgarder[] = $i;
            }
        }
        //On enl&egrave;ve les valeurs qui ont disparu des autres colonnes
        foreach ($multiTab as $id => $_tab){
            //Si on est pas dans la colonne voulue, on sauve ou non les donn&eacute;es
            if ($id != $colonne){
                for ($i = 0; $i < count($_tab); $i++){
                    if (in_array($i, $cleAgarder)){
                        $existant[$id][] = $_tab[$i];
                    }
                }
            }
        }
        //On retourne le tableau ainsi reform&eacute;
        return $existant;
    }

    //---------------------------------------------------------------------------------------------------------------//
    //--                                            FONCTIONS PRIVEES                                              --//
    //---------------------------------------------------------------------------------------------------------------//

    /**
     * M&eacute;thode qui retouche la String du formattage des pages.
     * Dans le cas où l'utilisateur d&eacute;sire ne pas afficher certaines choses, soit pour la 1ere page, soit pour la derni&egrave;re.
     * Options de formattage :
     * - #t# : tout ce qui est apr&egrave;s ça ne s'affichera pas pour la derni&egrave;re page
     * - #c# : tout ce qui est avant ça ne s'affichera pas pour la premi&egrave;re page
     *
     * @param   string  $formatPages        le formattage de la page en cours
     * @param   integer $nbPages            le nombre de pages total
     * @param   integer $pageDepart         la premi&egrave;re page à afficher (en g&eacute;n&eacute;ral, on commence par la 1, mais on sait jamais)
     * @param   integer   $pageCourante     la page courante
     * @return  string                      le formattage retouch&eacute; suivant les d&eacute;sires de l'utilisateur
     */
    function _retoucheFormatPages($formatPages, $nbPages, $pageDepart, $pageEnCours){
        $pasSurPageDebut = explode("#c#", $formatPages);
        //Si on a une String à ne pas afficher pour la 1ere page et qu'on est pas sur cette page, on l'affiche
        if (count($pasSurPageDebut) > 1){
            if ($pageEnCours > $pageDepart){
                $formatPages = implode("", $pasSurPageDebut);
            }else{
                //On enl&egrave;ve le 1er &eacute;l&eacute;ment du tableau
                array_shift($pasSurPageDebut);
                $formatPages = implode("", $pasSurPageDebut);
            }
        }
        $pasSurPageFin = explode("#t#", $formatPages);
        //Si on a une String à ne pas afficher pour la der, et qu'on est pas dessus, on l'affiche
        if (count($pasSurPageFin) > 1){
            if ($pageEnCours < $nbPages){
                $formatPages = implode("", $pasSurPageFin);
            }else{
                //On enl&egrave;ve le dernier &eacute;l&eacute;ment du tableau
                array_pop($pasSurPageFin);
                $formatPages = implode("", $pasSurPageFin);
            }
        }
        return $formatPages;
    }

    /**
     * M&eacute;thode qui enl&egrave;ve un bout d'une requête SQL. On peut conserver certaines parties.
     * Par exemple, on enl&egrave;ve le
     * WHERE tout en gardant ce qui le suit (ORDER, LIMIT, etc.)
     *
     * @param   string      $partie         le point de d&eacute;part de la partie de la requête à retirer
     * @param   string      $sqlModif       la requête SQL à modifier
     * @param   string      $conserve       optionnel. Conserve se qui vient apr&egrave;s la partie à enlever
     * @return  string                      la requête SQL sans la limite
     */
    function _retirePartieSQL($partie, $sqlModif, $conserve = ""){
        //On retire la partie de la requête
        $sqlTronque = explode($partie, $sqlModif);
        $sql = trim($sqlTronque[0]);
        //Si on veut conserver la suite, on l'ajoute au sql
        if ($conserve){
            //On r&eacute;cup&egrave;re la suite
            $sqlTronque = explode($conserve, $sqlModif);
            if (isset($sqlTronque[1])){
                $sqlApres = trim($sqlTronque[1]);
                $sql .= " ".$partie." ".$conserve." ".$sqlApres;
            }
        }
        return $sql;
    }

    /**
     * M&eacute;thode retournant la String de recherche formatt&eacute;e pour le SQL en prenant en compte la recherche par mot-cl&eacute;
     *
     * @param   string      $mot            les mots qui sp&eacute;cifient la recherche, s&eacute;par&eacute;s par des espaces " "
     * @param   array       $ChampsRch      le tableau regroupant les champs dans lesquels sera fait la recherche des mots
     * @param   array       $champs         tableau des champs à retirer de la requête SQL
     * @param   array       $tables         le tableau des tables concern&eacute;es par la recherche
     * @param   string      $where          ce qui vient apr&egrave;s " WHERE ". En g&eacute;n&eacute;ral, il s'agit de liens entre les tables
     * @return  string                      la String SQL pour faire la recherche voulue
     */
    function _renvoieSQLStrRchMots($mot, $champsRch, $champs, $tables, $where){
        $champs = implode(", ", $champs);
        $tables = implode(", ", $tables);
        $strWhere = "";
        $sqlMot = "";
        $prefixe = "";

        //On v&eacute;rifie qu'il y a des instructions apr&egrave;s le WHERE
        if ($where){
            $strWhere = "WHERE";
        }

        //On teste si il y a bien des mots à rechercher
        if ($mot != ""){
            //On ajoute le mot-cl&eacute; SQL "WHERE"
            $strWhere = "WHERE";
            //On r&eacute;cup&egrave;re chaque mot ind&eacute;pendamment
            $mots = explode(" ", $mot);
            //S'il y a d&eacute;jà des conditions, on ajoute celle des mots avec AND, sinon on met rien
            if ($where){
                $sqlMot = " AND ";
            }
            //On ouvre la parenth&egrave;se qui regroupe tous les LIKE
            $sqlMot .= "(";
            //Pour chaque mot, on le formatte pour être accueilli dans un LIKE
            for ($posMot = 0; $posMot < count($mots); $posMot++){
                $choix = "%".$mots[$posMot]."%";
                $choix = addslashes($choix);
                //Pour chaque champ voulu, on ins&egrave;re le bout de code correspondant
                for ($posChamp = 0; $posChamp < count($champsRch); $posChamp++){
                    $sqlMot .= $prefixe.$champsRch[$posChamp]." LIKE '".$choix."'";
                    $prefixe = " OR ";
                }
            }
            //Fermeture de la parenth&egrave;se des LIKE
            $sqlMot .= ")";
        }

        //Cr&eacute;ation de la String de base
        $sql = "SELECT ".$champs." FROM ".$tables." ".$strWhere." ".$where;

        //On groupe les diff&eacute;rents bouts de requête et on envoie le tout
        $strRch = $sql.$sqlMot;
        return $strRch;
    }

    /**
     * M&eacute;thode qui retourne le nombre de r&eacute;sultats d'un requête SQL sans LIMIT
     *
     * @param   string  $sql    la requête SQL
     * @return  integer         le nombre de r&eacute;sultats
     */
    function _renvoieSQLNbResultats($sql){
        if ($sql != ""){
            $rqNb = mssql_query($sql,$con);
	if (!$rqNb) {
    die('Requête invalide : '.mssql_get_last_message());
}/*		*/
            $nbResultats = mssql_num_rows($rqNb);
        }else{
            $nbResultats = 0;
        }
        return $nbResultats;
    }

    /**
     * M&eacute;thode qui retourne le nombre de pages en fonction d'un requête SQL sans LIMIT
     *
     * @param   integer     $nbResultats        le nombre de r&eacute;sultats total
     * @param   integer     $nbInstances        le nombre d'instances affich&eacute;es par page
     * @return  integer                         le nombre de pages
     */
    function _renvoieNbPages($nbResultats, $nbInstances){
        $nbPages = 1;
        if ($nbResultats > $nbInstances){
            //On s'assure que le nombre d'instances par page est plus grand que z&eacute;ro
            if ($nbInstances > 0){
                //Caclul du nombre de pages total
                $nbPages =  ceil($nbResultats / $nbInstances);
            }
        }
        return $nbPages;
    }

    /**
     * M&eacute;thode qui ajoute les options d'une requête SQL.
     *
     * Par exemple, peut rajouter "ODRER BY titre" à la fin de la requête. Ainsi, ces options
     * pourront être plac&eacute;es avant la LIMIT.
     *
     * @param   string  $sql        la requête SQL sans la limite. Est pass&eacute;e par r&eacute;f&eacute;rence pour subir les changements ici-même
     * @param   string  $options    repr&eacute;sente ce qui peut se trouver entre WHERE et LIMIT, genre ORDER BY
     */
    function _ajouteOptionsSQL(&$sql, $options){
        $options = trim($options);
        $sql .= " ".$options;
    }

    /**
     * M&eacute;thode retournant le nombre d'instances à afficher et à partir de laquelle commencer.
     *
     * Par exemple, pour une fonction SQL, retourne les deux termes n&eacute;cessaire pour LIMIT
     *
     * @param   integer     $nbInstances    le nombre d'instances à afficher par page
     * @param   string      $sql            la requête SQL sans la limite. Est pass&eacute;e par r&eacute;f&eacute;rence pour subir les changements ici-même
     * @param   integer     $nbResultats    le nombre d'instances total, s'il n'y avait qu'une seule page
     * @param   integer     $nbPages        le nombre total de pages
     * @param   integer     $pageCourante   la page courante. Est pass&eacute; par r&eacute;f&eacute;rence et conserve de ce fait les modifications
     * @return  integer                     le point de d&eacute;part, ou la 1ere instance à afficher
    */
    function _ajouteLimiteSQL($nbInstances, &$sql, $nbResultats, $nbPages, &$pageCourante){
        $depart = 0;
        $premierePage = 1;
        //Calcul du nombre d'instances sur la derni&egrave;re page
        $dernierePage = $nbInstances - (($nbInstances * $nbPages) - $nbResultats);

        //Si on est dans une page (cad, il y'a un "page=x" dans la barre d'adresse
        if ($pageCourante > 0){
            //Si on est sur la derni&egrave;re page, on affiche juste les derniers r&eacute;sultats. Le nombre de r&eacute;sultat n'est pas
            //forc&eacute;ment &eacute;gal au nombre d'instances d&eacute;sir&eacute; par page
            if ($pageCourante == $nbPages){
                //A priori, il ne peut pas y avoir 0 instance sur la derni&egrave;re page. Je me souviens plus pkoi y'a ce test
                if ($dernierePage > 0){
                    //On part de la position finale - le nombre d'instances sur la derni&egrave;re page
                    $depart = $nbResultats - $dernierePage;
                }else{
                    $depart = $nbResultats - $nbInstances;
                }
            }else{
                /**
                 * Si on est pas sur la derni&egrave;re page, on calcule la position de d&eacute;part suivant la formule ci-dessous.
                 * On fait -1 sur la page actuelle, parce que, si on est à la page 1, on part de 0, et non pas de
                 * $nbInstances (ça c'est la page 2).
                 */
                $depart = $nbInstances * ($pageCourante - 1);
            }
        }else{
            //S'il n'y a pas de "page=x" dans la barre d'adresse, on assigne la page par d&eacute;faut (la 1ere, en g&eacute;n&eacute;ral)
            $pageCourante = $premierePage;
        }

        //On modifie la requête SQL en cons&eacute;quence
        $sql .= " LIMIT ".$depart.", ".$nbInstances;
        return $depart;
    }

}

?>
