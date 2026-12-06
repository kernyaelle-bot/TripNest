
<?php

class Actividad {

    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function obtenerViaje($id_viaje, $id_usuario, $bloquear = false) {

        $sql = "SELECT viajes.*, destinos.ciudad, destinos.pais
                FROM viajes
                INNER JOIN destinos
                ON viajes.id_destino = destinos.id_destino
                WHERE viajes.id_viaje = :viaje
                AND viajes.id_usuario = :usuario";

        if ($bloquear) {
            $sql .= " FOR UPDATE";
        }

        $stmt = $this->conexion->prepare($sql);

        $stmt->execute([
            'viaje' => $id_viaje,
            'usuario' => $id_usuario
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function listar($id_viaje, $id_usuario) {

        $sql = "SELECT actividades.*
                FROM actividades
                INNER JOIN viajes
                ON actividades.id_viaje = viajes.id_viaje
                WHERE actividades.id_viaje = :viaje
                AND viajes.id_usuario = :usuario
                ORDER BY fecha ASC, hora ASC, id_actividad ASC";

        $stmt = $this->conexion->prepare($sql);

        $stmt->execute([
            'viaje' => $id_viaje,
            'usuario' => $id_usuario
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function guardar($accion, $id_actividad, $id_viaje,
                            $id_usuario, $nombre, $fecha,
                            $hora, $lugar, $notas) {

        $this->conexion->beginTransaction();

        try {

            $viaje = $this->obtenerViaje(
                $id_viaje, $id_usuario, true
            );

            if (!$viaje) {
                throw new DomainException("Viaje no encontrado.");
            }

            if ($fecha < $viaje['inicio'] || $fecha > $viaje['fin']) {

                throw new DomainException(
                    "La actividad debe estar dentro de las fechas del viaje."
                );
            }

            $datos = [
                'viaje' => $id_viaje,
                'nombre' => $nombre,
                'fecha' => $fecha,
                'hora' => $hora,
                'lugar' => $lugar,
                'notas' => $notas
            ];

            if ($accion === 'crear') {

                $sql = "INSERT INTO actividades
                        (id_viaje, nombre, fecha, hora, lugar, notas)
                        VALUES
                        (:viaje, :nombre, :fecha, :hora, :lugar, :notas)";

            } else {

                $sql = "SELECT id_actividad FROM actividades
                        WHERE id_actividad = :actividad
                        AND id_viaje = :viaje";

                $stmt = $this->conexion->prepare($sql);

                $stmt->execute([
                    'actividad' => $id_actividad,
                    'viaje' => $id_viaje
                ]);

                if (!$stmt->fetch()) {
                    throw new DomainException("Actividad no encontrada.");
                }

                $sql = "UPDATE actividades
                        SET nombre = :nombre,
                            fecha = :fecha,
                            hora = :hora,
                            lugar = :lugar,
                            notas = :notas
                        WHERE id_actividad = :actividad
                        AND id_viaje = :viaje";

                $datos['actividad'] = $id_actividad;
            }

            $stmt = $this->conexion->prepare($sql);
            $stmt->execute($datos);

            $this->conexion->commit();

        } catch (Throwable $e) {

            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }

            throw $e;
        }
    }

    public function eliminar($id_actividad, $id_viaje, $id_usuario) {

        $sql = "DELETE actividades FROM actividades
                INNER JOIN viajes
                ON actividades.id_viaje = viajes.id_viaje
                WHERE actividades.id_actividad = :actividad
                AND actividades.id_viaje = :viaje
                AND viajes.id_usuario = :usuario";

        $stmt = $this->conexion->prepare($sql);

        $stmt->execute([
            'actividad' => $id_actividad,
            'viaje' => $id_viaje,
            'usuario' => $id_usuario
        ]);

        return $stmt->rowCount() > 0;
    }
}
