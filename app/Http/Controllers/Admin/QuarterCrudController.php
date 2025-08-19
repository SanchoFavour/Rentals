<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\QuarterRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

class QuarterCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;

    public function setup()
    {
        CRUD::setModel(\App\Models\Quarter::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/quarter');
        CRUD::setEntityNameStrings('quarter', 'quarters');
    }

    protected function setupListOperation()
    {
        CRUD::column('name');
        CRUD::column('city_id');
    }

    protected function setupCreateOperation()
    {
        CRUD::setValidation(QuarterRequest::class);

        CRUD::field('name');
        CRUD::field('city_id');
    }

    protected function setupUpdateOperation()
    {
        $this->setupCreateOperation();
    }
}
