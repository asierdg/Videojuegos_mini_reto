# Videojuegos_mini_reto
Mini Reto 2º DAW Gestión almacén tiendas Videojuegos (bbdd, POO, Apartado Cliente, Test unitarios?, Presentación)

**Introducción** 

La cadena de videojuegos Game nos ha contratado para gestionar el almacén de sus 
tiendas para ello vamos a tener que realizar un trabajo GRUPAL el cual consistirá en el 
diseño de una base de datos y un gestor de todo el material del almacén mediante una 
página web. 

**Base de datos** 

A lo largo de todo el estado español y Portugal hay distintas tiendas de Game, de cada una 
de ellas guardaremos su dirección y lista de trabajadores y trabajadoras. A su vez, cada 
tienda tendrá un almacén que tendrá copias de videojuegos, de aquí nos gustaría guardar 
su precio nuevo, el que tendrían si fuera seminuevo, a cuanto lo compra GAME y las 
unidades que hay de este. 

Obviamente, cada copia tiene que estar relacionada a un videojuego del cual guardaremos 
el título, año de publicación, el estudio de desarrollo y la plataforma a la que pertenece. 
¡Cuidado! un mismo videojuego puede pertenecer a más de una plataforma, en este caso lo 
tomaremos como versiones distintas.  

Para acabar, de cada trabajador vamos a guardar su nombre, apellidos, DNI, fecha de 
nacimiento, email y un usuario y contraseña con el que podrán acceder a la página web. 

Tened en cuenta que las contraseñas tienen que estar hasheadas para que un maleante no 
pueda verlas.  

Que haya trabajadoras y trabajadores significa que cada vez que alguna o alguno de estos 
inserta o saca un videojuego quedará constancia en otra tabla qué y quién ha tocado algo.  

**POO** 

Una vez hecha la base de datos vais a tener que replicar su estructura usando la 
programación orientada a objetos de PHP y a este le vais a añadir los siguientes métodos, 
los cuales serán ejecutados desde una clase MAIN que tendrá un array con todas las 
tiendas de Game: 

● cuantosTrabajadores: Printea en pantalla la cantidad de trabajadores y trabajadores 
que hay entre todas las tiendas. 

● queVideojuegos($plataforma): Pasándole el nombre de la plataforma vais a tener 
que printear en pantalla la lista de los videojuegos que hay para esa plataforma en 
ese Game en concreto junto a sus datos en forma de tabla.  

**Apartado cliente** 

Para poder gestionar el stock vais a tener que crear, aplicando todo lo que sabéis una forma 
para poder dar de altas y bajas los videojuegos. Me da igual si son formularios, tablas,... 
Quiero que seáis creativas y creativos.  

Lo que sí os voy a pedir es que, aplicando todo lo que sabéis de Desarrollo de Interfaces 
Web hagáis algo bonito y útil.  

Respecto al registro de lo que ha tocado cada persona igual os interesa usar las sesiones 
y/o las cookies 


**Entrega**

Haciendo un poco de juego de ROL la entrega me la haréis a mí como si fuera un cliente. El 
último día antes del final de la evaluación vais a tener que montar una presentación y una 
demo para que tanto yo como vuestras compañeras y compañeros veamos qué habéis 
hecho.  

Esta tarea la haréis por grupos y usaréis una repo de Github (la cual me la compartiréis 
mediante un correo), será una especie de simulacro del reto. Vais a tener que usar los 
issues, projects,... 

PD: Hacer los tests unitarios y que funcionen tiene premio (en forma de nota). 

Suerte y caña 


## 🛠️ Uso y actualización de Bootstrap

### ✅ Bootstrap ya está incluido

Este proyecto ya incluye Bootstrap 5.3.2 en la carpeta `php/estilos/`, por lo que **no es necesario instalarlo ni usar npm** para que funcione. Puedes usar todos los estilos y componentes directamente sin configuración adicional.

---

### 🔄 ¿Y si alguien quiere actualizar Bootstrap?

Si algún miembro del equipo desea **actualizar Bootstrap** o trabajar con otras dependencias usando `npm`, puede hacerlo siguiendo estos pasos:

---

## 📦 Instalación de Node.js y dependencias

1. Verificar si Node.js ya está instalado

Abrir una terminal y ejecutar:

```bash
node -v
Si aparece una versión (por ejemplo, v18.17.1), ya está instalado.

2. Instalar Node.js (si no lo tienes)
Ir a https://nodejs.org y descargar la versión recomendada para tu sistema operativo.

Instalar como cualquier otro programa.

3. Instalar dependencias del proyecto
Una vez instalado Node.js, abrir una terminal en la raíz del proyecto y ejecutar:
npm install
Esto instalará todas las dependencias definidas en package.json, incluyendo Bootstrap.

4. Actualizar Bootstrap (opcional)
Para actualizar Bootstrap a la última versión disponible:
npm update bootstrap
Luego, copiar los archivos actualizados desde:
node_modules/bootstrap/dist/css/bootstrap.min.css
node_modules/bootstrap/dist/js/bootstrap.bundle.min.js
a la carpeta:
php/estilos/
🚫 Importante: no subir node_modules a Git
La carpeta node_modules/ contiene miles de archivos y no debe subirse al repositorio. Para evitarlo, asegúrate de que el archivo .gitignore incluya esta línea:
node_modules/
Esto garantiza que Git ignore esa carpeta y mantenga el repositorio limpio y ligero