# Tema 03: [Migraciones]

| | |
|---|---|
| **Fecha de inicio** | 11/12/2026 |
| **Fecha de fin** | 11/12/2026  |
| **Tiempo dedicado** | 3 horas |
| **Rama de Git** | `tema03` |

---

## 1. 🎯 Objetivo del tema

Este tema trata la parte de Laravel que permite la inserción, manipulación y lectura de datos. En especial está enfocada aa prender a utilizar las migraciones junto a los models. 

---

## 2. 🛠️ Desarrollo paso a paso

<!-- Un apartado por cada paso importante. Para cada uno:
     - Qué haces y POR QUÉ.
     - El comando o el código, en un bloque de código (nunca como captura).
     - Una captura solo si aporta algo visual (navegador, resultado, estructura...). -->

### 3.1 [Crear la migración inicial de employees]

Crear una migración nueva.
1. Accede al entorno PHP del proyecto
```bash
 docker exec -it proyecto-php-1 bash
```
2.Crea una nueva migración utilizando el comando de Artisan para generar la estructura base. Llama a la migración 
Fragmento de código relevante.
```bash
 php artisan make:migration create_employees_table
```
3.Abre el archivo de migración generado y define los campos
Para ello dentro de up añadimos lo siguiente:
```php
 public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('emp_firstname', 100);
            $table->string('emp_lastname', 100);
            $table->date('emp_birth_date');
            $table->date('emp_hire_date');
            $table->timestamps();
        });
    }
```
4.Ejecutar la migración:
```bash
php artisan migrate
```

```php
// proyecto/app/Models/Producto.php
class Producto extends Model
{
    protected $fillable = ['nombre', 'precio'];
}
```
5.Comprobar que haya resultado correctamente

![Captura DBeaver ](img/tema03/ComprobacionPrimerApartado.png)

### 3.2 [Crear una segunda migración para añadir un nuevo campo]
1. Crear una nueva migración que añada el campo que falta. 
```bash
php artisan make:migration add_salary_to_employees_table
```
2. Edita el archivo de migración para añadir el campo salary después de la fecha de contratación:
Dentro de la nueva migración tenemos que modifica lígeramente dos partes. 
Up:
```php
public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->float('salary')->after('emp_hire_date');
        });
    
    }
```
y
```php
 public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn('salary');
        });
    }
```
down:

3. Ejecuta la migración para aplicar el cambio.
Volvemos a utilizar:
```php
php artisan migrate
```

4. Comprobación
![Captura DBeaver ](img/tema03/ComprobacionSegundoApartado.png)

### 2.3 [Crear el modelo]

1. Utilizo el comando de Artisan para generar un modelo llamado Employee

```bash
php artisan make:model Employee
```

2. Configurar sus propiedades:
 añadimos dentro del model lo siguiente:
 ```php
 protected $table = 'employees';
    protected $primaryKey = 'emp_id';
    public $incrementing = false;
    protected $keyType = 'int';
    protected $fillable = [
        'emp_id', 'emp_firstname', 
        'emp_lastname', 'emp_birth_date',
        'emp_hire_date',  'salary',
    ];
 ```
### 3.3 [Verificar el funcionamiento del modelo]
1. Crear una ruta temporal que sirva de prueba:
 
Nos dirijimos a routes/web.php y añadimos lo siguiente:

```php
use App\Models\Employee;
    Route::get('/crear-empleado', function () {
        $employee = new Employee();
        $employee->id = 67; 
        $employee->emp_firstname = 'kiki';
        $employee->emp_lastname = 'rockwell';
        $employee->emp_birth_date = '2004-05-15';
        $employee->emp_hire_date = '2026-12-11';
        $employee->salary = 32000;
        $employee->save();

        return 'Empleado creado :D';
    });
```

2. Acceder a la url y comprobar si funciona correctamente: 
Pongo lo siguiente en el navegador
```php
http://localhost:8080/crear-empleado
```
y me da este resultado: 
     ![Captura navegador hacia la url anterior](img/tema03/ComprobacionTercerApartado.png)

3. Comprobación desde el DBeaver
 ![Captura navegador hacia la url anterior](img/tema03/ComprobacionTercerApartado2.png)

 ### 3.4 [Comprobación final]
 1. Comprobación el estado de las migraciones.
 Para esto lo que vamos a utilizar es el siguiente comando 
 ```php
php artisan migrate:status
 ```
 que sirve para revisar nuestras migraciones. Como tengo migraciones creadas en la guía pegaré aquí el resultado de aquellas 2 que he creado para el ejercicio: 

 ```bash
2026_12_11_023316_create_employees_table ...................................[4] Ran  
  2026_12_11_025142_add_salary_to_employees_table ...................................[5] Ran  
 ```
 2. Comprobación de los campos en DBeaver
  ![Captura DBeaver](img/tema03/ComprobacionCuartoApartado.png)

3. Comprobar el Modelo
Esta comprobación la hemos conseguido antes através de la ruta temporal web. Que nos ha retornado que nuestro empleaod estaba listo y después esto se ha visto reflejado en Dbeaver:
   ![Captura navegador hacia la url anterior](img/tema03/ComprobacionTercerApartado.png)
    ![Captura navegador hacia la url anterior](img/tema03/ComprobacionTercerApartado2.png)

...

---

## 3. 📋 Resumen de comandos utilizados

| Comando | Para qué sirve |
|---------|----------------|
| `docker exec -it proyecto-php-1 bash` | Entrar en el docker php |
| `php artisan migrate` | Ejecuta las migraciones por defecto |
| `php artisan make:migration nombre` | Crea una migración nueva |
| `php artisan migrate` | Ejecuta la migración |
| `php artisan migrate:status` | Comprueba el estado de las migraciones |



---

## 4. 🐞 Problemas encontrados y soluciones

<!-- Documenta TODOS los problemas, aunque te parezcan tontos.
     Copia el error como texto, no como captura.
     Si no has tenido ningún problema, documenta al menos algo que hayas tenido que investigar. -->

### Problema 1: [Descripción corta]

**Qué estaba haciendo:** ...

**Error:**

```
Pega aquí el mensaje de error completo
```

**Causa:** por qué ocurría (lo que has entendido, no solo lo que has hecho).

**Solución:**

```bash
comando o cambio que lo resolvió
```

**Fuente:** [enlace a la documentación, foro, vídeo...](https://)

### Problema 2: [Descripción corta]

...

---

## 5. ✅ Resultado final

Este tema no es tan visual como los anteriores por lo que no veo necesario mostrar más capturas de pantalla que las anteriores durante el proceso. Sin embargo puedo decir que alfinal del ejercicio lo que he conseguido es crear una nueva tabla para empleados, con sus diferentes campos incluyendo la inserción de un campo después de ya haber sido creada la tabla, esto gracias a las migraciones.

---

## 6. 💭 Conclusiones

- **Qué he aprendido:** He aprendido conceptos básicos de migraciones en laravel que incluyen: Migraciones, modelos y como trabajan entre ellas. 

- **Qué me ha costado más:** Lo que más me ha costado y me cuesta es el tema relacionado con los modelos, en especial la definición de campos.

- **Qué haría diferente / dudas pendientes:** Tendría que haberle dedicado más tiempo :c 
