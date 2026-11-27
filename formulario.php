<html>
    <link rel="stylesheet" href="estilos.css">
    <head></head>
    <body>
        <form action="resultados.php" method="POST">
            <h2>Destino Turístico</h2>
            <select id="des" name="des[]" multiple>
            <option value="Cancún">Cancún</option>
            <option value="Puerto Vallarta">Puerto Vallarta</option>
            <option value="Acapulco">Acapulco</option>
            <option value="Los Cabos">Los Cabos</option>
            <option value="Mazatlán">Mazatlán</option>
            <option value="Huatulco">Huatulco</option>
            <option value="Puerto Escondido">Puerto Escondido</option>
            </select><br><br>

            <h2>Actividades turísticas</h2>        
            <label for="at-1">
                <input type="checkbox" value="Buceo" id="at-1" name="act_turis[]">
                Buceo
            </label><br>
             <label for="at-2">
                <input type="checkbox" value="Paseo en lancha" id="at-2" name="act_turis[]">
                Paseo en lancha
            </label><br>
             <label for="at-3">
                <input type="checkbox" value="Visita a zonas arqueológicas" id="at-3" name="act_turis[]">
                Visita a zonas arqueológicas
            </label><br>
            <label for="at-4">
                <input type="checkbox" value="Senderismo" id="at-4" name="act_turis[]">
                Senderismo
            </label><br>
            <label for="at-5">
                <input type="checkbox" value="Pesca deportiva" id="at-5" name="act_turis[]">
                Pesca deportiva
            </label><br>
            <label for="at-6">
                <input type="checkbox" value="Recorrido gastronómico" id="at-6" name="act_turis[]">
                Recorrido gastronómico
            </label><br>
            <label for="at-7">
                <input type="checkbox" value="Visita a museos" id="at-7" name="act_turis[]">
                Visita a museos
            </label><br><br>
           
            <h2>Servicios adicionales</h2>        
            <label for="s-1">
                <input type="checkbox" value="Transporte al aeropuerto" id="s-1" name="ser_adi[]">
                Transporte al aeropuerto
            </label><br>
             <label for="s-2">
                <input type="checkbox" value="Desayuno incluido" id="s-2" name="ser_adi[]">
                Desayuno incluido
            </label><br>
             <label for="s-3">
                <input type="checkbox" value="Hospedaje de lujo" id="s-3" name="ser_adi[]">
                Hospedaje de lujo
            </label><br>
            <label for="s-4">
                <input type="checkbox" value="Seguro de viajero" id="s-4" name="ser_adi[]">
                Seguro de viajero
            </label><br>
            <label for="s-5">
                <input type="checkbox" value="Renta de automóvil" id="s-5" name="ser_adi[]">
                Renta de automóvil
            </label><br>
            <label for="s-6">
                <input type="checkbox" value="Guía turístico" id="s-6" name="ser_adi[]">
                Guía turístico
            </label><br><br>

            <h2>Datos del cliente</h2>
            <label for="nom">Nombre completo</label>
            <br>
            <input type="text" value="" id="nom" name="nom" required>
            <br><br>
            <label for="gmail">Correo electrónico</label>
            <br>
            <input type="email" value="" id="gmail" name="gmail" required>
             
            <button type="submit">Generar Paquete</button>
        </form>
    </body>
</html>