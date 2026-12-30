<?php
/**
 * Lớp Database quản lý kết nối PDO tới MySQL (Singleton Pattern)
 */

require_once __DIR__ . '/config.php';

class Database
{
    private static ?Database $instance = null;
    private PDO $connection;

    private function __construct()
    {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            DB_HOST,
            DB_PORT,
            DB_NAME,
            DB_CHARSET
        );

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES ' . DB_CHARSET . ' COLLATE utf8mb4_unicode_ci',
        ];

        try {
            $this->connection = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            throw new RuntimeException(
                'Không thể kết nối cơ sở dữ liệu "' . DB_NAME . '": ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    private function __clone()
    {
    }

    public function __wakeup(): void
    {
        throw new RuntimeException('Cannot unserialize singleton Database.');
    }

    /**
     * Trả về thể hiện duy nhất của lớp Database
     */
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Trả về đối tượng PDO đang hoạt động
     */
    public function getConnection(): PDO
    {
        return $this->connection;
    }

    /**
     * Shortcut lấy trực tiếp kết nối PDO
     */
    public static function connect(): PDO
    {
        return self::getInstance()->getConnection();
    }
}
