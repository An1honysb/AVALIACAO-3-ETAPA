<?php
class Database {
    private $host = 'localhost';
    private $db   = 'rede';    
    private $user = 'root';    
    private $pass = '';       
    private $charset = 'utf8mb4';

    public function getConnection() {
        $dsn = "mysql:host={$this->host};dbname={$this->db};charset={$this->charset}";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];
        return new PDO($dsn, $this->user, $this->pass, $options);
    }
}

// <?php
//class Database {
//    private $host = 'sql212.infinityfree.com';
//    private $db   = 'if0_40213313_rede';   
//    private $user = 'if0_40213313';        
//    private $pass = 'MoYjnnmaO9hj';        
//    private $charset = 'utf8mb4';

    //public function getConnection() {
        //$dsn = "mysql:host={$this->host};dbname={$this->db};charset={$this->charset}";
        //$options = [
            //PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            //PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        //];
        //return new PDO($dsn, $this->user, $this->pass, $options);
    //}
//}
