<?php
namespace App;

use App\Database;
use PDO;

class Products extends Database {
    
    /**
     * Retrieves all products or based on status
     * @param string $status (ppending, processing, shipped, complete)
     * @return array
     */
    public function getProducts(string $status = "") : Array {

        $sql = !empty($status) ? "SELECT * FROM products WHERE status = " . $status : "SELECT * FROM products";
        $stmt = $GLOBALS['pdo']->prepare($sql);

        $stmt->execute();

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $result;
    }

    /**
     * Retrieves all collection or based on privacy
     * @param string $privacy (public, private)
     * @return array
     */
    public function getCollections(string $privacy = "") : Array {

        $sql = !empty($privacy) ? "SELECT * FROM collections WHERE privacy = " . $privacy : "SELECT * FROM collections";
        $stmt = $GLOBALS['pdo']->prepare($sql);

        $stmt->execute();

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $result;
    }
}