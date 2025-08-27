

    <!-- Nombre -->
    <div class="mb-3">
        <label>Nombre</label>
        <input type="text" name="nombre" id="nombre" 
               value="{{ old('nombre', $producto->nombre ?? '') }}" 
               class="form-control" required>
    </div>

    <!-- Descripción -->
    <div class="mb-3">
        <label>Descripción</label>
        <input type="text" name="descripcion" id="descripcion" 
               value="{{ old('descripcion', $producto->descripcion ?? '') }}" 
               class="form-control" required>
    </div>

    <!-- Precio -->
    <div class="mb-3">
        <label>Precio</label>
        <input type="number" step="0.01" name="precio" id="precio" 
               value="{{ old('precio', $producto->precio ?? '') }}" 
               class="form-control" required>
    </div>

    <!-- Stock -->
    <div class="mb-3">
        <label>Stock</label>
        <input type="number" name="stock" id="stock" 
               value="{{ old('stock', $producto->stock ?? '') }}" 
               class="form-control" required>
    </div>

    <!-- Categoría -->
    <div class="mb-3">
        <label for="categoria" class="form-label">Categoría</label>
        <select name="categoria" id="categoria" class="form-control" required>
            <option value="">Seleccione una categoría</option>
            <option value="electronica" {{ old('categoria') == 'electronica' ? 'selected' : '' }}>Electrónica</option>
            <option value="ropa" {{ old('categoria') == 'ropa' ? 'selected' : '' }}>Ropa</option>
            <option value="alimentos" {{ old('categoria') == 'alimentos' ? 'selected' : '' }}>Alimentos</option>
            <option value="hogar" {{ old('categoria') == 'hogar' ? 'selected' : '' }}>Hogar</option>
        </select>
    </div>


<!-- VALIDACIONES JS -->
<script>
document.getElementById('formProducto').addEventListener('submit', function(e) {
    let valido = true;
    let mensajes = [];

    // Validar nombre
    const nombre = document.getElementById('nombre').value.trim();
    if (nombre.length < 3) {
        valido = false;
        mensajes.push("El nombre debe tener al menos 3 caracteres");
    }

    // Validar descripción
    const descripcion = document.getElementById('descripcion').value.trim();
    if (descripcion.length < 5) {
        valido = false;
        mensajes.push("La descripción debe tener al menos 5 caracteres");
    }

    // Validar precio
    const precio = parseFloat(document.getElementById('precio').value);
    if (isNaN(precio) || precio <= 0) {
        valido = false;
        mensajes.push("El precio debe ser un número mayor a 0");
    }

    // Validar stock
    const stock = parseInt(document.getElementById('stock').value);
    if (isNaN(stock) || stock < 0) {
        valido = false;
        mensajes.push("El stock debe ser un número mayor o igual a 0");
    }

    // Validar categoría
    const categoria = document.getElementById('categoria').value;
    if (!categoria) {
        valido = false;
        mensajes.push("Debe seleccionar una categoría");
    }

    // Mostrar errores y cancelar envío si hay problemas
    if (!valido) {
        e.preventDefault();
        alert(mensajes.join("\n"));
    }
});
</script>

