<?php
$rutas=[
    "GET" => [
          "/" => ['HomeController','index'],
          //listar//
        "/categoria" => ['categoriaController', 'listar'],
        "/clientes" => ['clienteController', 'listar'],
        "/producto" => ['productoController', 'listar'],
        "/proveedor" => ['proveedorController', 'listar'],
        "/usuario" => ['usuarioController', 'listar'],
        "/venta" => ['ventaController', 'listar'],
        
        '/sesion' => ['SesionPruebaController', 'mostrar'],
        //api//
        "/api/categoria" => ["categoriaController", "listarJson"],
        "/api/productos" => ["ProductoController", "listarJson"],
       

        //crear//
        "/categoria/crear" => ['categoriaController', 'crear'],
        "/clientes/crear" => ['clienteController', 'crear'],
        "/proveedor/crear" => ['proveedorController', 'crear'],
        "/usuario/crear" => ['usuarioController', 'crear'],
        "/venta/crear" => ['ventaController', 'crear'],
        "/producto/crear" => ['productoController', 'crear'],

        //editar//
        "/categoria/editar" => ['categoriaController', 'editar'],
        "/clientes/editar" => ['clienteController', 'editar'],
        "/producto/editar" => ['productoController', 'editar'],
        "/proveedor/editar" => ['proveedorController', 'editar'],
        "/usuario/editar" => ['usuarioController', 'editar'],
        "/venta/editar" => ['ventaController', 'editar'],
      
    ],

     "POST" =>[
        "/categoria/guardar" => ['categoriaController', 'guardar'],
        "/categoria/actualizar" => ['categoriaController', 'actualizar'],
        "/categoria/eliminar" => ['categoriaController', 'eliminar'],
         //api//
        "/api/categoria" => ["categoriaController", "guardarJson"],

        "/clientes/guardar" => ['clienteController', 'guardar'],
        "/clientes/actualizar" => ['clienteController', 'actualizar'],
        "/clientes/eliminar" => ['clienteController', 'eliminar'],

        "/producto/guardar" => ['productoController', 'guardar'],
        "/producto/actualizar" => ['productoController', 'actualizar'],
        "/producto/eliminar" => ['productoController', 'eliminar'],
        //api//
        "/api/productos" => ["ProductoController", "guardarJson"],

        "/proveedor/guardar" => ['proveedorController', 'guardar'],
        "/proveedor/actualizar" => ['proveedorController', 'actualizar'],
        "/proveedor/eliminar" => ['proveedorController', 'eliminar'],

        "/usuario/guardar" => ['usuarioController', 'guardar'],
        "/usuario/actualizar" => ['usuarioController', 'actualizar'],
        "/usuario/eliminar" => ['usuarioController', 'eliminar'],
        
        "/venta/guardar" => ['ventaController', 'guardar'],
        "/venta/actualizar" => ['ventaController', 'actualizar'],
        "/venta/eliminar" => ['ventaController', 'eliminar'],

        '/sesion/guardar' => ['SesionPruebaController', 'guardar'],
        '/sesion/modificar' => ['SesionPruebaController', 'modificar'],
        '/sesion/eliminar' => ['SesionPruebaController', 'eliminar'],
 
    ]
];

return $rutas;
?>