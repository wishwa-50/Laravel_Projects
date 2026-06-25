<?php

namespace App\Enums;

enum Permission: string
{
    case CREATE_USER = 'create user';
    case UPDATE_USER = 'update user';
    case SHOW_USER = 'show user';
    case DELETE_USER = 'delete user';

    case SHOW_PROVINCES = 'show provinces';
    case SHOW_DISTRICTS = 'show districts';
    case SHOW_CITIES = 'show cities';
    case SHOW_VILLAGES = 'show villages';
    case SHOW_VEHICLES = 'show vehicles';

    case CREATE_FARMERS = 'create farmers';
    case UPDATE_FARMERS = 'update farmers';
    case SHOW_FARMERS = 'show farmers';

    case ADD_COLLECTIONS = 'add collections';
    case SHOW_COLLECTIONS = 'show collections';
    case UPDATE_COLLECTIONS = 'update collections';

    case CREATE_PROVINCE = 'create province';
    case SHOW_PROVINCE = 'show province';

    case CREATE_DISTRIC = 'create district';
    case SHOW_DISTRIC = 'show district';

    case CREATE_CITY = 'create city';
    case SHOW_CITY = 'show city';

    case CREATE_VILLAGE = 'create village';
    case SHOW_VILLAGE = 'show village';
    case UPDATE_VILLAGE = 'update village';

    case CREATE_WAREHOUSE = 'create warehouse';
    case SHOW_WAREHOUSE = 'show warehouse';
    case UPDATE_WAREHOUSE = 'update warehouse';

    case CREATE_FACTORY = 'create factory';
    case SHOW_FACTORY = 'show factory';
    case UPDATE_FACTORY = 'update factory';

    case CREATE_FARMER_COLLECTION = 'create farmer collection';
    case SHOW_FARMER_COLLECTION = 'show farmer collection';
    case UPDATE_FARMER_COLLECTION = 'update farmer collection';
    case DELETE_FARMER_COLLECTION = 'delete farmer collection';

    case CREATE_FACTORY_COLLECTION = 'create factory collection';
    case SHOW_FACTORY_COLLECTION = 'show factory collection';
    case UPDATE_FACTORY_COLLECTION = 'update factory collection';
    case DELETE_FACTORY_COLLECTION = 'delete factory collection';

    case CREATE_VEHICLE_SESSION = 'create vehicle session';
    case SHOW_VEHICLE_SESSION = 'show vehicle session';
    case UPDATE_VEHICLE_SESSION = 'update vehicle session';
    case DELETE_VEHICLE_SESSION = 'delete vehicle session';

    case CREATE_WAREHOUSE_UN_LOADING = 'create warehouse un loading';
    case SHOW_WAREHOUSE_UN_LOADING = 'show warehouse un loading';

    public function forRoleOrPermission(string $role = 'Super Admin'): string
    {
        return "role_or_permission:$role|{$this->value}";
    }
}
