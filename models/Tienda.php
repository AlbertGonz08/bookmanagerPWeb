<?php
class Tienda
{
    // Conexión PDO recibida desde afuera
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Devuelve todas las tiendas
    public function getAll(): array
    {
        $stmt = $this->db->prepare("SELECT * FROM tiendas ORDER BY nombre_tienda");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Devuelve una tienda por id (o false si no existe)
    public function getById(string $id)
    {
        $stmt = $this->db->prepare("SELECT * FROM tiendas WHERE id_tienda = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // Comprueba si ya existe un id (para no repetir la clave primaria)
    public function existe(string $id): bool
    {
        return $this->getById($id) !== false;
    }

    // Inserta una tienda nueva
    public function create(array $datos): bool
    {
        $sql = "INSERT INTO tiendas
                    (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos)
                VALUES
                    (:id_tienda, :nombre_tienda, :direcc_tienda, :ciudad, :estado, :pais, :cod_postal, :terminos)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_tienda'     => $datos['id_tienda'],
            ':nombre_tienda' => $datos['nombre_tienda'],
            ':direcc_tienda' => $datos['direcc_tienda'],
            ':ciudad'        => $datos['ciudad'],
            ':estado'        => $datos['estado'],
            ':pais'          => $datos['pais'],
            ':cod_postal'    => $datos['cod_postal'],
            ':terminos'      => $datos['terminos'],
        ]);
    }

    // Actualiza una tienda (el id no se modifica)
    public function update(string $id, array $datos): bool
    {
        $sql = "UPDATE tiendas SET
                    nombre_tienda = :nombre_tienda,
                    direcc_tienda = :direcc_tienda,
                    ciudad        = :ciudad,
                    estado        = :estado,
                    pais          = :pais,
                    cod_postal    = :cod_postal,
                    terminos      = :terminos
                WHERE id_tienda = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nombre_tienda' => $datos['nombre_tienda'],
            ':direcc_tienda' => $datos['direcc_tienda'],
            ':ciudad'        => $datos['ciudad'],
            ':estado'        => $datos['estado'],
            ':pais'          => $datos['pais'],
            ':cod_postal'    => $datos['cod_postal'],
            ':terminos'      => $datos['terminos'],
            ':id'            => $id,
        ]);
    }

    // Elimina una tienda
    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM tiendas WHERE id_tienda = :id");
        return $stmt->execute([':id' => $id]);
    }

    // Valida los datos y devuelve una lista de errores (vacía si todo está bien)
    public function validar(array $datos): array
    {
        $errores = [];

        // Campo => [etiqueta, longitud máxima según la base de datos]
        $campos = [
            'id_tienda'     => ['El ID', 4],
            'nombre_tienda' => ['El nombre', 40],
            'direcc_tienda' => ['La dirección', 40],
            'ciudad'        => ['La ciudad', 15],
            'estado'        => ['El estado', 2],
            'pais'          => ['El país', 3],
            'cod_postal'    => ['El código postal', 5],
            'terminos'      => ['Los términos', 6],
        ];

        foreach ($campos as $campo => [$etiqueta, $max]) {
            $valor = $datos[$campo] ?? '';
            if ($valor === '') {
                $errores[] = "$etiqueta no puede estar vacío.";
            } elseif (mb_strlen($valor) > $max) {
                $errores[] = "$etiqueta no puede pasar de $max caracteres.";
            }
        }

        return $errores;
    }
}