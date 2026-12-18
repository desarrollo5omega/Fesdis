<div style="background: #76bc21; padding:50px;" align="center">
    <table  style="background: #FFFFFF;color:#00000; font-size:12px; font-family:Arial; padding:20px;" whitd="500">
        
            <tr>
                <td>Nombres:</td>
                <td><?php echo $this->data["nombre"]; ?> </td>
            </tr>
            <tr>
                <td>E-mail:</td>
                <td>  <?php echo $this->data["email"]; ?></td>
            </tr>
            <tr>
                <td>Asunto:</td>
                <td><?php echo $this->data["asunto"]; ?></td>
            </tr>
            <tr>
                <td >Mensaje:</td>
                <td><?php echo $this->data["mensaje"]; ?></td>
            </tr>
    </table>
</div>