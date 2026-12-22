<?php
namespace App\Enums;

enum BusinessType: string
{
    case IMPORTER = 'Importer';
    case DISTRIBUTOR = 'Distributor';
    case WHOLESALER = 'Wholesaler';
    case RETAIL_CHAIN = 'Retail Chain';
    case HORECA = 'HoReCa';
    case PRIVATE_LABEL = 'Private Label';
    case FOOD_SERVICE = 'Food Service';
    case OTHER = 'Other';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}

