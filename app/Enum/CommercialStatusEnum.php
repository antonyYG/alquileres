<?php
namespace App\Enum;
enum CommercialStatusEnum:string{
    case DIPONIBILIDAD = 'DISPONIBLE';
    case ALQUILADO = 'ALQUILADO';
    case MANTENIMIENTO = 'MANTENIMIENTO';
    case INACTIVO = 'INACTIVO';    
}