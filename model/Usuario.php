<?php
// =====================================================================
// MODELO: USUARIO (tabla tm_usuario)
// La clase Usuario hereda la conexión de la clase Conectar
// =====================================================================
class Usuario extends Conectar
{
    // ==========================================
    // 1. LISTAR USUARIOS ACTIVOS (con búsqueda)
    //    Filtra por nombre o nombre de sesión
    // ==========================================
    public function get_usuarios($buscar = "")
    {
        $conectar = parent::Conexion();
        parent::set_names();

        $sql = "SELECT usu_id, usu_nom, usu_sesion, fech_crea, fech_modi, est
                FROM tm_usuario
                WHERE est = 1
                AND (usu_nom LIKE ? OR usu_sesion LIKE ?)
                ORDER BY usu_id ASC";

        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, "%" . $buscar . "%");
        $sql->bindValue(2, "%" . $buscar . "%");
        $sql->execute();
        return $sql->fetchAll();
    }

    // ==========================================
    // 2. OBTENER UN USUARIO ACTIVO POR ID
    //    (no devuelve la contraseña)
    // ==========================================
    public function get_usuario_activo_x_id($usu_id)
    {
        $conectar = parent::Conexion();
        parent::set_names();

        $sql = "SELECT usu_id, usu_nom, usu_sesion, fech_crea, fech_modi, est
                FROM tm_usuario
                WHERE usu_id = ? AND est = 1";

        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $usu_id, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetchAll();
    }

    // ==========================================
    // 3. VERIFICAR SI UN NOMBRE DE SESIÓN YA EXISTE
    //    $excluir_id: se usa al editar para no compararse consigo mismo
    // ==========================================
    public function existe_sesion($usu_sesion, $excluir_id = 0)
    {
        $conectar = parent::Conexion();
        parent::set_names();

        $sql = "SELECT COUNT(*) AS total
                FROM tm_usuario
                WHERE usu_sesion = ? AND usu_id <> ?";

        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $usu_sesion);
        $sql->bindValue(2, $excluir_id, PDO::PARAM_INT);
        $sql->execute();
        $fila = $sql->fetch();
        return $fila["total"] > 0;
    }

    // ==========================================
    // 4. REGISTRAR USUARIO (INSERT)
    //    Contraseña con password_hash(), fech_crea = NOW(), est = 1
    // ==========================================
    public function insert_usuario($usu_nom, $usu_sesion, $usu_clave)
    {
        $conectar = parent::Conexion();
        parent::set_names();

        $sql = "INSERT INTO tm_usuario
                    (usu_nom, usu_sesion, usu_clave, fech_crea, fech_modi, fech_elim, est)
                VALUES (?, ?, ?, NOW(), NULL, NULL, 1)";

        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $usu_nom);
        $sql->bindValue(2, $usu_sesion);
        $sql->bindValue(3, password_hash($usu_clave, PASSWORD_DEFAULT));
        return $sql->execute();
    }

    // ==========================================
    // 5. ACTUALIZAR USUARIO (UPDATE)
    //    Si $usu_clave viene vacía se conserva la contraseña anterior
    // ==========================================
    public function update_usuario($usu_id, $usu_nom, $usu_sesion, $usu_clave = "")
    {
        $conectar = parent::Conexion();
        parent::set_names();

        if ($usu_clave !== "") {
            $sql = "UPDATE tm_usuario
                    SET usu_nom = ?, usu_sesion = ?, usu_clave = ?, fech_modi = NOW()
                    WHERE usu_id = ? AND est = 1";
            $sql = $conectar->prepare($sql);
            $sql->bindValue(1, $usu_nom);
            $sql->bindValue(2, $usu_sesion);
            $sql->bindValue(3, password_hash($usu_clave, PASSWORD_DEFAULT));
            $sql->bindValue(4, $usu_id, PDO::PARAM_INT);
        } else {
            $sql = "UPDATE tm_usuario
                    SET usu_nom = ?, usu_sesion = ?, fech_modi = NOW()
                    WHERE usu_id = ? AND est = 1";
            $sql = $conectar->prepare($sql);
            $sql->bindValue(1, $usu_nom);
            $sql->bindValue(2, $usu_sesion);
            $sql->bindValue(3, $usu_id, PDO::PARAM_INT);
        }

        return $sql->execute();
    }

    // ==========================================
    // 6. ELIMINACIÓN LÓGICA (est = 0 y fech_elim = NOW())
    //    No se elimina físicamente el registro
    // ==========================================
    public function delete_usuario($usu_id)
    {
        $conectar = parent::Conexion();
        parent::set_names();

        $sql = "UPDATE tm_usuario
                SET est = 0, fech_elim = NOW()
                WHERE usu_id = ? AND est = 1";

        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $usu_id, PDO::PARAM_INT);
        $sql->execute();
        return $sql->rowCount();
    }

    // ==========================================
    // 7. LOGIN: buscar usuario ACTIVO por nombre de sesión
    //    La contraseña se verifica en el controlador con password_verify()
    // ==========================================
    public function get_usuario_login($usu_sesion)
    {
        $conectar = parent::Conexion();
        parent::set_names();

        $sql = "SELECT usu_id, usu_nom, usu_sesion, usu_clave
                FROM tm_usuario
                WHERE usu_sesion = ? AND est = 1
                LIMIT 1";

        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $usu_sesion);
        $sql->execute();
        return $sql->fetch();
    }

    // ==========================================
    // 8. CANTIDAD DE USUARIOS ACTIVOS
    // ==========================================
    public function contar_usuarios_activos()
    {
        $conectar = parent::Conexion();
        parent::set_names();

        $sql = $conectar->prepare("SELECT COUNT(*) AS total FROM tm_usuario WHERE est = 1");
        $sql->execute();
        $fila = $sql->fetch();
        return (int) $fila["total"];
    }
}
