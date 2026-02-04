<?php
/**
 * db.php
 *
 * PDO database helper.
 *
 * Place this file in microfinance-main/includes/db.php
 * Requires a db_config.php in the same directory OR environment variables:
 * DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS, DB_CHARSET
 */

class DB
{
    /** @var \PDO|null */
    private static $pdo = null;

    /** @return array */
    private static function loadConfig(): array
    {
        // Try a local config file first (same directory)
        $configFile = __DIR__ . '/db_config.php';
        if (file_exists($configFile)) {
            $cfg = include $configFile;
            if (is_array($cfg)) {
                return array_merge([
                    'host' => '127.0.0.1',
                    'port' => 3306,
                    'name' => '',
                    'user' => '',
                    'pass' => '',
                    'charset' => 'utf8mb4',
                ], $cfg);
            }
        }

        // Fallback to environment variables
        $env = function ($k, $default = null) {
            $v = getenv($k);
            return ($v !== false) ? $v : $default;
        };

        return [
            'host'    => $env('DB_HOST', '127.0.0.1'),
            'port'    => (int)$env('DB_PORT', 3306),
            'name'    => $env('DB_NAME', ''),
            'user'    => $env('DB_USER', ''),
            'pass'    => $env('DB_PASS', ''),
            'charset' => $env('DB_CHARSET', 'utf8mb4'),
        ];
    }

    /**
     * Get (and create if needed) the PDO connection.
     *
     * @throws \RuntimeException on missing configuration or connection failure
     * @return \PDO
     */
    public static function getConnection(): \PDO
    {
        if (self::$pdo instanceof \PDO) {
            return self::$pdo;
        }

        $cfg = self::loadConfig();

        if (empty($cfg['name']) || empty($cfg['user'])) {
            throw new \RuntimeException('Database name/user not configured. Set environment variables or create db_config.php.');
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $cfg['host'],
            $cfg['port'],
            $cfg['name'],
            $cfg['charset']
        );

        $options = [
            \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION,
            \PDO::ATTR_DEFAULT_FETCH_MODE=> \PDO::FETCH_ASSOC,
            \PDO::ATTR_EMULATE_PREPARES  => false,
        ];

        try {
            self::$pdo = new \PDO($dsn, $cfg['user'], $cfg['pass'], $options);
            // ensure proper connection character set/collation
            self::$pdo->exec("SET NAMES {$cfg['charset']} COLLATE utf8mb4_general_ci");
            return self::$pdo;
        } catch (\PDOException $e) {
            throw new \RuntimeException('Database connection failed: ' . $e->getMessage(), (int)$e->getCode(), $e);
        }
    }

    /**
     * Helper to run prepared query and return PDOStatement.
     *
     * @param string $sql
     * @param array $params
     * @return \PDOStatement
     */
    public static function query(string $sql, array $params = []): \PDOStatement
    {
        $stmt = self::getConnection()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    /**
     * Fetch single row.
     *
     * @param string $sql
     * @param array $params
     * @return array|null
     */
    public static function fetch(string $sql, array $params = []): ?array
    {
        $stmt = self::query($sql, $params);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    /**
     * Fetch all rows.
     *
     * @param string $sql
     * @param array $params
     * @return array
     */
    public static function fetchAll(string $sql, array $params = []): array
    {
        $stmt = self::query($sql, $params);
        return $stmt->fetchAll();
    }
}