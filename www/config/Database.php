<?php

/**
 * Classe Database — Singleton PDO
 *
 * Fournit une connexion PDO unique partagée dans toute l'application.
 * Modifiez les constantes HOST, DBNAME, USER et PASS selon votre environnement.
 */
class Database
{
    private static ?PDO $instance = null;

    private const HOST    = 'mysql';       // Nom du service défini dans docker-compose.yml
    private const DBNAME  = 'ma_base';
    private const USER    = 'user';
    private const PASS    = 'password';
    private const CHARSET = 'utf8mb4';

    /** Empêche l'instanciation directe */
    private function __construct() {}

    /**
     * Retourne l'instance PDO (la crée si elle n'existe pas encore).
     */
    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                self::HOST,
                self::DBNAME,
                self::CHARSET
            );

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            self::$instance = new PDO($dsn, self::USER, self::PASS, $options);
        }

        return self::$instance;
    }
}
