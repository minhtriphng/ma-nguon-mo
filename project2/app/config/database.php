<?php
class Database {
    private $host = "localhost";
    private $port = "5436"; // Cổng mặc định của PostgreSQL
    private $db_name = "my_store";
    private $username = "tri"; // User mặc định của PostgreSQL (không phải root)
    private $password = "1"; // Thay bằng mật khẩu bạn đặt khi cài psql
    public $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            // Sửa 'mysql:' thành 'pgsql:', thêm port
            $dsn = "pgsql:host=" . $this->host . ";port=" . $this->port . ";dbname=" . $this->db_name;
            
            $this->conn = new PDO($dsn, $this->username, $this->password);
            
            // Thiết lập chế độ báo lỗi ngoại lệ (chuẩn của PDO)
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Thiết lập bảng mã UTF-8 (Postgres tự hỗ trợ utf8 nhưng set cho chắc)
            $this->conn->exec("SET NAMES 'UTF8'");
            
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }

        return $this->conn;
    }
}
?>