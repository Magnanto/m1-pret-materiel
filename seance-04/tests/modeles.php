<?php 
    require __DIR__ . "/../app/Core/Database.php";
    require __DIR__ . "/../app/Models/Equipement.php";
    require __DIR__ . "/../app/Models/Pret.php";

    use App\Core\Database;
    use App\Models\Equipement;
    use App\Models\Pret;

    $db_file = tempnam(sys_get_temp_dir(), "test_");
    define('DB_FILE', $db_file);

    // define('DB_FILE', dirname(__DIR__) . '/tests/pret.sqlite');

    $pdo = Database::connexion();
    $pdo->exec(file_get_contents(dirname(__DIR__).'/schema.sql'));

    $nb = $pdo->query('SELECT COUNT(*) FROM equipements')->fetchColumn();
    echo "\nBase créée : $nb équipements\n\n";


    function verifier(bool $condition, string $message){
        if($condition){
            echo("OK. ".$message."\n");
        }    
        else{
            echo("ECHEC. ".$message."\n");   
        }
    }

    $compteur = 0;

    $tous_sans_recherche = Equipement::tous();
    if(count($tous_sans_recherche) > 0){
        verifier(true,"Il y a ".count($tous_sans_recherche)." équipements pour la méthode tous().");
    }
    else{
        $compteur++;
        verifier(false,"Aucun équipement trouvé pour la méthode tous()");
    }

    $tous_avec_recherche = Equipement::tous("Raspberry");
    if(count($tous_avec_recherche) > 0){
        verifier(true,"Il y a ".count($tous_avec_recherche)." équipements pour la méthode tous('Raspberry').");
    }
    else{
        $compteur++;
        verifier(false,"Aucun équipement trouvé pour la méthode tous('Raspberry')");
    }

    $trouver_id_existant = Equipement::trouver(1);
    if($trouver_id_existant){
        verifier(true,"Equipement ".$trouver_id_existant['designation']." trouvé pour la méthode trouver(1).");
    }
    else{
        $compteur++;
        verifier(false,"Aucun équipement trouvé pour la méthode trouver(1)");
    }

    $trouver_id_inexistant = Equipement::trouver(10);
    if($trouver_id_inexistant){
        $compteur++;
        verifier(false,"Equipement ".$trouver_id_inexistant['designation']." trouvé pour la méthode trouver(10).");
    }
    else{
        verifier(true,"Aucun équipement trouvé pour la méthode trouver(10)");
    }

    $disponibles = Equipement::disponibles();
    if(count($disponibles) > 0){
        verifier(true,"Il y a ".count($disponibles)." équipements pour la méthode disponibles().");
    }
    else{
        $compteur++;
        verifier(false,"Aucun équipement trouvé pour la méthode disponibles()");
    }

    $pret = new Pret(1,"Tolotra","tolotraratenony@gmail.com","2026/12/30","2026/12/31","Test");
    $erreurs = $pret->valider();
    if($erreurs == null){
        verifier(true,"Il n'y a aucune erreur pour le Pret(1,'Tolotra','tolotraratenony@gmail.com','2026/12/30','2026/12/31','Test')");
    }
    else{
        $compteur++;
        verifier(false,"Il y a erreur pour le Pret(1,'Tolotra','tolotraratenony@gmail.com','2026/12/30','2026/12/31','Test')");
    }

    $pret = new Pret(1,"Tolotra","tolotra","2026/12/30","2026/12/31","Test");
    $erreurs = $pret->valider();
    if($erreurs != null){
        verifier(true,"Il n'y a aucune erreur pour le Pret(1,'Tolotra','tolotra','2026/12/30','2026/12/31','Test')");
    }
    else{
        $compteur++;
        verifier(false,"Il y a erreur pour le Pret(1,'Tolotra','tolotra','2026/12/30','2026/12/31','Test')");
    }

    $pret = new Pret(1,"Tolotra","tolotraratenony@gmail.com","2026/11/01","2026/11/02","Test");
    $est_insere = $pret->insert();
    if($est_insere){
        verifier(true,"Insertion de Pret(1,'Tolotra','tolotra','2026/12/30','2026/12/31','Test') réussie");
    }
    else{
        $compteur++;
        verifier(false,"Insertion de Pret(1,'Tolotra','tolotra','2026/12/30','2026/12/31','Test') échouée");
    }
    
    $mettre_prete = Equipement::mettre_prete(1);
    if($mettre_prete){
        verifier(true,"méthode mettre_prete(1) réussie");
    }
    else{
        $compteur++;
        verifier(false,"méthode mettre_prete(1) échouée");
    }

    $prets = Pret::findAll();
    print_r($prets);
    $enRetard = Pret::enRetard();
    echo("\n"."Nombre de pret en retard: ".count($enRetard)."\n");    

    $rendre = Pret::rendre(1);
    if($rendre){
        verifier(true,"méthode rendre(1) réussie");
    }
    else{
        $compteur++;
        verifier(false,"méthode rendre(1) échouée");
    }

    
    unlink($db_file);
    if($compteur>0){
        exit(1);
    }
    exit(0);
?>