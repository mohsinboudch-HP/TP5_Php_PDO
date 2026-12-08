<?php
require_once __DIR__ . '/config.php';

function getConnexion(): PDO
{
    static $pdo = null;

    if ($pdo === null) {

        // "TODO 2.1 : construire le DSN à partir des constantes de config.php
        $dsn = 'mysql:host=localhost;port=3306;dbname=gestion_etudiants;charset=utf8mb4';

        // "TODO 2.2 : définir le tableau d'options PDO :
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ];

        // "TODO 2.3 : créer l'objet PDO dans un bloc try / catch (PDOException $e)
        //   En cas d'erreur : afficher $e->getMessage() puis arrêter le script (die)

            
                try{
                        $pdo = new PDO($dsn,'root','',$options);
                }catch (PDOException $e) {
                   die('erreur de connection :'. $e->getMessage());
                }
    }
    return $pdo;
}

/** Raccourci pour échapper une valeur avant de l'afficher dans le HTML (protection XSS) — FOURNI */
function e(?string $valeur): string
{
    return htmlspecialchars($valeur ?? '', ENT_QUOTES, 'UTF-8');
}
