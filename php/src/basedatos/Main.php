<?php
include_once __DIR__ . "/TiendaBD.php";
include_once __DIR__ . "/TrabajadorBD.php";
include_once __DIR__ . "/StockTiendaBD.php";
include_once __DIR__ . "/../modelos/Tienda.php";

class Main {
    private $tiendas = [];

    public function __construct() {
        $this->tiendas = TiendaBD::obtenerTodas();

        foreach ($this->tiendas as $tienda) {
            // Rellenanamos el array de Tienda $trabajadores con al consulta obtenerPorTienda
            $trabajadores = TrabajadorBD::obtenerPorTienda($tienda->getIdTienda());
            foreach ($trabajadores as $trabajador) {
                $tienda->addTrabajador($trabajador);
            }

            // Rellenanamos el array de Tienda $stock con la consulta obtenerPorTienda
            $stocks = StockTiendaBD::obtenerPorTienda($tienda->getIdTienda());
            foreach ($stocks as $stock) {
                $tienda->addStock($stock);
            }
        }
    }



public function cuantosTrabajadores() {
    $total = 0;

    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr><th>Dirección de la tienda</th><th>Número de trabajadores</th></tr>";

    foreach ($this->tiendas as $tienda) {
        $cantidad = count($tienda->getTrabajadores());
        echo "<tr>";
        echo "<td>{$tienda->getDireccion()}</td>";
        echo "<td>$cantidad</td>";
        echo "</tr>";
        $total += $cantidad;
    }

    echo "<tr><th>Total de trabajadores</th><th>$total</th></tr>";
    echo "</table>";
}


    public function queVideojuegos($plataformaNombre) {
        echo "<h3>Videojuegos disponibles para la plataforma '$plataformaNombre'</h3>";

        foreach ($this->tiendas as $tienda) {
            $videojuegos = StockTiendaBD::obtenerVideojuegosPorPlataforma($tienda->getIdTienda(), $plataformaNombre);

            if (count($videojuegos) > 0) {
                echo "<h4>Tienda: {$tienda->getDireccion()}</h4>";
                echo "<table border='1' cellpadding='5' cellspacing='0'>
                        <tr>
                            <th>Título</th>
                            <th>Año</th>
                            <th>Estudio</th>
                            <th>Precio Nuevo</th>
                            <th>Precio Seminuevo</th>
                            <th>Unidades</th>
                        </tr>";

                foreach ($videojuegos as $v) {
                    echo "<tr>
                            <td>{$v['titulo']}</td>
                            <td>{$v['ano_publicacion']}</td>
                            <td>{$v['estudio_desarrollo']}</td>
                            <td>{$v['precio_nuevo']}€</td>
                            <td>{$v['precio_seminuevo']}€</td>
                            <td>{$v['unidades']}</td>
                          </tr>";
                }

                echo "</table><br>";
            }
        }
    }

}


