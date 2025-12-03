<?php
return [

    'Personas' => [
        'Administrador' => ['select'=>true,'insert'=>true,'update'=>true,'delete'=>true],
        'Empleado'      => ['select'=>true,'insert'=>false,'update'=>true,'delete'=>false],
        'Cliente'       => ['select'=>true,'insert'=>false,'update'=>true,'delete'=>false],
        'Proveedor'     => ['select'=>true,'insert'=>false,'update'=>true,'delete'=>false],
        'Cajero'        => ['select'=>true,'insert'=>false,'update'=>false,'delete'=>false],
    ],

    'Clientes' => [
        'Administrador' => ['select'=>true,'insert'=>true,'update'=>true,'delete'=>true],
        'Empleado'      => ['select'=>true,'insert'=>true,'update'=>false,'delete'=>false],
        'Cliente'       => ['select'=>true,'insert'=>false,'update'=>false,'delete'=>false],
        'Proveedor'     => ['select'=>false,'insert'=>false,'update'=>false,'delete'=>false],
        'Cajero'        => ['select'=>true,'insert'=>false,'update'=>false,'delete'=>false],
    ],

    'Proveedores' => [
        'Administrador' => ['select'=>true,'insert'=>true,'update'=>true,'delete'=>true],
        'Empleado'      => ['select'=>true,'insert'=>false,'update'=>false,'delete'=>false],
        'Cliente'       => ['select'=>false,'insert'=>false,'update'=>false,'delete'=>false],
        'Proveedor'     => ['select'=>true,'insert'=>false,'update'=>true,'delete'=>false],
        'Cajero'        => ['select'=>true,'insert'=>false,'update'=>false,'delete'=>false],
    ],

    'Categorías' => [
        'Administrador' => ['select'=>true,'insert'=>true,'update'=>true,'delete'=>true],
        'Empleado'      => ['select'=>true,'insert'=>false,'update'=>false,'delete'=>false],
        'Cliente'       => ['select'=>false,'insert'=>false,'update'=>false,'delete'=>false],
        'Proveedor'     => ['select'=>false,'insert'=>false,'update'=>false,'delete'=>false],
        'Cajero'        => ['select'=>true,'insert'=>false,'update'=>false,'delete'=>false],
    ],

    'Productos' => [
        'Administrador' => ['select'=>true,'insert'=>true,'update'=>true,'delete'=>true],
        'Empleado'      => ['select'=>true,'insert'=>false,'update'=>true,'delete'=>false],
        'Cliente'       => ['select'=>true,'insert'=>false,'update'=>false,'delete'=>false],
        'Proveedor'     => ['select'=>false,'insert'=>false,'update'=>false,'delete'=>false],
        'Cajero'        => ['select'=>true,'insert'=>false,'update'=>false,'delete'=>false],
    ],

    'Ventas' => [
        'Administrador' => ['select'=>true,'insert'=>true,'update'=>true,'delete'=>true],
        'Empleado'      => ['select'=>true,'insert'=>true,'update'=>true,'delete'=>false],
        'Cliente'       => ['select'=>true,'insert'=>false,'update'=>false,'delete'=>false],
        'Proveedor'     => ['select'=>false,'insert'=>false,'update'=>false,'delete'=>false],
        'Cajero'        => ['select'=>true,'insert'=>false,'update'=>false,'delete'=>false],
    ],

    'Compras' => [
        'Administrador' => ['select'=>true,'insert'=>true,'update'=>true,'delete'=>true],
        'Empleado'      => ['select'=>false,'insert'=>false,'update'=>false,'delete'=>false],
        'Cliente'       => ['select'=>false,'insert'=>false,'update'=>false,'delete'=>false],
        'Proveedor'     => ['select'=>true,'insert'=>true,'update'=>true,'delete'=>false],
        'Cajero'        => ['select'=>true,'insert'=>false,'update'=>false,'delete'=>false],
    ],

];
