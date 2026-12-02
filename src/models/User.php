<?php
class User
{
    private $id, $login, $email;

    public function __construct($id, $login, $email)
    {
        $this->id = $id;
        $this->login = $login;
        $this->email = $email;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getLogin()
    {
        return $this->login;
    }

    public function getEmail()
    {
        return $this->email;
    }
}