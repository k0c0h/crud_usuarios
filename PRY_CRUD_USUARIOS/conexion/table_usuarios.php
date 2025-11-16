<!-- CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255),
    email VARCHAR(255),
    edad INT
);
 -->

<!-- CREATE TABLE materias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255),
    nrc VARCHAR(255)
);
 -->

<!--  CREATE TABLE notas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id int not null,
    materia_id int not null,
    n1 decimal(5,2) not null,
    n2 decimal(5,2) not null,
    n3 decimal (5,2) not null,
    promedio decimal (5,2),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) on DELETE CASCADE,
    FOREIGN KEY (materia_id) REFERENCES materias(id) on DELETE CASCADE
); -->

<!-- SELECT 
usuarios.nombre AS usuario_nombre,
 materias.nombre as materia_nombre, 
 materias.nrc, 
 notas.n1,
  notas.n2, 
  notas.n3, 
  notas.promedio 
  FROM notas
JOIN usuarios ON notas.usuarios_id = usuarios.id 
JOIN materias ON notas.materia_id = materias.id; -->
