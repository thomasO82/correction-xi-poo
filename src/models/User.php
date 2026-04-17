<?php 

class User extends UserRepository{
    private int $id;
    private string $email;
    private string $pseudo;
    private string $password;

    public function __construct(string $_email, string $_pseudo, string $_password, ?int $_id = 0) {
        $this->email = $_email;
        $this->pseudo = $_pseudo;
        $this->password = password_hash($_password, PASSWORD_BCRYPT);
        $this->id = $_id;
    }

    public function getId(): int {
        return $this->id;
    }

    public function setId(int $id): void {
        $this->id = $id;
    }

    public function getEmail(): string {
        return $this->email;
    }

    public function setEmail(string $email): void {
        $this->email = $email;
    }

    public function getPseudo(): string {
        return $this->pseudo;
    }

    public function setPseudo(string $pseudo): void {
        $this->pseudo = $pseudo;
    }

    public function getPassword(): string {
        return $this->password;
    }

    public function setPassword(string $password): void {
        $this->password = password_hash($password, PASSWORD_BCRYPT);
    }

}
