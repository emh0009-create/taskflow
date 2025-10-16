<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    //Problema 1: Calculadora de Descuentos
        function calcularDescuento($precio, $categoria) {
        switch (strtolower($categoria)) {
            case 'electronica':
                $descuento = 0.15;
                break;

            case 'ropa':
                $descuento = 0.10;
                break;

            case 'alimentacion':
                $descuento = 0.05;
                break;

            default:
                $descuento = 0;
                break;
        }
    
        $precioFinal = $precio * (1 - $descuento);
        return $precioFinal;
        echo($precio);
    }

    echo calcularDescuento(100, 'alimentacion');

    //Problema 2: El Juego "FizzBuzz"
        function fizzBuzz($numero){
            if($numero % 3 === 0 && $numero % 5 === 0) {
                echo 'FizzBuzz';
            }else if($numero % 3 === 0) {
                echo 'Fizz';
            }else if($numero % 5 === 0) {
                echo 'Buzz';
            }else {
                echo $numero
            }
        }
            fizzBuzz(2);

    //Problema 3: Validador de Contraseña
        function validarContraseña($pass) {
        	if(strlen($pass) > 8 && preg_match('/[A-Z]/', $pass) && preg_match('/[0-9]/', $pass)) {
        		echo "FUERTE";
        	}else if(strlen($pass) > 8) {
        		echo "MEDIO";
        	}else if(strlen($pass) <= 8) {
        		echo "DEBIL";
        	}
        }
        
        validarContraseña("HolaMund33")

    //Problema 4: Encontrar el Valor Máximo
        function encontrarMaximo($array) {
    	if (empty($array)) {
        return null;
        }

        $maximo = $array[0];

        foreach ($array as $numero) {
            if ($numero > $maximo) {
                $maximo = $numero;
            }
        }

        return $maximo;
        }

            $numeros = [5, 9, 3];
            echo encontrarMaximo($numeros);

    //Problema 5: Filtrar Usuarios por Criterio
        $usuarios = [
        ['nombre' => 'Ana', 'edad' => 25, 'activo' => true],
        ['nombre' => 'Juan', 'edad' => 17, 'activo' => true],
        ['nombre' => 'Pedro', 'edad' => 35, 'activo' => false],
        ['nombre' => 'Sofía', 'edad' => 22, 'activo' => true]
        ];

            $filtrar = array_filter($usuarios, function($usuario) {
            return $usuario['activo'] === true;
            });

            foreach ($filtrar as $usuario) {
            echo "Nombre: " . $usuario['nombre']. "\n";
            }
?>
</body>
</html>