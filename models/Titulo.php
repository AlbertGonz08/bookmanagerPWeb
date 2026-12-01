<?php
class Titulo
{
    // Conexión PDO recibida desde afuera
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Devuelve todos los títulos con el nombre de su editorial
    public function getAll(): array
    {
        $sql = "SELECT t.*, p.nombre_pub
                FROM titulos t
                LEFT JOIN publicadores p ON t.id_pub = p.id_pub
                ORDER BY t.titulo";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Devuelve un título por id (o false si no existe)
    public function getById(string $id)
    {
        $stmt = $this->db->prepare("SELECT * FROM titulos WHERE id_titulo = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // Comprueba si ya existe un id de título
    public function existe(string $id): bool
    {
        return $this->getById($id) !== false;
    }

    // Devuelve las editoriales para llenar el <select>
    public function getPublicadores(): array
    {
        $stmt = $this->db->prepare("SELECT id_pub, nombre_pub FROM publicadores ORDER BY nombre_pub");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Comprueba que la editorial exista
    public function existePublicador(string $idPub): bool
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM publicadores WHERE id_pub = :id");
        $stmt->execute([':id' => $idPub]);
        return $stmt->fetchColumn() > 0;
    }

    // Convierte un texto vacío en NULL (para los campos opcionales)
    private function aNull($valor)
    {
        return $valor === '' ? null : $valor;
    }

    // Inserta un título nuevo
    public function create(array $datos): bool
    {
        $sql = "INSERT INTO titulos
                    (id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato)
                VALUES
                    (:id_titulo, :titulo, :tipo, :id_pub, :precio, :avance, :total_ventas, :notas, :fecha_pub, :contrato)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_titulo'    => $datos['id_titulo'],
            ':titulo'       => $datos['titulo'],
            ':tipo'         => $datos['tipo'],
            ':id_pub'       => $datos['id_pub'],
            ':precio'       => $this->aNull($datos['precio']),
            ':avance'       => $this->aNull($datos['avance']),
            ':total_ventas' => $this->aNull($datos['total_ventas']),
            ':notas'        => $datos['notas'],
            // La fecha llega como Y-m-d y la columna es datetime
            ':fecha_pub'    => $datos['fecha_pub'] . ' 00:00:00',
            ':contrato'     => $datos['contrato'],
        ]);
    }

    // Actualiza un título (el id no se modifica)
    public function update(string $id, array $datos): bool
    {
        $sql = "UPDATE titulos SET
                    titulo       = :titulo,
                    tipo         = :tipo,
                    id_pub       = :id_pub,
                    precio       = :precio,
                    avance       = :avance,
                    total_ventas = :total_ventas,
                    notas        = :notas,
                    fecha_pub    = :fecha_pub,
                    contrato     = :contrato
                WHERE id_titulo = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':titulo'       => $datos['titulo'],
            ':tipo'         => $datos['tipo'],
            ':id_pub'       => $datos['id_pub'],
            ':precio'       => $this->aNull($datos['precio']),
            ':avance'       => $this->aNull($datos['avance']),
            ':total_ventas' => $this->aNull($datos['total_ventas']),
            ':notas'        => $datos['notas'],
            ':fecha_pub'    => $datos['fecha_pub'] . ' 00:00:00',
            ':contrato'     => $datos['contrato'],
            ':id'           => $id,
        ]);
    }

    // Elimina un título
    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM titulos WHERE id_titulo = :id");
        return $stmt->execute([':id' => $id]);
    }

    // Valida los datos y devuelve una lista de errores (vacía si todo está bien)
    public function validar(array $datos): array
    {
        $errores = [];

        // Campos obligatorios => [etiqueta, longitud máxima según la base de datos]
        $campos = [
            'id_titulo' => ['El ID', 6],
            'titulo'    => ['El título', 60],
            'tipo'      => ['El tipo', 15],
            'id_pub'    => ['La editorial', 4],
            'contrato'  => ['El contrato', 1],
        ];

        foreach ($campos as $campo => [$etiqueta, $max]) {
            $valor = $datos[$campo] ?? '';
            if ($valor === '') {
                $errores[] = "$etiqueta no puede estar vacío.";
            } elseif (mb_strlen($valor) > $max) {
                $errores[] = "$etiqueta no puede pasar de $max caracteres.";
            }
        }

        // La editorial debe existir en la tabla publicadores
        if ($datos['id_pub'] !== '' && !$this->existePublicador($datos['id_pub'])) {
            $errores[] = 'La editorial seleccionada no existe.';
        }

        // Precio y avance: opcionales, pero si vienen deben ser números no negativos
        foreach (['precio' => 'El precio', 'avance' => 'El avance'] as $campo => $etiqueta) {
            $valor = $datos[$campo];
            if ($valor !== '' && (!is_numeric($valor) || $valor < 0)) {
                $errores[] = "$etiqueta debe ser un número mayor o igual a 0.";
            }
        }

        // Total de ventas: opcional, pero si viene debe ser un entero no negativo
        if ($datos['total_ventas'] !== '' && !ctype_digit($datos['total_ventas'])) {
            $errores[] = 'El total de ventas debe ser un número entero mayor o igual a 0.';
        }

        // Notas: opcionales, máximo 255 caracteres
        if (mb_strlen($datos['notas']) > 255) {
            $errores[] = 'Las notas no pueden pasar de 255 caracteres.';
        }

        // Fecha obligatoria con formato Y-m-d
        $fecha = DateTime::createFromFormat('Y-m-d', $datos['fecha_pub']);
        if (!$fecha || $fecha->format('Y-m-d') !== $datos['fecha_pub']) {
            $errores[] = 'La fecha de publicación no es válida.';
        }

        return $errores;
    }
}