<?php

include_once "modeles/CompteClientDAO.php";
if (isset($_GET['action']))
    $action = filter_var($_GET['action'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
else
    $action = "consultation";


switch ($action) {
    case 'consultation':
        $sourceDeDonnees = new CompteClientDAO();
        $lesComptesDesClients = $sourceDeDonnees->getLesComptesDesClients();
        include_once "vues/listeComptesDesClients.php";
        break;

    case 'demanderVirement':
        include_once "vues/formVirement.php";
        break;

    case 'faireVirement':
        $sourceDeDonnees= new CompteClientDAO();
                            $cpteSource= $_POST['compteSource'];
                            $cpteDestination= $_POST['compteDestination'];
                            $montant= $_POST['montant'];
                            $retour= $sourceDeDonnees->virerDeVers($cpteSource,$cpteDestination,$montant);
                            if (is_numeric($retour)&& $retour>=0) {
                                $nbLignesMaj=$retour;
                                if ($nbLignesMaj==2) {
                                    $statut="succes";
                                    $message="Le transfert a bien été réalisé.";
                                }
                                else {
                                    if ($nbLignesMaj>2) {
                                        $statut="avertissement";
                                        $message="$nbLignesMaj comptes de clients ont été mis à jour. Ceci paraît étrange....";
                                    }
                                    elseif ($nbLignesMaj==1) {
                                        $statut="erreur";
                                        $message="$nbLignesMaj comptes de clients ont été mis à jour. "
                                                . "Cette opération n'est pas équilibrée. Problème fiscal....";
                                    }
                                    else { //$nbLignesMaj vaut 0 
                                        $statut="erreur";
                                        $message="Aucun compte de clients n'a été mis à jour."
                                                . " Contrôler l'exactitude des comptes mentionnés.";
                                    }
                                }
                            }
                            else {
                               $statut="erreur";
                               // l'interaction avec la base de données a généré une erreur.
                               $codeErreur=$retour;
                               // Il faut personnaliser le message selon le code erreur reçu
                               switch ($codeErreur) {
                                   case "-42S22" : $message = "Une erreur de format est présente dans l'une des informations saisies.<br/>";
                                                  break;
                                   case "-45000" : $message = "Le solde du compte émetteur n'est pas suffisant pour réaliser ce virement.<br/>";
                                                  break;
                                   default :      $message = "Une erreur inattendue est survenue : $codeErreur.<br/>";
                               }
                            }
                            break;
}
