class ProduitModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function fiche_produit($id) {
        $req = $this->db->prepare('SELECT * FROM produit WHERE id = ?');
        $req->execute([$id]);
        return $req->fetch();
    }
}