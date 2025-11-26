<?php

class clsServicios
{
    private $host     = "dbprogweb1.czwhk8izw3dn.us-east-1.rds.amazonaws.com";
    private $user     = "admin";
    private $password = "ProgWeb_25.";
    private $database = "BD_CONTACTOS";
    private $port     = 3306;

    private function conectar()
    {
        $conn = @mysqli_connect(
            $this->host,
            $this->user,
            $this->password,
            $this->database,
            $this->port
        );

        if (!$conn) return null;

        mysqli_set_charset($conn, "utf8mb4");
        return $conn;
    }

    /* ======================================================
       EJECUTAR SP (para INSERT / UPDATE / DELETE)
       ====================================================== */
    private function ejecutarSP($cmd)
    {
        $conn = $this->conectar();
        if (!$conn) return false;

        mysqli_query($conn, "SET SESSION sql_mode=''");
        mysqli_multi_query($conn, $cmd);

        while (mysqli_more_results($conn)) {
            mysqli_next_result($conn);
        }

        mysqli_close($conn);
        return true;
    }

    /* ======================================================
       LOGIN
       ====================================================== */
    public function SP_ACCESO($usuario, $pwd)
    {
        $datos = [];
        $conn = $this->conectar();
        if (!$conn) return [];

        $cmd = "CALL SP_ACCESO('$usuario','$pwd')";
        $res = mysqli_query($conn, $cmd);

        while ($res && $row = mysqli_fetch_assoc($res))
            $datos[] = $row;

        mysqli_close($conn);
        return $datos;
    }

    /* ======================================================
       **LISTAR PRODUCTOS DESDE LA VISTA**
       ====================================================== */
    public function VW_RPT_PRODUCTOS()
    {
        $datos = [];
        $conn = $this->conectar();
        if (!$conn) return [];

        $res = mysqli_query($conn, "SELECT * FROM VW_RPT_PRODUCTOS");

        while ($row = mysqli_fetch_assoc($res)) {
            $datos[] = $row;
        }

        mysqli_close($conn);
        return $datos;
    }

    /* ======================================================
       OBTENER UN PRODUCTO POR ID
       ====================================================== */
    public function GET_PRODUCTO($id)
    {
        $datos = [];
        $conn = $this->conectar();
        if (!$conn) return [];

        $cmd = "CALL SP_GET_PRODUCTO($id)";
        $res = mysqli_query($conn, $cmd);

        $datos = mysqli_fetch_assoc($res);
        mysqli_close($conn);

        return $datos;
    }

    /* ======================================================
       INSERTAR
       ====================================================== */
    public function INS_PRODUCTO($usu, $nombre, $desc, $precio, $cant, $foto)
    {
        return $this->ejecutarSP("
            CALL SP_INS_PRODUCTO(
                $usu,
                '$nombre',
                '$desc',
                $precio,
                $cant,
                '$foto'
            );
        ");
    }

    /* ======================================================
       ACTUALIZAR
       ====================================================== */
    public function UPD_PRODUCTO($id, $nombre, $desc, $precio, $cant, $activo, $foto)
    {
        return $this->ejecutarSP("
            CALL SP_UPD_PRODUCTO(
                $id,
                '$nombre',
                '$desc',
                $precio,
                $cant,
                $activo,
                '$foto'
            );
        ");
    }

    /* ======================================================
       ELIMINAR
       ====================================================== */
    public function DEL_PRODUCTO($id)
    {
        return $this->ejecutarSP("CALL SP_DEL_PRODUCTO($id)");
    }
}

?>
