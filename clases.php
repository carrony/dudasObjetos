<?php 
    class Producto {
        // variables de instancia o de objeto o variables miembro
        private $nombre;
        public $precio;
        protected $stock;

        // variable estatica o de clase
        public static $id=0;  

        // $this es un referencia al propio objeto instanciado. Para acceder tanto a las propiedades como a los métodos de instancia se tiene que usar $this
        // Colocar un valor en uno de los argumentos (deben estar al final) 
        public function __construct($nombre, $precio, $stock=0)
        {
            $this->nombre = $nombre;
            //$this->precio =  $precio;
            $this->setPrecio($precio);
            // es útil invocar a setters y getters dentro de la clase en lugar de llamar a los atributos o propiedades si éstos tienen algún tipo de validación porque nos ahorramos código, como en el caso de setPrecio.
            $this->stock=$stock; 
        }

        // para referenciar la variable estática se hacer mediante Producto::$id o si estamos dentro de la clase podemos usar self::$id.

        // getter y setter 
          public function setPrecio($precio) {
            if ($precio>=0) {
                $this->precio=$precio;
            }
        }
        public function getNombre() {
            return $this->nombre;
        }

        public function setNombre($nombre):self {
            $this->nombre=$nombre;
            return $this;
        }

        public function getPrecioMasIVA() {
            return $this->precio*1.21;
        }

      
       
        /*
        public function setNombre($nombre) {
            $this->nombre=$nombre;
        }*/

        public function __toString()
        {
            // concatenando
            return "<ul><li>Nombre: {$this->nombre}</li>". 
                   "<li>precio: {$this->precio} </li>";

            // sintaxis heredoc
            return <<<END
                <li>Nombre: {$this->nombre}</li>
                <li>Precio: {$this->precio}</li>
            END;
        }
    } 


    // Fuera de la clase por ejemplo:  index.php
    // importar la clase 
    require_once("ruta/Producto.php");

    // instaciamos un objeto de la clase
    $nuevoProducto = new Producto('Memoria USB 128GB', 8.99, 25);

    echo $nuevoProducto->nombre; // ERROR! nombre es privada
    echo $nuevoProducto->getNombre(); // correcto

    echo $nuevoProducto->precio; // correcto, el precio es público

    echo $nuevoProducto->stock; // error es protected, solo se comporta como public desde dentro de la subclase, hay que hacer getters y setter si fuese necesario.

    // Mostar la variable estática
    echo Producto::$id;

    // invocar métodos. pro ejemplo para calcular el precio+IVA
    echo "<p>El precio con IVA es ". $nuevoProducto->getPrecioMasIVA()."</p>";

    // escribir los detalles del objeto mediante la invocación a toString
    echo " el produto es ". $nuevoProducto;

    // cambiar el nombre
    $nuevoProducto->setNombre("Otro nombre");

    // cambiar el precio, como es publico
    $nuevoProducto->precio=3000;

    // cambiar el stock
    $nuevoProducto->stock=30; // error no se puede acceder por ser protected
    $nuevoProducto->setStock(30); // no hemos definido el setter, sería correcto si erstuviera definido

    // cambiar el id
    Producto::$id=8;

    // Creando una subclase
    // importaríamos la superclase
    require_once('ruta/Prodcuto.php');

    class Televisor extends Producto {

        // Heredaríamos todos los atributos/propiedades de la clase padre, aunque sean privados.
        // El problema es que para usar los atributos privados debemos hacer uso de getters/setters.
        // Si queremos usar las propiedades directamente en la subclase las definiremos como protected en la superclase.

        // Si planteamos mayor jerarquía de clases (más subclases) definiremos las nueva propiedades como protected.
        private  $pulgadas;
        protected $resolucion;

        public function __construct($nombre, $precio, $pulgadas, $resolucion, $stock=0)
        {
            /*$this->nombre= $nombre; // error, nombre es private no es accesible desde la subclase
            $this->setNombre($nombre); // este si sería correcta */
            
            // Parent sirve para indicar que se invoque al método de la superclase para que construya el objeto
            parent::__construct($nombre, $precio, $stock);
            // terminamos de inicilizar el objeto con las propiedades nuevas de la sublclase.
            $this->pulgadas=$pulgadas;
            $this->resolucion=$resolucion;
        }

        // getters y setters de la propiedades nuevas pulgadas y resolucion

        // el toString se puede hacer de 2 maneras: 
            // sobreescritura completa
            public function __toString()
            {
                return <<<END
                    <tr>
                        <th>Nombre</th><th>Precio</th><th>Pulgadas</th><th>Resolución</th><th>stock</th>
                    </tr>
                    <tr>
                    <td>{$this->getNombre()}</td><td>{$this->precio}</td><td>{$this->pulgadas}</td><td>{$this->resolucion}</td><td>{$this->stock}</td>
                    </tr>
                END;
            }
            // refinamiento. En algún momento se invoca a parent para seguir haciendo el mismo comportamiento de la superclase cambiando algo
            public function __toString()
            {
                return parent::__toString(). <<<END
                    <li>pulgadas: {$this->pulgadas}</li>
                    <li>resolucion: {$this->resolucion}</li>
                    <li>stock: {$this->stock}</li>
                END;
            }
    }



?>;