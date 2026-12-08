# TP2 — Veterinaria San Francisco

Trabajo práctico N.º 2 de **Programador y Diseñador Web Profesional — IAC Paraná**.

El sistema resuelve una regla de negocio central: **el costo de la consulta que cobra el veterinario depende de la especie de la mascota**.

| Especie | Costo de la consulta |
| --- | --- |
| perro | $ 8.000 |
| gato | $ 7.000 |
| ave | $ 6.000 |
| exotico | $ 12.000 |

Si la especie no es una de las cuatro, el sistema lanza una excepción.

### Arquitectura

- **Backend**: PHP 8 con PDO y consultas preparadas. Todos los endpoints responden JSON.
- **Base de datos**: MySQL, base `tp2_veterinaria` con tres tablas (`duenos`, `veterinarios`, `mascotas`).
- **Frontend**: HTML, CSS y JavaScript vanilla. Los datos se piden al backend con `fetch`.
