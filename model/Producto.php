<?php
// =====================================================================
// MODELO: PRODUCTO (tabla tm_producto)
// La clase Producto hereda la conexión de la clase Conectar
// =====================================================================
class Producto extends Conectar
{
    // Obtiene todos los productos activos
    public function get_product()
    {
        $conectar = parent::Conexion();
        parent::set_names();

        $sql = "SELECT * FROM tm_producto WHERE est = 1 ORDER BY prod_nom ASC";
        $sql = $conectar->prepare($sql);
        $sql->execute();
        return $sql->fetchAll();
    }

    // Obtiene un producto activo mediante su ID
    public function get_producto_x_id($prod_id)
    {
        $conectar = parent::Conexion();
        parent::set_names();

        $sql = "SELECT * FROM tm_producto WHERE prod_id = ? AND est = 1";
        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $prod_id, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetchAll();
    }

    // Verifica si ya existe un producto activo con el mismo nombre
    public function existe_producto($prod_nom, $excluir_id = 0)
    {
        $conectar = parent::Conexion();
        parent::set_names();

        $sql = "SELECT COUNT(*) AS total FROM tm_producto
                WHERE prod_nom = ? AND est = 1 AND prod_id <> ?";
        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $prod_nom);
        $sql->bindValue(2, $excluir_id, PDO::PARAM_INT);
        $sql->execute();
        $fila = $sql->fetch();
        return $fila["total"] > 0;
    }

    // Eliminación lógica de un producto (est = 0)
    public function delete_product($prod_id)
    {
        $conectar = parent::Conexion();
        parent::set_names();

        $sql = "UPDATE tm_producto
                SET est = 0, fech_elim = NOW()
                WHERE prod_id = ? AND est = 1";
        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $prod_id, PDO::PARAM_INT);
        $sql->execute();
        return $sql->rowCount();
    }

    // Inserta un nuevo producto
    public function insert_product($prod_nom)
    {
        $conectar = parent::Conexion();
        parent::set_names();

        $sql = "INSERT INTO tm_producto
                (prod_id, prod_nom, fech_crea, fech_modi, fech_elim, est)
                VALUES (NULL, ?, NOW(), NULL, NULL, 1)";
        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $prod_nom);
        return $sql->execute();
    }

    // Actualiza el nombre de un producto
    public function update_product($prod_id, $prod_nom)
    {
        $conectar = parent::Conexion();
        parent::set_names();

        $sql = "UPDATE tm_producto
                SET prod_nom = ?, fech_modi = NOW()
                WHERE prod_id = ? AND est = 1";
        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $prod_nom);
        $sql->bindValue(2, $prod_id, PDO::PARAM_INT);
        return $sql->execute();
    }

    // DASHBOARD: cantidades de productos activos, inactivos y totales
    public function get_resumen()
    {
        $conectar = parent::Conexion();
        parent::set_names();

        $sql = "SELECT
                    COALESCE(SUM(CASE WHEN est = 1 THEN 1 ELSE 0 END), 0) AS activos,
                    COALESCE(SUM(CASE WHEN est = 0 THEN 1 ELSE 0 END), 0) AS inactivos,
                    COUNT(*) AS total
                FROM tm_producto";
        $sql = $conectar->prepare($sql);
        $sql->execute();
        return $sql->fetch();
    }
}
