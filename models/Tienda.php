<?php
class Tienda
{
    private $db;

    private $id_tienda;
    private $nombre_tienda;
    private $direcc_tienda;
    private $ciudad;
    private $estado;
    private $pais;
    private $cod_postal;
    private $terminos;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function getAll()
    {
        $stmt = $this->db->prepare("SELECT * FROM tiendas ORDER BY nombre_tienda");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM tiendas WHERE id_tienda = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($datos)
    {
        $this->asignarDatos($datos);
        $this->id_tienda = trim($datos['id_tienda']);

        $stmt = $this->db->prepare("INSERT INTO tiendas (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos)
                                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $this->id_tienda,
            $this->nombre_tienda,
            $this->direcc_tienda,
            $this->ciudad,
            $this->estado,
            $this->pais,
            $this->cod_postal,
            $this->terminos
        ]);
    }

    public function update($id, $datos)
    {
        $this->asignarDatos($datos);
        $this->id_tienda = $id;

        $stmt = $this->db->prepare("UPDATE tiendas SET nombre_tienda = ?, direcc_tienda = ?, ciudad = ?, estado = ?,
                                    pais = ?, cod_postal = ?, terminos = ? WHERE id_tienda = ?");
        return $stmt->execute([
            $this->nombre_tienda,
            $this->direcc_tienda,
            $this->ciudad,
            $this->estado,
            $this->pais,
            $this->cod_postal,
            $this->terminos,
            $this->id_tienda
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM tiendas WHERE id_tienda = ?");
        return $stmt->execute([$id]);
    }

    // validaciones antes de guardar
    public function validar($datos, $nuevo = true)
    {
        $errores = [];

        if ($nuevo) {
            if (trim($datos['id_tienda']) == '') {
                $errores[] = 'El ID de la tienda no puede estar vacio.';
            } elseif ($this->getById(trim($datos['id_tienda']))) {
                $errores[] = 'Ya existe una tienda con ese ID.';
            }
        }

        if (trim($datos['nombre_tienda']) == '') {
            $errores[] = 'El nombre de la tienda no puede estar vacio.';
        }

        if (trim($datos['direcc_tienda']) == '') {
            $errores[] = 'La direccion no puede estar vacia.';
        }

        if (trim($datos['ciudad']) == '') {
            $errores[] = 'La ciudad no puede estar vacia.';
        }

        return $errores;
    }

    private function asignarDatos($datos)
    {
        $this->nombre_tienda = trim($datos['nombre_tienda']);
        $this->direcc_tienda = trim($datos['direcc_tienda']);
        $this->ciudad = trim($datos['ciudad']);
        $this->estado = strtoupper(trim($datos['estado']));
        $this->pais = strtoupper(trim($datos['pais']));
        $this->cod_postal = trim($datos['cod_postal']);
        $this->terminos = $datos['terminos'];
    }
}
