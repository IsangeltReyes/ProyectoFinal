<?php
class Titulo
{
    private $db;

    private $id_titulo;
    private $titulo;
    private $tipo;
    private $id_pub;
    private $precio;
    private $avance;
    private $total_ventas;
    private $notas;
    private $fecha_pub;
    private $contrato;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function getAll()
    {
        $stmt = $this->db->prepare("SELECT titulos.*, publicadores.nombre_pub FROM titulos
                                    LEFT JOIN publicadores ON titulos.id_pub = publicadores.id_pub
                                    ORDER BY titulos.titulo");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT titulos.*, publicadores.nombre_pub FROM titulos
                                    LEFT JOIN publicadores ON titulos.id_pub = publicadores.id_pub
                                    WHERE titulos.id_titulo = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // carga las editoriales para el select
    public function getPublicadores()
    {
        $stmt = $this->db->prepare("SELECT id_pub, nombre_pub FROM publicadores ORDER BY nombre_pub");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create($datos)
    {
        $this->asignarDatos($datos);
        $this->id_titulo = strtoupper(trim($datos['id_titulo']));

        $stmt = $this->db->prepare("INSERT INTO titulos (id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato)
                                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $this->id_titulo,
            $this->titulo,
            $this->tipo,
            $this->id_pub,
            $this->precio,
            $this->avance,
            $this->total_ventas,
            $this->notas,
            $this->fecha_pub,
            $this->contrato
        ]);
    }

    public function update($id, $datos)
    {
        $this->asignarDatos($datos);
        $this->id_titulo = $id;

        $stmt = $this->db->prepare("UPDATE titulos SET titulo = ?, tipo = ?, id_pub = ?, precio = ?, avance = ?,
                                    total_ventas = ?, notas = ?, fecha_pub = ?, contrato = ? WHERE id_titulo = ?");
        return $stmt->execute([
            $this->titulo,
            $this->tipo,
            $this->id_pub,
            $this->precio,
            $this->avance,
            $this->total_ventas,
            $this->notas,
            $this->fecha_pub,
            $this->contrato,
            $this->id_titulo
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM titulos WHERE id_titulo = ?");
        return $stmt->execute([$id]);
    }

    // validaciones antes de guardar
    public function validar($datos, $nuevo = true)
    {
        $errores = [];

        if ($nuevo) {
            if (trim($datos['id_titulo']) == '') {
                $errores[] = 'El ID del titulo no puede estar vacio.';
            } elseif ($this->getById(strtoupper(trim($datos['id_titulo'])))) {
                $errores[] = 'Ya existe un titulo con ese ID.';
            }
        }

        if (trim($datos['titulo']) == '') {
            $errores[] = 'El titulo no puede estar vacio.';
        }

        if (trim($datos['tipo']) == '') {
            $errores[] = 'El tipo no puede estar vacio.';
        }

        if ($datos['id_pub'] == '') {
            $errores[] = 'Debe seleccionar una editorial.';
        }

        if ($datos['precio'] != '' && !is_numeric($datos['precio'])) {
            $errores[] = 'El precio debe ser un numero.';
        } elseif ($datos['precio'] != '' && $datos['precio'] < 0) {
            $errores[] = 'El precio no puede ser negativo.';
        }

        if ($datos['avance'] != '' && $datos['avance'] < 0) {
            $errores[] = 'El avance no puede ser negativo.';
        }

        if ($datos['total_ventas'] != '' && $datos['total_ventas'] < 0) {
            $errores[] = 'El total de ventas no puede ser negativo.';
        }

        if ($datos['fecha_pub'] == '') {
            $errores[] = 'La fecha de publicacion no puede estar vacia.';
        }

        return $errores;
    }

    private function asignarDatos($datos)
    {
        $this->titulo = trim($datos['titulo']);
        $this->tipo = trim($datos['tipo']);
        $this->id_pub = $datos['id_pub'];
        // si vienen vacios se guardan como NULL
        $this->precio = $datos['precio'] == '' ? null : $datos['precio'];
        $this->avance = $datos['avance'] == '' ? null : $datos['avance'];
        $this->total_ventas = $datos['total_ventas'] == '' ? null : $datos['total_ventas'];
        $this->notas = trim($datos['notas']);
        $this->fecha_pub = $datos['fecha_pub'];
        $this->contrato = $datos['contrato'];
    }
}
