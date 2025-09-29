// Esperamos a que el DOM esté completamente cargado antes de ejecutar el código
document.addEventListener("DOMContentLoaded", () => {
    
  // Obtenemos el input del buscador por su ID
  const input = document.getElementById("buscador-proyectos");

  // Si no existe el input, salimos del script
  if (!input) return;

  // Cuando el usuario escribe en el campo de búsqueda
  input.addEventListener("input", function () {
      const texto = this.value.toLowerCase(); // Convertimos a minúsculas para que la búsqueda no distinga mayúsculas

      // Obtenemos todas las filas de la tabla
      const filas = document.querySelectorAll("tbody tr");

      // Recorremos cada fila y la mostramos o no según si contiene el texto buscado
      filas.forEach(fila => {
          const contenido = fila.textContent.toLowerCase(); // También lo convertimos a minúsculas
          fila.style.display = contenido.includes(texto) ? "" : "none"; // Si no encuentra coincidencia, la fila se oculta
      });
  });
});

  