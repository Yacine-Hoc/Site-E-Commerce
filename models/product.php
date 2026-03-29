public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if($row) {
            $this->nom = $row['nom'];
            $this->prix = $row['prix'];
            $this->image = $row['image']; // On récupère le nom de l'image
            $this->stock = $row['stock'];
            return true;
        }
        return false;
    }