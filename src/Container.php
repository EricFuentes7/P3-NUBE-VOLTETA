<?php

class Container extends \Emeset\Container {

    private \Models\Db $db;

    public function __construct(array $config)
    {
        parent::__construct($config);
        //echo "Creant connexió a la base de dades amb: " . $this->config["db"]["user"] . "@" . $this->config["db"]["host"] . ":" . $this->config["db"]["port"] . "/" . $this->config["db"]["dbname"] . "\n";
        $this->db = $this->Db();
    }

    public function Rates() : \Models\Rates
    {
        return new \Models\Rates($this->db);
    }

    public function Bicycles() : \Models\Bicycles
    {
        return new \Models\Bicycles($this->db);
    }

    public function RentalHistory() : \Models\RentalHistory
    {
        return new \Models\RentalHistory($this->db);
    }

    public function SignIn() : \Models\SignIn
    {
        return new \Models\SignIn($this->db);
    }

    public function SignUp() : \Models\SignUp
    {
        return new \Models\SignUp($this->db);
    }

    public function Reservations() : \Models\Reservations
    {
        return new \Models\Reservations($this->db);
    }
    public function Profile() : \Models\Profile
    {
        return new \Models\Profile($this->db);
    }

    public function Cancellation() : \Models\Cancellation 
    {
    return new \Models\Cancellation($this->db);
    }

    public function Rating() : \Models\Rating
    {
        return new \Models\Rating($this->db);
    }

    public function Users() : \Models\Users
    {
        return new \Models\Users($this->db);
    }

    public function PointsOfInterest(): \Models\PointsOfInterest
    {
        return new \Models\PointsOfInterest($this->db);
    }

    public function Incidence(): \Models\Incidence
    {
        return new \Models\Incidence($this->db);
    }


    public function Db() : \Models\Db
    {
        return new \Models\Db(
            $this->config["db"]["user"], 
            $this->config["db"]["password"],
            $this->config["db"]["dbname"],
            $this->config["db"]["host"],
            $this->config["db"]["port"]
        );
    }
    
    
}
