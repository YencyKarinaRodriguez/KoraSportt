<?php

/*
 * =====================================================================
 *  CONFIGURACIÓN DE KORA SPORT
 *  Este es el único archivo que normalmente hay que editar al instalar.
 * =====================================================================
 */

return [
    'app' => [
        // Carpeta del proyecto dentro de htdocs. Si la renombras, cambia este valor.
        'base_url' => '/kora_sport',
        // true = muestra errores de PHP en pantalla (solo para desarrollo)
        'depuracion' => true,
        'version' => '2.0.0',
    ],

    // Datos por defecto de XAMPP: usuario root sin contraseña
    'db' => [
        'host' => 'localhost',
        'puerto' => 3306,
        'usuario' => 'root',
        'contrasena' => '',
        'base_datos' => 'kora_sport',
    ],

    'tienda' => [
        // Número de WhatsApp de KORA SPORT (código de país + número, sin "+")
        'whatsapp' => '573232701932',
    ],

    'imagenes' => [
        'directorio' => __DIR__ . '/../uploads/productos/',
        // Ruta guardada en la BD; es relativa a /productos y /tienda
        'ruta_publica' => '../uploads/productos/',
        'tamano_maximo_bytes' => 6 * 1024 * 1024,
        'minimo_por_producto' => 1,
        'maximo_por_producto' => 5,
    ],
];
