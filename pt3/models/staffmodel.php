<?php

class StaffModel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function readAll() {
        $sql = "SELECT * FROM tbl_staffs_a210467 ORDER BY fld_staff_num ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $rows;
    }

    public function create($data) {
        $sql = "INSERT INTO tbl_staffs_a210467
                (fld_staff_num, fld_staff_name, fld_staff_phone, fld_staff_email, fld_staff_password, fld_staff_role)
                VALUES
                (:staff_num, :staff_name, :staff_phone, :staff_email, :staff_password, :staff_role)";

        $stmt = $this->db->prepare($sql);

        $staff_num      = $data['staff_num'];
        $staff_name     = $data['staff_name'];
        $staff_phone    = $data['staff_phone'];
        $staff_email    = $data['staff_email'];
        $staff_password = md5($data['staff_password']);
        $staff_role     = $data['staff_role'];

        $stmt->bindValue(':staff_num',      $staff_num,      PDO::PARAM_STR);
        $stmt->bindValue(':staff_name',     $staff_name,     PDO::PARAM_STR);
        $stmt->bindValue(':staff_phone',    $staff_phone,    PDO::PARAM_STR);
        $stmt->bindValue(':staff_email',    $staff_email,    PDO::PARAM_STR);
        $stmt->bindValue(':staff_password', $staff_password, PDO::PARAM_STR);
        $stmt->bindValue(':staff_role',     $staff_role,     PDO::PARAM_STR);

        $result = $stmt->execute();

        return $result;
    }

    public function readById($id) {
        $sql = "SELECT * FROM tbl_staffs_a210467 WHERE fld_staff_num = :staff_num";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':staff_num', $id, PDO::PARAM_STR);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row;
    }

    public function verifyLogin($email, $password) {
        $sql = "SELECT * FROM tbl_staffs_a210467 WHERE fld_staff_email = :staff_email AND fld_staff_password = :staff_password";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':staff_email',    $email,          PDO::PARAM_STR);
        $stmt->bindValue(':staff_password', md5($password),  PDO::PARAM_STR);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row;
    }

    public function update($data) {
        $original_staff_num = $data['original_staff_num'];
        $new_staff_num      = $data['staff_num'];
        $staff_name         = $data['staff_name'];
        $staff_phone        = $data['staff_phone'];
        $staff_email        = $data['staff_email'];
        $staff_role         = $data['staff_role'];
        $has_password       = isset($data['staff_password']) && $data['staff_password'] !== '';

        if ($has_password) {
            $sql = "UPDATE tbl_staffs_a210467
                    SET fld_staff_num = :new_staff_num,
                        fld_staff_name = :staff_name,
                        fld_staff_phone = :staff_phone,
                        fld_staff_email = :staff_email,
                        fld_staff_password = :staff_password,
                        fld_staff_role = :staff_role
                    WHERE fld_staff_num = :original_staff_num";
        } else {
            $sql = "UPDATE tbl_staffs_a210467
                    SET fld_staff_num = :new_staff_num,
                        fld_staff_name = :staff_name,
                        fld_staff_phone = :staff_phone,
                        fld_staff_email = :staff_email,
                        fld_staff_role = :staff_role
                    WHERE fld_staff_num = :original_staff_num";
        }

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':original_staff_num', $original_staff_num, PDO::PARAM_STR);
        $stmt->bindValue(':new_staff_num',      $new_staff_num,      PDO::PARAM_STR);
        $stmt->bindValue(':staff_name',         $staff_name,         PDO::PARAM_STR);
        $stmt->bindValue(':staff_phone',        $staff_phone,        PDO::PARAM_STR);
        $stmt->bindValue(':staff_email',        $staff_email,        PDO::PARAM_STR);
        $stmt->bindValue(':staff_role',         $staff_role,         PDO::PARAM_STR);

        if ($has_password) {
            $stmt->bindValue(':staff_password', md5($data['staff_password']), PDO::PARAM_STR);
        }

        $result = $stmt->execute();

        return $result;
    }

    public function delete($id) {
        $sql = "DELETE FROM tbl_staffs_a210467 WHERE fld_staff_num = :staff_num";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':staff_num', $id, PDO::PARAM_STR);
        $result = $stmt->execute();
        return $result;
    }
}

?>