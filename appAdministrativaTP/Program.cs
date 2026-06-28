using System;
using MySql.Data.MySqlClient;

namespace appAdministrativaTP
{
    class Program
    {
        private static string connectionString = "Server=localhost;Database=mi_banco_db;Uid=root;Pwd=root;";

        static void Main(string[] args)
        {
            bool salir = false;
            while (!salir)
            {
                Console.Clear();
                Console.WriteLine("========================================");
                Console.WriteLine("    SISTEMA ADMINISTRATIVO PROGRA3CARD   ");
                Console.WriteLine("========================================");
                Console.WriteLine("1. Emitir Nueva Tarjeta (Alta de Cliente)");
                Console.WriteLine("2. Listar Tarjetas");
                Console.WriteLine("3. Ver Detalle de una Tarjeta / Cliente");
                Console.WriteLine("4. Eliminar Tarjeta (Baja de Sistema)");
                Console.WriteLine("5. Emitir Nueva Liquidación Mensual");
                Console.WriteLine("6. Salir");
                Console.WriteLine("========================================");
                Console.Write("Seleccione una opción: ");

                switch (Console.ReadLine())
                {
                    case "1": MenuEmitirTarjeta(); break;
                    case "2": MenuListarTarjetas(); break;
                    case "3": MenuVerDetalleTarjeta(); break;
                    case "4": MenuEliminarTarjeta(); break;
                    case "5": MenuEmitirLiquidacion(); break;
                    case "6": salir = true; break;
                    default:
                        Console.WriteLine("Opción no válida. Presione una tecla para continuar...");
                        Console.ReadKey();
                        break;
                }
            }
        }

        // Funciones a completar:

        static void MenuEmitirTarjeta()
        {
            Console.Clear();
            Console.WriteLine("----Emitir Nueva Tarjeta----");
            Console.Write("Ingrese el DNI del titular");
            string dni = Console.ReadLine();

            Console.Write("Ingrese el número de la nueva tarjeta (16 dígitos): ");
            string numeroTarjeta = Console.ReadLine();

            Console.WriteLine("\nSeleccione el Banco Emisor:");
            Console.WriteLine("1. Banco Galicia");
            Console.WriteLine("2. Banco Santander");
            Console.WriteLine("3. BBVA");
            Console.WriteLine("4. Banco Macro");
            Console.Write("Opción: ");
            string opcionBanco = Console.ReadLine();

            string bancoEmisor = "";

            switch (opcionBanco)
            {
                case "1": bancoEmisor = "Banco Galicia"; break;
                case "2": bancoEmisor = "Banco Santander"; break;
                case "3": bancoEmisor = "BBVA"; break;
                case "4": bancoEmisor = "Banco Macro"; break;
                default:
                    Console.WriteLine("\nOpción inválida. Operación cancelada.");
                    Console.ReadKey();
                    return;
            }

            Console.Write("\nIngrese el saldo inicial: $");

            decimal saldo = 0;
            decimal.TryParse(Console.ReadLine(), out saldo);

            try
            {
                using (MySqlConnection conn = new MySqlConnection(connectionString))
                {
                    conn.Open();
                    string query = "INSERT INTO tarjetas (numero_tarjeta, banco_emisor, saldo, dni_titular) " +
                                   "VALUES (@Numero, @Banco, @Saldo, @Dni)";

                    using (MySqlCommand cmd = new MySqlCommand(query, conn))
                    {
                        cmd.Parameters.AddWithValue("@Numero", numeroTarjeta);
                        cmd.Parameters.AddWithValue("@Banco", bancoEmisor);
                        cmd.Parameters.AddWithValue("@Saldo", saldo);
                        cmd.Parameters.AddWithValue("@Dni", dni);

                        int result = cmd.ExecuteNonQuery();
                        if (result > 0)
                        {
                            Console.WriteLine("Tarjeta emitida y asignada con exito");
                        }
                        else
                        {
                            Console.WriteLine("\nError al emitir tarjeta");
                        }
                    }
                }
            }
            catch (MySqlException ex)
            {
                // El error 1452 en MySQL significa "Falla de Llave Foránea" (Foreign Key Constraint)
                // Ocurre si intentamos asignar una tarjeta a un DNI que no existe en la tabla usuarios.
                if (ex.Number == 1452)
                    Console.WriteLine("\nError: El DNI ingresado no existe en el sistema. Registre al usuario primero en el portal Web.");
                else
                    Console.WriteLine("\nError de base de datos: " + ex.Message);
            }   

            Console.WriteLine("\nPresione una tecla para volver al menú...");
            Console.ReadKey();
        }

        static void MenuEmitirLiquidacion()
        {
            Console.Clear();
            Console.WriteLine("--- EMITIR NUEVA LIQUIDACIÓN MENSUAL ---");

            Console.Write("Ingrese el Número de Cuenta de la tarjeta: ");
            int numCuenta;
            if (!int.TryParse(Console.ReadLine(), out numCuenta))
            {
                Console.WriteLine("\nNúmero de cuenta inválido. Operación cancelada.");
                Console.ReadKey();
                return;
            }

            Console.Write("Ingrese el período (ej. 2026-10): ");
            string periodo = Console.ReadLine();

            Console.Write("Ingrese la fecha de vencimiento (Formato AAAA-MM-DD): ");

            string fechaVencimiento = Console.ReadLine();

            Console.Write("Ingrese el total a pagar: $");
            decimal totalPagar;
            decimal.TryParse(Console.ReadLine(), out totalPagar);

            Console.Write("Ingrese el pago mínimo: $");
            decimal pagoMinimo;
            decimal.TryParse(Console.ReadLine(), out pagoMinimo);

            try
            {
                using (MySqlConnection conn = new MySqlConnection(connectionString))
                {
                    conn.Open();
                    string query = "INSERT INTO liquidaciones (num_cuenta, periodo, fecha_vencimiento, total_a_pagar, pago_minimo) " +
                                   "VALUES (@Cuenta, @Periodo, @Vencimiento, @Total, @Minimo)";
                    using (MySqlCommand cmd = new MySqlCommand(query, conn))
                    {
                        cmd.Parameters.AddWithValue("@Cuenta", numCuenta);
                        cmd.Parameters.AddWithValue("@Periodo", periodo);
                        cmd.Parameters.AddWithValue("@Vencimiento", fechaVencimiento);
                        cmd.Parameters.AddWithValue("@Total", totalPagar);
                        cmd.Parameters.AddWithValue("@Minimo", pagoMinimo);

                        int result = cmd.ExecuteNonQuery();
                        if (result > 0)
                            Console.WriteLine("\n¡Liquidación emitida con éxito! El cliente ya puede verla en su portal web.");
                        else
                            Console.WriteLine("\nError al emitir la liquidación.");
                    }
                }
            }
            catch (MySqlException ex)
            {
                if(ex.Number == 1452)
                    Console.WriteLine("\nNo se ha encontrado la cuenta ingresada");
                else
                    Console.WriteLine("\nError de base de datos: " + ex.Message);
            }

            Console.WriteLine("\nPresione una tecla para volver al menú...");
            Console.ReadKey();
        }

        static void MenuListarTarjetas()
        {
            Console.Clear();
            Console.WriteLine("--- LISTADO GENERAL DE TARJETAS ---");
            Console.WriteLine("{0,-12} {1,-18} {2,-20} {3,-15}", "Nro Cuenta", "Nro Tarjeta", "Banco Emisor", "DNI Titular");
            Console.WriteLine("----------------------------------------------------------------------");

            // === A realizar ===
            // Aquí deben implementar un SELECT sobre la tabla 'tarjetas'
            // para recorrer las filas e imprimirlas en la consola.
            ObtenerYMostrarTarjetas();

            Console.WriteLine("\nPresione una tecla para volver al menú...");
            Console.ReadKey();
        }

        static void MenuVerDetalleTarjeta()
        {
            Console.Clear();
            Console.WriteLine("--- DETALLE DE TARJETA Y CLIENTE ---");
            Console.Write("Ingrese el Número de Cuenta a consultar: ");
            int numCuenta = Convert.ToInt32(Console.ReadLine());

            // === A realizar ===
            // Aquí deben realizar un SELECT con un JOIN entre 'tarjetas' y 'usuarios' 
            // filtrando por el numCuenta para traer todos los campos (Nombre, Apellido, Email, Saldo, etc.)
            MostrarDetalleCompleto(numCuenta);

            Console.WriteLine("\nPresione una tecla para volver al menú...");
            Console.ReadKey();
        }

        static void MenuEliminarTarjeta()
        {
            Console.Clear();
            Console.WriteLine("--- ELIMINAR TARJETA DEL SISTEMA ---");
            Console.Write("Ingrese el Número de Cuenta de la tarjeta a dar de baja: ");
            int numCuenta = Convert.ToInt32(Console.ReadLine());

            Console.ForegroundColor = ConsoleColor.Red;
            Console.WriteLine("\n⚠️ ADVERTENCIA: Se eliminará la tarjeta, sus liquidaciones y los datos de acceso web vinculados.");
            Console.ResetColor();
            Console.Write("¿Está seguro de continuar? (S/N): ");

            if (Console.ReadLine().ToUpper() == "S")
            {
                // === A realizar ===
                // Aquí deben ejecutar un DELETE sobre la tabla 'tarjetas' donde num_cuenta = numCuenta.
                // Como definimos ON DELETE CASCADE en la base de datos, las liquidaciones se borrarán solas.
                // Opcional: Evaluar si también eliminan al usuario de la tabla 'usuarios' o si lo mantienen.
                bool exito = DarDeBajaTarjeta(numCuenta);

                if (exito)
                    Console.WriteLine("\nTarjeta eliminada correctamente del sistema.");
                else
                    Console.WriteLine("\nError al intentar eliminar la tarjeta. Verifique el número de cuenta.");
            }
            else
            {
                Console.WriteLine("\nOperación cancelada.");
            }

            Console.WriteLine("\nPresione una tecla para volver al menú...");
            Console.ReadKey();
        }


        // =========================================================================
        // MÉTODOS BASE QUE DEBEN COMPLETAR CON LA LÓGICA 
        // =========================================================================

        static void ObtenerYMostrarTarjetas()
        {
            try
            {
                using(MySqlConnection conn = new MySqlConnection(connectionString))
                {
                    conn.Open();
                    string query = "SELECT num_cuenta, numero_tarjeta, banco_emisor, dni_titular FROM tarjetas";

                    using(MySqlCommand cmd = new MySqlCommand(query, conn))
                    using(MySqlDataReader reader = cmd.ExecuteReader())
                    {
                        if (reader.HasRows)
                        {
                            while (reader.Read())
                            {
                                Console.WriteLine("{0,-12} {1,-18} {2,-20} {3,-15}",
                                    reader["num_cuenta"],
                                    reader["numero_tarjeta"],
                                    reader["banco_emisor"],
                                    reader["dni_titular"]);
                            }
                        }
                        else
                        {
                            Console.WriteLine("No hay tarjetas registradas en el sistema.");
                        }
                    }
                }
            }
            catch(Exception ex)
            {
                Console.WriteLine("Error al conectar con la base de datos: " + ex.Message);
            }
        }

        static void MostrarDetalleCompleto(int cuenta)
        {
            // Completar haciendo un SELECT con JOIN de usuarios y tarjetas WHERE num_cuenta = @cuenta
            try
            {
                using(MySqlConnection conn = new MySqlConnection(connectionString))
                {
                    conn.Open();
                    string query = @"SELECT t.numero_tarjeta, t.banco_emisor, t.saldo, 
                                            u.nombre, u.apellido, u.documento, u.email 
                                     FROM tarjetas t 
                                     JOIN usuarios u ON t.dni_titular = u.documento 
                                     WHERE t.num_cuenta = @CuentaParam";
                
                    using(MySqlCommand cmd = new MySqlCommand(query, conn))
                    {
                        cmd.Parameters.AddWithValue("@CuentaParam", cuenta);

                        using (MySqlDataReader reader = cmd.ExecuteReader())
                        {
                            if (reader.Read())
                            {
                                Console.WriteLine("\n--- DATOS DEL CLIENTE ---");
                                Console.WriteLine($"Nombre Completo: {reader["nombre"]} {reader["apellido"]}");
                                Console.WriteLine($"Documento: {reader["documento"]}");
                                Console.WriteLine($"Email: {reader["email"]}");
                                
                                Console.WriteLine("\n--- DATOS DE LA TARJETA ---");
                                Console.WriteLine($"Banco Emisor: {reader["banco_emisor"]}");
                                Console.WriteLine($"Número: **** **** **** {reader["numero_tarjeta"].ToString().Substring(12, 4)}");
                                Console.WriteLine($"Saldo Actual: ${reader["saldo"]}");
                            }
                            else
                            {
                                Console.WriteLine("\nNo se encontró ninguna tarjeta asociada a ese número de cuenta.");
                            }
                        }
                    }
                }
            }
            catch(MySqlException ex)
            {
                Console.WriteLine("Error de consulta: " + ex.Message);
            }
        }

        static bool DarDeBajaTarjeta(int cuenta)
        {
            try
            {
                using (MySqlConnection conn = new MySqlConnection(connectionString))
                {
                    conn.Open();
                    string query = "DELETE FROM tarjetas WHERE num_cuenta = @CuentaParam";
                    
                    using (MySqlCommand cmd = new MySqlCommand(query, conn))
                    {
                        cmd.Parameters.AddWithValue("@CuentaParam", cuenta);
                        
                        // ExecuteNonQuery devuelve la cantidad de filas afectadas (borradas)
                        int filasAfectadas = cmd.ExecuteNonQuery();
                        
                        // Si se borró 1 o más filas, devuelve true (éxito)
                        return filasAfectadas > 0;
                    }
                }
            }
            catch (Exception)
            {
                return false;
            }
        }
    }
}