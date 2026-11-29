<?php
namespace App;

use PDO;

require_once 'config.php';

class Database
{
    /** Function tries to connect to database using PDO.
     * @param string $dsn
     * @param array $pdoOptions
     * @return PDO
     **/
    function connect(string $dsn, array $pdoOptions): PDO
    {
        try {
            $pdo = new PDO($dsn, PARAMS['USER'], PARAMS['PASSWORD'], $pdoOptions);
        } catch (\PDOException $e) {
            var_dump($e->getCode());
            throw new \PDOException($e->getMessage());
        }

        return $pdo;
    }

    /**
     * Function checks if a user with the same e-mail already exist in the database
     * @param string $email
     * @return bool 
     */
    public function checkUser(string $email): bool {
        $stmt = $GLOBALS['pdo'] ->prepare("SELECT id FROM users WHERE email = ?");

        $stmt ->execute([$email]);
        $result = $stmt -> fetch(PDO::FETCH_ASSOC);

        return !empty($result);
    }

    /**
     * Adds user to database based on input
     * @param string $firstName
     * @param string $lastName
     * @param string $email
     * @param string $password
     * @param string $address
     * @param string $phone
     * @param string $key
     * @return void
     */
    public function addUser
    (
        string $firstName,
        string $lastName,
        string $email,
        string $password,
        string $address, 
        string $phone,
        string $key
    ): void
    {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $GLOBALS['pdo']->prepare("
                                INSERT INTO users (first_name, last_name, email, address,  phone, password, user_key) 
                                VALUES (?, ?, ?, ?, ?, ?, ?)
                                ");
        $stmt->execute([
            $firstName,
            $lastName,
            $email,
            $address, 
            $phone,
            $hashedPassword,
            $key
        ]);
    }
    public function getNumberOfUsers(): int
    {
        $stmt = $GLOBALS["pdo"] -> prepare("SELECT * FROM users"); 

        $stmt->execute();

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return count($result);
    }

    /**
     * @param $table
     * @param $column
     * @param $value
     * @return bool
     */
    public function deleteQuery($table, $column, $value): bool
    {
        $stmt = $GLOBALS['pdo']->prepare("DELETE FROM " . $table . " WHERE " . $column . " = ?");
        $stmt->execute([$value]);

        return $stmt->rowCount() > 0;
    }

    /**
     * @param string $type
     * @param string $searchInput
     * @param string $filter
     * @param int $banned
     * @param int $admin
     * @param int $verified
     * @param int $id
     * @return array
     */
    public function searchQuery
    (
        string $type,
        string $searchInput,
        string $filter = '',
        int $banned = 0,
        int $admin = 0,
        int $verified = 0,
        int $id = 0
    ): array
    {
        $query = '';
        $conditions = [];
        $params = [];
        $filter = htmlspecialchars(strip_tags($filter));

        switch ($type) {
            case 'user':
                $query = "SELECT * FROM users f";
                if (!empty($admin)) {
                    $conditions[] = "f.admin = ?";
                    $params[] = 1;
                }
                if (!empty($banned)) {
                    $conditions[] = "f.banned = ?";
                    $params[] = 1;
                }
                $conditions[] = $filter . " LIKE ?";
                $params[] = "%" . $searchInput . "%";
                break;
            case 'city':
                $query = "SELECT * FROM cities f ";
                $conditions[] = "f.city_name LIKE ?";
                $params[] = "%" . $searchInput . "%";
                break;
            case 'category':
                $query = "SELECT * FROM categories f ";
                $conditions[] = "f.category_name LIKE ?";
                $params[] = "%" . $searchInput . "%";
                break;
            case 'sight':
                $template = "SELECT s.sight_id AS sight_id,s.org_id AS org_id, s.sight_name AS sight_name, s.description AS description, 
                                s.photo AS photo, s.category_id AS category_id, s.latitude AS latitude, s.longitude AS longitude, 
                                s.address AS address,s.city_id AS city_id, s.popularity AS popularity FROM sights s ";
                $query = match ($filter)
                {
                    "organisation" => $template . "INNER JOIN organisations o ON s.org_id = o.org_id WHERE o.org_name LIKE ?",
                    "city" => $template . "INNER JOIN cities c ON s.city_id = c.city_id WHERE c.city_name LIKE ?",
                    "category" => $template . "INNER JOIN categories c ON s.category_id = c.category_id WHERE c.category_name LIKE ?",
                    default => "SELECT * FROM sights WHERE " . $filter . " LIKE ?"
                };
                $params[] = "%" . $searchInput . "%";
                break;
            case 'org-sight':
                $query = "SELECT f.* FROM sights f INNER JOIN organisations o ON f.org_id = o.org_id";
                $conditions[] = "f.sight_name LIKE ?";
                $params[] = "%" . $searchInput . "%";
                $conditions[] = "o.org_id = ?";
                $params[] = $id;
                break;
            case 'tour-sight':
                $query = "SELECT * FROM sights f ";
                $conditions[] = "f.org_id = ?";
                $params[] = $filter;
                $conditions[] = "f.sight_name LIKE ?";
                $params[] = "%" . $searchInput . "%";
                break;
            case 'tour':
                $sql = match ($filter)
                {
                    "user" => "SELECT * FROM custom_tours t INNER JOIN users u ON t.user_id = u.user_id WHERE u.username LIKE ? ORDER BY u.username",
                    "country" => "SELECT * FROM custom_tours WHERE country LIKE ? ORDER BY country",
                    default => "SELECT * FROM custom_tours WHERE tour_name LIKE ? ORDER BY tour_name"
                };
                $stmt = $GLOBALS['pdo']->prepare($sql);
                $stmt->execute(["%" . $searchInput . "%"]);
                break;
            case 'favourites':
                $stmt = $GLOBALS['pdo']->prepare(
                    "SELECT * FROM favorites f INNER JOIN sights s ON 
            f.sight_id = s.sight_id AND user_id = ? AND s.sight_name LIKE ?"
                );
                $stmt->execute([$id, "%" . $searchInput . "%"]);
                break;
            case 'archive':
                $stmt = $GLOBALS['pdo']->prepare(
                    "SELECT * FROM custom_tours ct INNER JOIN users u ON ct.user_id = u.user_id 
                        WHERE u.user_id = ? AND ct.tour_name LIKE ? ORDER BY ct.tour_name"
                );
                $stmt->execute([$id, "%" . $searchInput . "%"]);
                break;
            case 'org':
                $query = "SELECT * FROM organisations f";
                $conditions[] = $filter . " LIKE ?";
                $params[] = "%" . $searchInput . "%";
                if (!empty($verified))
                {
                    $conditions[] = " f.verified = ?";
                    $params[] = 1;
                }
                if (!empty($banned))
                {
                    $conditions[] = "f.hidden = ?";
                    $params[] = 1;
                }
                break;
            case 'comment':
                $query = 'SELECT f.*, s.sight_name, u.username FROM comments f 
                            INNER JOIN users u on f.user_id = u.user_id 
                            INNER JOIN sights s on s.sight_id = f.sight_id';
                if(!empty($banned))
                {
                    $conditions[] = "f.hidden = ?";
                    $params[] = 1;
                }
                $conditions[] = match ($filter)
                {
                    default => 's.sight_name LIKE ?',
                    'user' => 'u.username LIKE ?',
                };
                $params[] = "%" . $searchInput . "%";
                break;
        }
        if (!in_array($type, ['tour', 'favourites', 'archive'])) {
            if (!empty($conditions)) {
                $query .= " WHERE " . implode(" AND ", $conditions);
            }
            $stmt = $GLOBALS['pdo']->prepare($query);
            $stmt->execute($params);
        }

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * @param string $filter
     * @param string $searchInput
     * @param string $category
     * @param string $country
     * @param string $city
     * @param string $org
     * @return array|false
     */
    public function advancedSearch
    (
        string $filter,
        string $searchInput = '',
        string $category = '',
        string $country = '',
        string $city = '',
        string $org = ''
    ): array|false
    {
        $conditions = [];
        $params = [];

        switch ($filter)
        {
            case 'custom_tours':
                $template = "INNER JOIN sight_list sl ON f.tour_id = sl.tour_id INNER JOIN sights s ON sl.sight_id = s.sight_id ";
                $orgSql = "INNER JOIN organisations o ON s.org_id = o.org_id ";
                $citySql = "INNER JOIN cities c ON s.city_id = c.city_id ";
                $catSql = "INNER JOIN categories cat ON s.category_id = cat.category_id ";
                break;
            case 'sights':
                $orgSql = "INNER JOIN organisations o ON f.org_id = o.org_id ";
                $citySql = "INNER JOIN cities c ON f.city_id = c.city_id ";
                $catSql = "INNER JOIN categories cat ON f.category_id = cat.category_id ";
                break;
        }
        $query = match($filter)
        {
            "custom_tours" => "SELECT DISTINCT f.tour_id FROM " . $filter . " f ",
            "sights" => "SELECT DISTINCT f.sight_id FROM " . $filter . " f ",
        };
        if((empty($category) || empty($city) || empty($org)) && $filter === 'custom_tours')
            $query .= $template;
        if (!empty($category))
        {
            $query .= $catSql;
            $conditions[] = "cat.category_name = ? ";
            $params[] = $category;
        }
        if (!empty($city))
        {
            $query .= $citySql;
            $conditions[] = "c.city_name = ? ";
            $params[] = $city;
        }
        if (!empty($country))
        {
            $query .= ($filter === 'custom_tours' || !empty($org)) ? '' : $orgSql;
            $conditions[] = ($filter === 'custom_tours') ? "f.country = ?" : "o.country = ?";
            $params[] = $country;
        }
        if (!empty($org))
        {
            $query .= $orgSql;
            $conditions[] = "o.org_name = ?";
            $params[] = $org;
        }
        if (!empty($searchInput)) {
            $conditions[] = match($filter)
            {
                "custom_tours" => "f.tour_name LIKE ?",
                "sights" => "f.sight_name LIKE ?",
            };
            $params[] = "%" . $searchInput . "%";
        }
        if (!empty($conditions)) {
            $query .= " WHERE " . implode(" AND ", $conditions);
        }

        $stmt = $GLOBALS['pdo']->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}