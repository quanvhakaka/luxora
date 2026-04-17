<?php

class Database
{
    private $conn;

    public function __construct()
    {
        mysqli_report(MYSQLI_REPORT_OFF);

        $host = '127.0.0.1';
        $username = 'root';
        $password = '';
        $database = 'luxora';

        $this->conn = @new mysqli($host, $username, $password, $database);

        if ($this->conn->connect_error) {
            throw new RuntimeException('Database connection failed: ' . $this->conn->connect_error);
        }

        $this->conn->set_charset('utf8mb4');
    }

    public function query($sql, ...$params)
    {
        $stmt = $this->prepareAndBind($sql, $params);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        $stmt->close();
        return $rows;
    }

    public function queryOne($sql, ...$params)
    {
        $rows = $this->query($sql, ...$params);
        return $rows[0] ?? null;
    }

    public function insert($sql, ...$params)
    {
        $stmt = $this->prepareAndBind($sql, $params);
        $ok = $stmt->execute();
        $insertId = $this->conn->insert_id;
        $stmt->close();
        return $ok ? $insertId : false;
    }

    public function update($sql, ...$params)
    {
        $stmt = $this->prepareAndBind($sql, $params);
        $ok = $stmt->execute();
        $affected = $stmt->affected_rows;
        $stmt->close();
        return $ok ? $affected : false;
    }

    public function delete($sql, ...$params)
    {
        return $this->update($sql, ...$params);
    }

    private function prepareAndBind($sql, array $params)
    {
        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            throw new RuntimeException('SQL prepare failed: ' . $this->conn->error);
        }

        if (!empty($params)) {
            $types = '';
            $values = [];

            foreach ($params as $param) {
                if (is_int($param)) {
                    $types .= 'i';
                } elseif (is_float($param)) {
                    $types .= 'd';
                } else {
                    $types .= 's';
                }
                $values[] = $param;
            }

            $stmt->bind_param($types, ...$values);
        }

        return $stmt;
    }
}
