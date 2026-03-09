<?php
require_once __DIR__ . "/Database.php";

class Users extends Database
{
    // 新規ユーザー登録（サインアップ）
    public function store($request)
    {
        $first_name = $request['first_name'];
        $last_name  = $request['last_name'];
        $username   = $request['username'];
        $password   = $request['password'];

        // パスワードを暗号化
        $password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (`first_name`, `last_name`, `username`, `password`) 
                VALUES ('$first_name', '$last_name', '$username', '$password')";

        if ($this->conn->query($sql)) {
            header('location: ../views'); // ログイン画面へ
            exit;
        } else {
            die("Error creating user: " . $this->conn->error);
        }
    }

    // ログイン処理
    public function login($request)
    {
        $username = $request['username'];
        $password = $request['password'];

        $sql = "SELECT * FROM users WHERE username = '$username'";
        $result = $this->conn->query($sql);

        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            
            // パスワードの照合
            if (password_verify($password, $user['password'])) {
                session_start();
                $_SESSION['id']        = $user['id'];
                $_SESSION['username']  = $user['username'];
                $_SESSION['full_name'] = $user['first_name'] . " " . $user['last_name'];

                header('location: ../views/dashboard.php');
                exit;
            } else {
                die('Password is incorrect');
            }
        } else {
            die("Username not found.");
        }
    }

    // ログアウト処理
    public function logout()
    {
        session_start();
        session_unset();
        session_destroy();

        header('location: ../views');
        exit;
    }

    // 全ユーザー取得（管理用）
    public function getAllUsers()
    {
        $sql = "SELECT id, first_name, last_name, username, photo FROM users";
        if ($result = $this->conn->query($sql)) {
            return $result;
        } else {
            die("Error retrieving all users: " . $this->conn->error);
        }
    }

    // 特定のユーザー情報を取得
    public function getUser()
    {
        if (session_status() == PHP_SESSION_NONE) { session_start(); }
        $id = $_SESSION['id']; // session内のキーを'id'に統一

        $sql = "SELECT * FROM users WHERE id = $id";
        if ($result = $this->conn->query($sql)) {
            return $result->fetch_assoc();
        } else {
            die("Error retrieving the user: " . $this->conn->error);
        }
    }

    // プロフィール更新（名前・ユーザー名・写真）
    public function update($request, $files)
    {
        if (session_status() == PHP_SESSION_NONE) { session_start(); }
        $id         = $_SESSION['id'];
        $first_name = $request['first_name'];
        $last_name  = $request['last_name'];
        $username   = $request['username'];

        // 1. 基本情報の更新
        $sql = "UPDATE users SET first_name = '$first_name', last_name = '$last_name', username = '$username' 
                WHERE id = $id";

        if ($this->conn->query($sql)) {
            // セッション情報の更新
            $_SESSION['username']  = $username;
            $_SESSION['full_name'] = "$first_name $last_name";

            // 2. 写真があれば更新
            if (!empty($files['photo']['name'])) {
                $photo       = $files['photo']['name'];
                $tmp_photo   = $files['photo']['tmp_name'];
                $destination = "../assets/images/$photo";

                $sql_photo = "UPDATE users SET photo = '$photo' WHERE id = $id";
                if ($this->conn->query($sql_photo)) {
                    if (move_uploaded_file($tmp_photo, $destination)) {
                        // 成功
                    } else {
                        die("Error moving the photo.");
                    }
                }
            }
            header('location: ../views/dashboard.php');
            exit;
        } else {
            die("Error updating your account: " . $this->conn->error);
        }
    }

    // アカウント削除
    public function delete()
    {
        if (session_status() == PHP_SESSION_NONE) { session_start(); }
        $id = $_SESSION['id'];

        // SELECTではなくDELETEに変更
        $sql = "DELETE FROM users WHERE id = $id";

        if ($this->conn->query($sql)) {
            $this->logout(); // 削除したらログアウトさせてログイン画面へ
        } else {
            die('Error deleting your account: ' . $this->conn->error);
        }
    }
}