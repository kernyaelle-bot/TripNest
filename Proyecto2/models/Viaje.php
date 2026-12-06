
<?php

class Viaje {

    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function listar($id_usuario) {

        $sql = "SELECT viajes.*, destinos.ciudad, destinos.pais
                FROM viajes
                INNER JOIN destinos
                ON viajes.id_destino = destinos.id_destino
                WHERE viajes.id_usuario = :usuario
                ORDER BY viajes.inicio ASC";

        $stmt = $this->conexion->prepare($sql);
        $stmt->execute(['usuario' => $id_usuario]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function obtenerDestino($ciudad, $pais) {

        $sql = "INSERT INTO destinos (ciudad, pais)
                VALUES (:ciudad, :pais)
                ON DUPLICATE KEY UPDATE
                id_destino = LAST_INSERT_ID(id_destino)";

        $stmt = $this->conexion->prepare($sql);

        $stmt->execute([
            'ciudad' => $ciudad,
            'pais' => $pais
        ]);

        return $this->conexion->lastInsertId();
    }

    public function crear($id_usuario, $titulo, $ciudad,
                          $pais, $inicio, $fin) {

        $this->conexion->beginTransaction();

        try {

            $id_destino = $this->obtenerDestino($ciudad, $pais);

            $sql = "INSERT INTO viajes
                    (id_usuario, id_destino, titulo, inicio, fin)
                    VALUES
                    (:usuario, :destino, :titulo, :inicio, :fin)";

            $stmt = $this->conexion->prepare($sql);

            $stmt->execute([
                'usuario' => $id_usuario,
                'destino' => $id_destino,
                'titulo' => $titulo,
                'inicio' => $inicio,
                'fin' => $fin
            ]);

            $this->conexion->commit();

        } catch (Throwable $e) {

            $this->conexion->rollBack();
            throw $e;
        }
    }

    public function editar($id_viaje, $id_usuario, $titulo,
                           $ciudad, $pais, $inicio, $fin) {

        $this->conexion->beginTransaction();

        try {

            $sql = "SELECT id_viaje FROM viajes
                    WHERE id_viaje = :viaje
                    AND id_usuario = :usuario
                    FOR UPDATE";

            $stmt = $this->conexion->prepare($sql);

            $stmt->execute([
                'viaje' => $id_viaje,
                'usuario' => $id_usuario
            ]);

            if (!$stmt->fetch()) {
                $this->conexion->rollBack();
                return false;
            }

            $sql = "SELECT COUNT(*) FROM actividades
                    WHERE id_viaje = :viaje
                    AND (fecha < :inicio OR fecha > :fin)";

            $stmt = $this->conexion->prepare($sql);

            $stmt->execute([
                'viaje' => $id_viaje,
                'inicio' => $inicio,
                'fin' => $fin
            ]);

            if ($stmt->fetchColumn() > 0) {
                $this->conexion->rollBack();
                throw new DomainException(
                    'Hay actividades fuera de las nuevas fechas.'
                );
            }

            $id_destino = $this->obtenerDestino($ciudad, $pais);

            $sql = "UPDATE viajes
                    SET titulo = :titulo,
                        id_destino = :destino,
                        inicio = :inicio,
                        fin = :fin
                    WHERE id_viaje = :viaje
                    AND id_usuario = :usuario";

            $stmt = $this->conexion->prepare($sql);

            $stmt->execute([
                'titulo' => $titulo,
                'destino' => $id_destino,
                'inicio' => $inicio,
                'fin' => $fin,
                'viaje' => $id_viaje,
                'usuario' => $id_usuario
            ]);

            $this->conexion->commit();

            return true;

        } catch (Throwable $e) {

            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }

            throw $e;
        }
    }

    public function eliminar($id_viaje, $id_usuario) {

        $sql = "DELETE FROM viajes
                WHERE id_viaje = :viaje
                AND id_usuario = :usuario";

        $stmt = $this->conexion->prepare($sql);

        $stmt->execute([
            'viaje' => $id_viaje,
            'usuario' => $id_usuario
        ]);

        return $stmt->rowCount() > 0;
    }
}
