<!DOCTYPE html>
<?php
include("conexion1.php");
$cliente="";
$telefono="";
$producto="";
$mensaje="";

if(isset($_POST['enviar'])){
    $cliente=($_POST['cliente']);
    $telefono=($_POST['telefono']);
    $producto=($_POST['producto']);
    $mensaje=($_POST['mensaje']);
    
  //sentencia sql
    $sql="INSERT INTO comentario(cliente,telefono,producto,mensaje) VALUES ('$cliente','$telefono','$producto','$mensaje')";
    
    $query = mysqli_query($con,$sql);

/*if($query){

    echo "Usuario agregado correctamente";

}
else{
    echo "Usuario no agrgado";
}
*/
}
?>

<html>
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="estilo.css">
		<link rel="icon" type="image/PNG" href="cake.png">
    <title>LA CASE DEL DULCE</title>
    </head>
    <body>
<header>

    <h1>LA CASA DEL DULCE</h1>
    <nav>
        <a href="#inicio">Inicio</a>
        <a href="#productos">Productos</a>
        <a href="#descuentos">Descuentos</a>
        <a href="#pedido">Pedido</a>
        <a href="#contacto">Contacto</a>
    </nav>
    <center><img src="cake.PNG" width="200"></center>
</header>

<section>
    <h2>Historia de las Pastelerías</h2>
    <p>
        Las pastelerías tienen su origen en la antigüedad, cuando civilizaciones como los egipcios y los romanos ya elaboraban panes dulces con miel, frutos secos y especias. Estos primeros postres eran sencillos, pero sentaron las bases de la repostería moderna.<br><br>
</p>
<p>
Durante la Edad Media, el uso del azúcar se expandió en Europa gracias al comercio, lo que permitió el desarrollo de recetas más elaboradas. En esta época surgieron los primeros gremios de pasteleros, especialmente en Francia, donde la repostería comenzó a considerarse un arte.<br><br>
</p>
<p>
En la Edad Moderna y contemporánea, las pastelerías evolucionaron hasta convertirse en establecimientos especializados que ofrecen una gran variedad de postres, como pasteles, tartas y panes dulces. Hoy en día, combinan tradición e innovación, adaptándose a los gustos y tendencias de cada cultura.
<br><br>
    </p>
</section>

<section id="productos">
    <h2>Productos</h2>

    <table border="1">
        <tr>
            <td>PASTEL DE CHOCOLATE $350.00<br>STOCK:5<br><img src="choco.PNG" width="150"><br> pastel de chocolate con relleno de cajeta con topping de almendra</td>
            <td>GELATINAS DE FRESA $20.00<br>STOCK:12<br><img src="gela.PNG" width="200"><br>gelatina sencilla de fresa,acompañada con furta fresca</td>
        </tr>
        <tr>
            <td>PASTEL XV AÑOS $1200<br>STOCK:2<br><img src="pastexv.jpg" width="150"><br>pastel de sabor que se requiera con relleno a elegir</td>
            <td>GALLETAS $110<br>STOCK:20<br><img src="galle.PNG" width="200"><br>sabores variados(chcolate,menta,red velvet,vainilla,ganzito</td>
        </tr>
        <tr>
            <td>ALFAJORES $220<br>STOCK:10<br> <img src="alfajor.PNG" width="150"><br>rico alfajor estilo argentina,acopañado con topping almendrao nuez</td>
            <td>BROWNIE $122<br> STOCK:7<br><img src="brow.jpg" width="200"><br>brownie de chocolate con espolvoreado con azucar glass</td>
        </tr>
    </table>

</section>

<section id="descuentos"><center>
    <h2>Descuentos por Días</h2>
    <p>Resta el precio de la tabla al total de tus postres para saber en que precio te quedarian :)</p>
<?php 
$_precio1 = 10; 
$dxd = 0.05;

echo "<table border='1'>";
echo "<tr><th>Día</th><th>Descuento</th></tr>";

for ($i = 2; $i <= 7; $i++) { 
    $descuento = ($_precio1 - ($_precio1 * $dxd));
    
    echo "<tr>";
    echo "<td>Día $i</td>";
    echo "<td>$ $descuento</td>";
    echo "</tr>";
    
    $dxd = $dxd + 0.01;
}

echo "</table>";
?>

</center>
</section>

<section id="pedido">
    <h2>Realizar Pedido</h2>

    <form action="pasteleria.php" method="POST">
        <input type="text" name="cliente" placeholder="Tu nombre" required><br>
        <input type="text" name="telefono" placeholder="Tu telefono" required><br>
        <input type="text" name="producto" placeholder="Producto que deseas" required><br>
        <textarea name="mensaje" placeholder="Mensaje especial "></textarea><br>
        <button type="submit" name="enviar">Enviar</button>
    </form>

</section>

<!-- SECCION REDES -->
<section id="contacto"><center>
    <h2>Redes Sociales</h2>
    <p> Instagram: @lacasadeldulce</p>
    <p> Gmail: lacasadeldulce@gmail.com</p>
    <p> Atención al cliente: 228-123-4567</p>
</center>
</section>

<footer>
    <p> 2026 LA CASA DEL DULCE</p>
</footer>
</body>
</html>
