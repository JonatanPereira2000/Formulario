<?php

namespace model;

class Usuario
{
    private ?int $id_usuario;
    private ?string $username;
    private ?string $email;
    private ?string $password;

    public function __construct(?int $id_usuario, ?string $username, ?string $email, ?string $password)
    {
        $this->id_usuario = $id_usuario;
        $this->username = $username;
        $this->email = $email;
        $this->password = $password;
    }

    public function getId_usuario()
    {
        return $this->id_usuario;
    }

    public function getUsername()
    {
        return $this->username;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function getPassword()
    {
        return $this->password;
    }

    public function buscarUsuarios()
    {
        try {
            $pdo = new \PDO('mysql:host=localhost; dbname=Nova_conta', 'root', 'admin');
            $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
            $sql = "SELECT * FROM USUARIOS";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();

            $resultado = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            return $resultado;
        } catch (\PDOException $e) {
            die("Erro ao buscar usuários: " . $e->getMessage());
            $e->getMessage();
        }
    }

    public function cadastrarUsuario()
    {
        $pdo = new \PDO('mysql:host=localhost; dbname=Nova_conta', 'root', 'admin');

        $stmt = $pdo->prepare('INSERT INTO USUARIOS (username, email, password) VALUES (:username, :email, :password)');
        $stmt->bindParam(':username', $this->username);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':password', $this->password);
        return $stmt->execute();
    }
}
