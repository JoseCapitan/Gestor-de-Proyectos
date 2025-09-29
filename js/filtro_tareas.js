// Esperamos a que todo el documento HTML esté cargado antes de ejecutar el script
document.addEventListener("DOMContentLoaded", () => {

  // Seleccionamos el input de búsqueda de tareas por su ID
  const input = document.getElementById("buscador-tareas");

  // Si no se encuentra el input (por si acaso), detenemos la ejecución
  if (!input) return;

  // Cuando el usuario escribe en el buscador
  input.addEventListener("input", function () {
      const texto = this.value.toLowerCase(); // Convertimos lo que escribe a minúsculas para comparar sin distinguir mayúsculas

      // Seleccionamos todas las filas de la tabla donde están las tareas
      const filas = document.querySelectorAll("tbody tr");

      // Recorremos todas las filas para filtrar según lo escrito
      filas.forEach(fila => {
          const contenidoFila = fila.textContent.toLowerCase(); // Texto completo de la fila

          // Si el texto buscado está dentro de la fila, la mostramos. Si no, la ocultamos
          fila.style.display = contenidoFila.includes(texto) ? "" : "none";
      });
  });
});

  
  