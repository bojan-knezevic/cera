<?php

namespace App;

class User extends Account {

    private string $id;
    private string $name;
    private string $email;
    private bool $admin;
    private string $phone; 
    private string $address;
    
    public function __construct(string $id, string $name, string $email, bool $admin, string $phone, string $address)
    {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->admin = $admin;
        $this->phone = $phone; 
        $this->address = $address;
    }

}

