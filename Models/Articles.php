<?php
class Articles {
    private $conn;
    private $table = 'articles';

    public $id;
    public $titre;
    public $prix;
    public $categorie;
    public $image;
    public $date_publication;

    public function __construct($db) {
        $this->conn = $db;
    }

    
    public function getAll() {
        $query = 'SELECT * FROM ' . $this->table . ' ORDER BY date_publication DESC';
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getById($id) {
        $query = 'SELECT * FROM ' . $this->table . ' WHERE id = :id LIMIT 1';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->id = $row['id'];
            $this->titre = $row['titre'];
            $this->prix = $row['prix'];
            $this->categorie = $row['categorie'];
            $this->image = $row['image'];
            $this->date_publication = $row['date_publication'];
            return true;
        }
        return false;
    }

   
    public function create() {
        $query = 'INSERT INTO ' . $this->table . ' 
                  (titre, prix, categorie, image, date_publication) 
                  VALUES (:titre, :prix, :categorie, :image, :date_publication)';

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':titre', $this->titre);
        $stmt->bindParam(':prix', $this->prix);
        $stmt->bindParam(':categorie', $this->categorie);
        $stmt->bindParam(':image', $this->image);
        $stmt->bindParam(':date_publication', $this->date_publication);

        return $stmt->execute();
    }

    public function update() {
        $query = 'UPDATE ' . $this->table . ' 
                  SET titre = :titre, 
                      prix = :prix, 
                      categorie = :categorie, 
                      image = :image 
                  WHERE id = :id';

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':titre', $this->titre);
        $stmt->bindParam(':prix', $this->prix);
        $stmt->bindParam(':categorie', $this->categorie);
        $stmt->bindParam(':image', $this->image);
        $stmt->bindParam(':id', $this->id);

        return $stmt->execute();
    }

    
    public function delete() {
        $query = 'DELETE FROM ' . $this->table . ' WHERE id = :id';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        return $stmt->execute();
    }

    
    public function uploadImage($file) {
        $target_dir = __DIR__ . '/../uploads/';

        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $new_filename = uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $new_filename;

        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($file_extension, $allowed_types)) {
            return false;
        }

        if ($file['size'] > 5 * 1024 * 1024) { 
            return false;
        }

        if(move_uploaded_file($file['tmp_name'], $target_file)) {
            return $new_filename;
        }

        return false;
    }
    public function getLatest($limit = 4) {
    $query = "SELECT * FROM " . $this->table . "
              ORDER BY date_publication DESC
              LIMIT :limit";

    $stmt = $this->conn->prepare($query);
    $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt;
}

}
?>
