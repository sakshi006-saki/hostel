<?php
namespace dbPlayer;

class dbPlayer {

    private $db_host = "localhost";
    private $db_name = "hms_db";
    private $db_user = "root";
    private $db_pass = "";
    protected $con;

    public function open() {
        $this->con = mysqli_connect($this->db_host, $this->db_user, $this->db_pass, $this->db_name);
        if ($this->con) {
            return "true";
        } else {
            return mysqli_connect_error();
        }
    }

    public function close() {
        if (mysqli_close($this->con)) {
            return "true";
        } else {
            return mysqli_error($this->con);
        }
    }

    public function insertData($table, $data) {
        $keys = "`" . implode("`, `", array_keys($data)) . "`";
        $values = "'" . implode("', '", array_map([$this, 'escape'], $data)) . "'";
        mysqli_query($this->con, "INSERT INTO `{$table}` ({$keys}) VALUES ({$values})");
        return mysqli_insert_id($this->con) . mysqli_error($this->con);
    }

    public function registration($query, $query2) {
        $res = mysqli_query($this->con, $query);
        if ($res) {
            $res2 = mysqli_query($this->con, $query2);
            if ($res2) {
                return "true";
            } else {
                return mysqli_error($this->con);
            }
        } else {
            return mysqli_error($this->con);
        }
    }

    public function getData($query) {
        $res = mysqli_query($this->con, $query);
        if (!$res) {
            return "Can't get data " . mysqli_error($this->con);
        } else {
            return $res;
        }
    }

    public function update($query) {
        $res = mysqli_query($this->con, $query);
        if (!$res) {
            return "Can't update data " . mysqli_error($this->con);
        } else {
            return "true";
        }
    }

    public function updateData($table, $conColumn, $conValue, $data) {
        $updates = [];
        if (count($data) > 0) {
            foreach ($data as $key => $value) {
                $value = $this->escape($value);
                $updates[] = "$key = '$value'";
            }
        }
        $implodeArray = implode(', ', $updates);
        $query = "UPDATE $table SET $implodeArray WHERE $conColumn='$conValue'";
        $res = mysqli_query($this->con, $query);
        if (!$res) {
            return "Can't Update data " . mysqli_error($this->con);
        } else {
            return "true";
        }
    }

    public function delete($query) {
        $res = mysqli_query($this->con, $query);
        if (!$res) {
            return "Can't delete data " . mysqli_error($this->con);
        } else {
            return "true";
        }
    }

    public function getAutoId($prefix) {
        $uId = "";
        $q = "SELECT number FROM auto_id WHERE prefix='$prefix'";
        $result = $this->getData($q);
        $userId = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $userId[] = $row['number'];
        }
        if (strlen($userId[0]) >= 1) {
            $uId = $prefix . "00" . $userId[0];
        } elseif (strlen($userId[0]) == 2) {
            $uId = $prefix . "0" . $userId[0];
        } else {
            $uId = $prefix . $userId[0];
        }
        $userId[] = $uId;
        return $userId;
    }

    public function updateAutoId($value, $prefix) {
        $id = intval($value) + 1;
        $query = "UPDATE auto_id SET number=$id WHERE prefix='$prefix'";
        return $this->update($query);
    }

    public function execNonQuery($query) {
        $res = mysqli_query($this->con, $query);
        if (!$res) {
            return "Can't Execute Query " . mysqli_error($this->con);
        } else {
            return "true";
        }
    }

    public function execDataTable($query) {
        $res = mysqli_query($this->con, $query);
        if (!$res) {
            return "Can't Execute Query " . mysqli_error($this->con);
        } else {
            return $res;
        }
    }

    // Helper to escape data
    private function escape($value) {
        return mysqli_real_escape_string($this->con, $value);
    }
}
